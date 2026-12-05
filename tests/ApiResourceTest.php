<?php

declare(strict_types=1);

namespace Gitea\Tests;

use Gitea\Client;
use Gitea\Exception\ForbiddenException;
use Gitea\Exception\NotFoundException;
use Gitea\Exception\RuntimeException;
use Gitea\Exception\ValidationFailedException;
use Gitea\ResultPager;
use Gitea\Tests\Support\ContractFixtures;
use Gitea\Tests\Support\PayloadContract;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Http\Client\Common\Exception\CircularRedirectionException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\StreamInterface;

final class ApiResourceTest extends TestCase
{
    private array $history = [];
    private static ?PayloadContract $contract = null;

    private function client(Response ...$responses): Client
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $client = Client::createWithHttpClient(new HttpClient(['handler' => $stack]));
        $client->setUrl('https://gitea.example/git/');
        $client->authenticate('fixture-token');

        return $client;
    }

    private static function jsonResponse(array $body, int $status = 200, array $headers = []): Response
    {
        return new Response($status, $headers + ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }

    public static function readContracts(): iterable
    {
        return self::contracts(false);
    }

    public static function writeContracts(): iterable
    {
        return self::contracts(true);
    }

    private static function contracts(bool $write): iterable
    {
        foreach (glob(__DIR__.'/Fixtures/RepositoryGit/*.json') as $file) {
            $resource = basename($file, '.json');
            $cases = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            foreach ($cases as $operation => $case) {
                $isWrite = $case[2] !== 'GET' && $operation !== 'repoGetFileContentsPost';
                if ($write === $isWrite) {
                    yield from self::contractVariants($operation, [$resource, ...$case]);
                }
            }
        }
        $paths = glob(__DIR__.'/Fixtures/Collaboration/*.json');
        foreach (glob(__DIR__.'/Fixtures/Milestone*/*.json') as $file) {
            $paths[] = $file;
        }
        foreach ($paths as $file) {
            $cases = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            foreach ($cases as $operation => $case) {
                if ($write === ($case[3] !== 'GET')) {
                    yield from self::contractVariants($operation, $case);
                }
            }
        }
    }

    private static function contractVariants(string $operation, array $case): iterable
    {
        yield $operation => $case;
        $request = ContractFixtures::get('requests', $operation);
        $response = ContractFixtures::get('responses', $operation);
        if ($request !== null) {
            $wrappedFiles = $operation === 'repoGetFileContentsPost';
            $index = array_search($wrappedFiles ? $case[5]['files'] : $case[5], $case[2], true);
            if ($index === false) {
                throw new \LogicException($operation.' fixture request body must be an SDK argument.');
            }
            $case[2][$index] = $wrappedFiles ? $request['files'] : $request;
            $case[5] = $request;
        }
        if ($response !== null) {
            $case[7] = $response;
        }
        if ($request !== null || $response !== null) {
            yield $operation.'-populated' => [...$case, true];
        }
    }

    #[DataProvider('readContracts')]
    public function testReadContract(string $resource, string $method, array $arguments, string $verb, string $uri, array|string|null $payload, int $status, array|string|bool|null $result, bool $documented = false): void
    {
        $this->assertContract($resource, $method, $arguments, $verb, $uri, $payload, $status, $result, $documented);
    }

    #[DataProvider('writeContracts')]
    public function testWriteContract(string $resource, string $method, array $arguments, string $verb, string $uri, array|string|null $payload, int $status, array|string|bool|null $result, bool $documented = false): void
    {
        $this->assertContract($resource, $method, $arguments, $verb, $uri, $payload, $status, $result, $documented);
    }

    private function assertContract(string $resource, string $method, array $arguments, string $verb, string $uri, array|string|null $payload, int $status, array|string|bool|null $result, bool $documented): void
    {
        $response = match (true) {
            is_array($result) => self::jsonResponse($result, $status),
            is_string($result) => new Response($status, [], $result),
            default => new Response($status),
        };
        $client = $this->client($response);
        $api = match ($resource) {
            'projects-repo' => $client->projects()->forRepository(array_shift($arguments), array_shift($arguments)),
            'projects-org' => $client->projects()->forOrganization(array_shift($arguments)),
            default => $client->$resource(),
        };
        $multipart = $resource === 'issueAttachments' && str_starts_with($method, 'upload');
        if ($multipart) {
            $arguments[] = $client->getStreamFactory()->createStream("attachment\0bytes");
        }
        $contract = self::$contract ??= new PayloadContract();
        $mismatch = $contract->arguments($api, $method, $arguments, $documented);
        self::assertNull($mismatch, $mismatch ?? '');
        $actual = $api->$method(...$arguments);
        if (is_string($result) && !in_array($method, ['gpgVerificationToken', 'rawMarkdown', 'markdown', 'markup'], true)) {
            self::assertInstanceOf(StreamInterface::class, $actual);
            self::assertSame($result, $actual->getContents());
        } else {
            self::assertSame($result, $actual);
        }
        if (is_array($actual)) {
            $mismatch = $contract->response($api, $method, $actual, $documented);
            self::assertNull($mismatch, $mismatch ?? '');
        }

        self::assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        self::assertSame($verb, $request->getMethod());
        self::assertSame('https://gitea.example'.$uri, (string) $request->getUri());
        self::assertSame('token fixture-token', $request->getHeaderLine('Authorization'));
        if ($multipart) {
            self::assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));
            self::assertStringContainsString('name="attachment"; filename="test asset.bin"', (string) $request->getBody());
            self::assertStringContainsString("\r\n\r\nattachment\0bytes\r\n", (string) $request->getBody());
        } elseif ($payload === null) {
            self::assertSame('', (string) $request->getBody());
        } elseif (is_string($payload)) {
            self::assertSame('text/plain', $request->getHeaderLine('Content-Type'));
            self::assertSame($payload, (string) $request->getBody());
        } else {
            self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            self::assertSame($payload, json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR));
        }
    }

    public function testBareListsFollowGiteaPaginationWithoutLosingFilters(): void
    {
        $client = $this->client(
            self::jsonResponse([['name' => 'release/one']], headers: [
                'Link' => [
                    '<https://gitea.example/git/api/v1/repos/example/repo/branches?q=one,two&page=1>; rel="first"',
                    '<https://gitea.example/git/api/v1/repos/example/repo/branches?q=one,two&page=2>; rel="next"',
                ],
            ]),
            self::jsonResponse([['name' => 'release/two']]),
        );
        $items = (new ResultPager($client, 1))->fetchAll($client->git(), 'branches', ['example', 'repo', ['q' => 'one,two']]);

        self::assertSame(['release/one', 'release/two'], array_column($items, 'name'));
        self::assertSame('q=one%2Ctwo&page=2&limit=1', $this->history[1]['request']->getUri()->getQuery());
    }

    public function testTreePagerUsesPerPageAndTruncation(): void
    {
        $client = $this->client(
            self::jsonResponse(['tree' => [['path' => 'one']], 'truncated' => true]),
            self::jsonResponse(['tree' => [['path' => 'two']], 'truncated' => false]),
        );
        $items = (new ResultPager($client, 1))->fetchAll($client->git(), 'tree', ['example', 'repo', 'abc', ['recursive' => true]]);

        self::assertSame(['one', 'two'], array_column($items, 'path'));
        self::assertSame('recursive=true&page=2&per_page=1', $this->history[1]['request']->getUri()->getQuery());
    }

    public function testSearchPagerUsesTotalCountHeader(): void
    {
        $client = $this->client(
            self::jsonResponse(['data' => [['id' => 1]], 'ok' => true], headers: ['X-Total-Count' => '2']),
            self::jsonResponse(['data' => [['id' => 2]], 'ok' => true], headers: ['X-Total-Count' => '2']),
        );
        self::assertSame([['id' => 1], ['id' => 2]], (new ResultPager($client, 1))->fetchAll($client->repositories(), 'search'));
    }

    public function testComparisonDiffReturnsPlainTextStream(): void
    {
        $client = $this->client(new Response(200, ['Content-Type' => 'text/plain'], "diff --git a/file b/file\n"));
        $diff = $client->git()->compare('example', 'repo', 'main...release/production', ['output' => 'diff']);
        self::assertInstanceOf(StreamInterface::class, $diff);
        self::assertSame("diff --git a/file b/file\n", $diff->getContents());
        self::assertSame('text/plain', $this->history[0]['request']->getHeaderLine('Accept'));
    }

    public function testReleaseAttachmentUsesMultipartAndPreservesBytes(): void
    {
        $bytes = "binary\0\r\nfixture";
        $client = $this->client(self::jsonResponse(['id' => 42, 'name' => 'release asset.bin'], 201));
        $stream = $client->getStreamFactory()->createStream($bytes);
        $asset = $client->releases()->uploadAsset('example', 'repo', 17, 'release asset.bin', $stream);

        self::assertSame(['id' => 42, 'name' => 'release asset.bin'], $asset);
        $request = $this->history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/git/api/v1/repos/example/repo/releases/17/assets?name=release%20asset.bin', $request->getRequestTarget());
        self::assertSame('token fixture-token', $request->getHeaderLine('Authorization'));
        self::assertMatchesRegularExpression('/^multipart\/form-data; boundary=\S+$/', $request->getHeaderLine('Content-Type'));
        self::assertStringContainsString('name="attachment"; filename="release asset.bin"', (string) $request->getBody());
        self::assertStringContainsString("\r\n\r\n".$bytes."\r\n", (string) $request->getBody());
    }

    public function testRedirectDoesNotReplayWrite(): void
    {
        $client = $this->client(new Response(307, ['Location' => 'https://other.example/replay']));
        try {
            $client->repositories()->create(['name' => 'fixture', 'private' => true]);
            self::fail('A redirect must not be reported as a successful write.');
        } catch (RuntimeException $error) {
            self::assertSame(307, $error->getCode());
        }
        self::assertCount(1, $this->history);
    }

    public function testRelativeReadRedirectRetainsAuthentication(): void
    {
        $client = $this->client(
            new Response(301, ['Location' => '../new%20owner/repo']),
            self::jsonResponse(['name' => 'repo']),
        );

        self::assertSame(['name' => 'repo'], $client->repositories()->show('example', 'repo'));
        $redirect = $this->history[1]['request'];
        self::assertSame('https://gitea.example/git/api/v1/repos/new%20owner/repo', (string) $redirect->getUri());
        self::assertSame('token fixture-token', $redirect->getHeaderLine('Authorization'));
    }

    public function testReadRedirectLoopIsRejected(): void
    {
        $client = $this->client(
            new Response(302, ['Location' => '/git/api/v1/repos/example/elsewhere']),
            new Response(302, ['Location' => '/git/api/v1/repos/example/repo']),
        );
        $this->expectException(CircularRedirectionException::class);
        $client->repositories()->show('example', 'repo');
    }

    public function testForbiddenDeleteRemainsAnError(): void
    {
        $client = $this->client(self::jsonResponse(['message' => 'repository admin required'], 403));
        $this->expectException(ForbiddenException::class);
        $this->expectExceptionMessage('repository admin required');
        $client->repositories()->delete('example', 'repo');
    }

    public function testFileWriteSurfacesServerValidation(): void
    {
        $client = $this->client(self::jsonResponse(['message' => 'file SHA does not match'], 422));
        $this->expectException(ValidationFailedException::class);
        $this->expectExceptionCode(422);
        $client->repositoryContents()->updateFile('example', 'repo', 'file', ['sha' => 'old', 'content' => 'b2s=']);
    }

    public function testMergeStatusReturnsFalseForAnExistingOpenPullRequest(): void
    {
        $client = $this->client(new Response(404), self::jsonResponse(['number' => 17, 'merged' => false]));

        self::assertFalse($client->pullRequests()->isMerged('example', 'repo', 17));
        self::assertSame('/git/api/v1/repos/example/repo/pulls/17', $this->history[1]['request']->getUri()->getPath());
    }

    public function testMissingPullRequestDoesNotLookUnmerged(): void
    {
        $client = $this->client(new Response(404), new Response(404));
        $this->expectException(NotFoundException::class);
        $client->pullRequests()->isMerged('example', 'repo', 17);
    }

    public function testMissingMergeStatusInResponseFailsClearly(): void
    {
        $client = $this->client(new Response(404), self::jsonResponse(['number' => 17]));
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Gitea pull request response does not report merge status.');
        $client->pullRequests()->isMerged('example', 'repo', 17);
    }

    public function testIssueTemplatesTreatsNullAsAnEmptyList(): void
    {
        $client = $this->client(new Response(200, ['Content-Type' => 'application/json'], 'null'));

        self::assertSame([], $client->issues()->templates('example-owner', 'example'));
        self::assertSame('/git/api/v1/repos/example-owner/example/issue_templates', $this->history[0]['request']->getUri()->getPath());
    }

    public function testEmptyIssueAndCommentReactionsCanBeNull(): void
    {
        $client = $this->client(
            new Response(200, ['Content-Type' => 'application/json'], 'null'),
            new Response(200, ['Content-Type' => 'application/json'], 'null'),
        );

        self::assertSame([], $client->issues()->reactions('example-owner', 'example', 1));
        self::assertSame([], $client->issueComments()->reactions('example-owner', 'example', 2));
    }

    public function testUnassignedIssuePreservesNullsFromTheServer(): void
    {
        $expected = [
            'id' => 17,
            'number' => 1,
            'title' => 'Calibrate outdoor sensors',
            'state' => 'open',
            'assignee' => null,
            'assignees' => null,
            'closed_at' => null,
            'due_date' => null,
            'milestone' => null,
            'projects' => null,
            'pull_request' => null,
        ];
        $client = $this->client(self::jsonResponse($expected));
        $issues = $client->issues();
        $actual = $issues->show('studio', 'weather-station', 1);
        self::assertSame($expected, $actual);
        self::assertNull((new PayloadContract())->response($issues, 'show', $actual, true));
    }

    public function testMergeConflictPreservesServerMessageAndStatus(): void
    {
        $client = $this->client(self::jsonResponse(['message' => 'Merge conflict'], 409));
        $this->expectException(RuntimeException::class);
        $this->expectExceptionCode(409);
        $this->expectExceptionMessage('Merge conflict');
        $client->pullRequests()->merge('example', 'repo', 17, ['do' => 'merge']);
    }

    public function testIssueValidationPreservesServerFields(): void
    {
        $client = $this->client(self::jsonResponse(['message' => ['title' => ['is required']]], 422));
        $this->expectException(ValidationFailedException::class);
        $this->expectExceptionMessage('"title" is required');
        $client->issues()->create('example', 'repo', ['title' => '']);
    }

    public function testWikiRevisionsPageWithoutSendingAnUnsupportedLimit(): void
    {
        $client = $this->client(
            self::jsonResponse(['commits' => [['sha' => 'a']], 'count' => 2], headers: ['X-Total-Count' => '2']),
            self::jsonResponse(['commits' => [['sha' => 'b']], 'count' => 2], headers: ['X-Total-Count' => '2']),
        );
        $revisions = (new ResultPager($client, 1))->fetchAll($client->wiki(), 'revisions', ['example', 'repo', 'Home']);

        self::assertSame(['a', 'b'], array_column($revisions, 'sha'));
        self::assertSame('page=2', $this->history[1]['request']->getUri()->getQuery());
    }

    public function testProjectScopesAreIndependent(): void
    {
        $client = $this->client(self::jsonResponse([]), self::jsonResponse([]), self::jsonResponse([]));
        $projects = $client->projects();
        $repository = $projects->forRepository('example', 'repo');
        $organization = $repository->forOrganization('team');

        $repository->all();
        $organization->all();
        $projects->all();
        $paths = array_map(static fn (array $exchange): string => $exchange['request']->getUri()->getPath(), $this->history);
        self::assertSame(['/git/api/v1/repos/example/repo/projects', '/git/api/v1/orgs/team/projects', '/git/api/v1/user/projects'], $paths);
    }

    public function testBasicAuthenticationSupportsOtpAndKeepsBothCredentialsOnTheConfiguredOrigin(): void
    {
        $client = $this->client(
            new Response(302, ['Location' => 'https://other.example/target']),
            self::jsonResponse(['login' => 'fixture']),
        );
        $client->authenticateBasic('fixture', 'password:with-colon', '123456');
        $client->users()->current();

        self::assertSame('Basic '.base64_encode('fixture:password:with-colon'), $this->history[0]['request']->getHeaderLine('Authorization'));
        self::assertSame('123456', $this->history[0]['request']->getHeaderLine('X-Gitea-OTP'));
        self::assertFalse($this->history[1]['request']->hasHeader('Authorization'));
        self::assertFalse($this->history[1]['request']->hasHeader('X-Gitea-OTP'));
    }

    public function testArtifactDownloadFollowsRedirectWithoutForwardingToken(): void
    {
        $client = $this->client(
            new Response(302, ['Location' => 'https://storage.example/fixture.zip']),
            new Response(200, ['Content-Type' => 'application/zip'], "PK\0fixture"),
        );
        $stream = $client->actionAutomation()->downloadArtifact('example', 'repo', 17);

        self::assertSame("PK\0fixture", $stream->getContents());
        self::assertSame('https://storage.example/fixture.zip', (string) $this->history[1]['request']->getUri());
        self::assertFalse($this->history[1]['request']->hasHeader('Authorization'));
    }

    public function testRunnerRegistrationAcceptsTheDocumentedTokenHeader(): void
    {
        $client = $this->client(new Response(200, ['Token' => 'fixture-registration-token']));

        self::assertSame(['token' => 'fixture-registration-token'], $client->actionRunners()->createUserRegistrationToken());
    }
}
