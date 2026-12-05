<?php

declare(strict_types=1);

namespace Gitea\Tests;

use Gitea\Client;
use Gitea\Exception\ForbiddenException;
use Gitea\Exception\NotFoundException;
use Gitea\Exception\RuntimeException;
use Gitea\Exception\UnauthorizedException;
use Gitea\ResultPager;
use Gitea\Tests\Support\ContractFixtures;
use Gitea\Tests\Support\PayloadContract;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    private array $history = [];

    private function fixture(string $name): array
    {
        return json_decode(file_get_contents(__DIR__.'/Fixtures/'.$name.'.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function response(string $name, array $headers = []): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'] + $headers, json_encode($this->fixture($name), JSON_THROW_ON_ERROR));
    }

    private function client(array $responses): Client
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));
        $client = Client::createWithHttpClient(new HttpClient(['handler' => $stack]));
        $client->setUrl('https://gitea.example/git/');
        $client->authenticate('fixture-token');
        return $client;
    }

    public function testRepositoryUsesInstallationSubpathAndToken(): void
    {
        $client = $this->client([$this->response('repository')]);
        self::assertSame($this->fixture('repository'), $client->repositories()->show('example', 'application'));
        $request = $this->history[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame('https://gitea.example/git/api/v1/repos/example/application', (string) $request->getUri());
        self::assertSame('token fixture-token', $request->getHeaderLine('Authorization'));
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertSame(200, $client->getLastResponse()->getStatusCode());
    }

    public function testDirectoryListingPreservesShapes(): void
    {
        $client = $this->client([$this->response('directory')]);
        $data = $client->repositories()->contents('example', 'application', '.gitea/workflows', 'release/production');
        self::assertSame($this->fixture('directory'), $data);
        self::assertNull((new PayloadContract())->response($client->repositories(), 'contents', $data));
        self::assertSame('/git/api/v1/repos/example/application/contents/.gitea/workflows', $this->history[0]['request']->getUri()->getPath());
        self::assertSame('ref=release%2Fproduction', $this->history[0]['request']->getUri()->getQuery());
    }

    public function testFileAtSpecificRefKeepsBase64Content(): void
    {
        $client = $this->client([$this->response('file')]);
        $file = $client->repositories()->contents('example', 'application', '.gitea/workflows/.deploy-production.yml', 'refs/tags/release/1');
        self::assertSame($this->fixture('file'), $file);
        self::assertSame("name: Deploy\non: push\n", base64_decode($file['content'], true));
        self::assertSame('ref=refs%2Ftags%2Frelease%2F1', $this->history[0]['request']->getUri()->getQuery());
    }

    public function testRootDirectoryAndEncodedSegments(): void
    {
        $client = $this->client([$this->response('directory')]);
        $client->repositories()->contents('space owner', 'a#b');
        self::assertSame('/git/api/v1/repos/space%20owner/a%23b/contents', $this->history[0]['request']->getUri()->getPath());
        self::assertSame('', $this->history[0]['request']->getUri()->getQuery());
    }

    public function testWorkflowStateIsPreserved(): void
    {
        $client = $this->client([$this->response('workflows')]);
        self::assertSame($this->fixture('workflows'), $client->actions()->workflows('example', 'application'));
        self::assertSame('/git/api/v1/repos/example/application/actions/workflows', $this->history[0]['request']->getUri()->getPath());
    }

    public function testOneRunsPageAndBranchWithSlash(): void
    {
        $client = $this->client([$this->response('runs-page-2')]);
        $runs = $client->actions()->runs('example', 'application', '.deploy-production.yml', ['branch' => 'release/production','page' => 2,'limit' => 1]);
        self::assertSame($this->fixture('runs-page-2'), $runs);
        self::assertSame('/git/api/v1/repos/example/application/actions/workflows/.deploy-production.yml/runs', $this->history[0]['request']->getUri()->getPath());
        self::assertSame('branch=release%2Fproduction&page=2&limit=1', $this->history[0]['request']->getUri()->getQuery());
    }

    public function testLazyPaginationFollowsLinkPageAndPreservesBranchAndHost(): void
    {
        $client = $this->client([
            $this->response('runs-page-1', ['Link' => '<https://other.example/git/api/v1/repos/example/application/actions/workflows/.deploy-production.yml/runs?page=2&limit=1>; rel="next"']),
            $this->response('runs-page-2', ['Link' => '<https://gitea.example/git/api/v1/repos/example/application/actions/workflows/.deploy-production.yml/runs?page=1&limit=1>; rel="prev"']),
        ]);
        $iterator = (new ResultPager($client, 1))->fetchAllLazy($client->actions(), 'runs', ['example','application','.deploy-production.yml',['branch' => 'release/production']]);
        self::assertCount(0, $this->history);
        $runs = iterator_to_array($iterator, false);
        self::assertSame([42,43], array_column($runs, 'id'));
        self::assertCount(2, $this->history);
        self::assertSame('gitea.example', $this->history[1]['request']->getUri()->getHost());
        self::assertSame('branch=release%2Fproduction&page=2&limit=1', $this->history[1]['request']->getUri()->getQuery());
    }

    public function testPaginationFallsBackToEnvelopeTotal(): void
    {
        $client = $this->client([$this->response('runs-page-1'), $this->response('runs-page-2')]);
        self::assertCount(2, (new ResultPager($client, 1))->fetchAll($client->actions(), 'runs', ['example','application','.deploy-production.yml']));
    }

    public function testNoRunsReturnsEmptyEnvelopeAndIterator(): void
    {
        $client = $this->client([$this->response('no-runs'), $this->response('no-runs')]);
        self::assertSame($this->fixture('no-runs'), $client->actions()->runs('example', 'application', '.deploy-production.yml'));
        self::assertSame([], (new ResultPager($client))->fetchAll($client->actions(), 'runs', ['example','application','.deploy-production.yml']));
    }

    public function testWorkflowsAreNotArtificiallyPaginated(): void
    {
        $client = $this->client([$this->response('workflows')]);
        self::assertSame($this->fixture('workflows')['workflows'], (new ResultPager($client))->fetchAll($client->actions(), 'workflows', ['example','application']));
        self::assertSame('', $this->history[0]['request']->getUri()->getQuery());
    }

    public function testFailedRunHasSkippedDeployment(): void
    {
        $client = $this->client([$this->response('run'), $this->response('jobs-skipped')]);
        $run = $client->actions()->run('example', 'application', 42);
        self::assertSame($this->fixture('run'), $run);
        self::assertSame('failure', $run['conclusion']);
        $jobs = $client->actions()->jobs('example', 'application', $run['id']);
        self::assertSame('skipped', $jobs['jobs'][1]['conclusion']);
        self::assertSame('completed', $jobs['jobs'][1]['status']);
        self::assertSame('/git/api/v1/repos/example/application/actions/runs/42/jobs', $this->history[1]['request']->getUri()->getPath());
    }

    public function testDeploymentJobsHaveIndependentOutcomes(): void
    {
        $client = $this->client([$this->response('jobs-divergent')]);
        $jobs = (new ResultPager($client))->fetchAll($client->actions(), 'jobs', ['example','application',43]);
        self::assertSame(['deploy-staging' => 'success','deploy-production' => 'failure'], array_column($jobs, 'conclusion', 'name'));
        self::assertSame([102,103], array_column($jobs, 'id'));
    }

    public static function primaryContracts(): array
    {
        return [
            'repository' => ['repoGet', 'repositories', 'show', ['studio', 'weather-station']],
            'workflow file' => ['repoGetContents', 'repositories', 'contents', ['studio', 'weather-station', '.gitea/workflows/deploy.yml']],
            'workflows' => ['ActionsListRepositoryWorkflows', 'actions', 'workflows', ['studio', 'weather-station']],
            'run list' => ['ActionsListWorkflowRuns', 'actions', 'runs', ['studio', 'weather-station', 'deploy.yml']],
            'run' => ['GetWorkflowRun', 'actions', 'run', ['studio', 'weather-station', 17]],
            'jobs' => ['listWorkflowRunJobs', 'actions', 'jobs', ['studio', 'weather-station', 17]],
        ];
    }

    #[DataProvider('primaryContracts')]
    public function testPrimaryOperationsReturnPopulatedContract(string $operation, string $resource, string $method, array $arguments): void
    {
        $expected = ContractFixtures::get('responses', $operation);
        self::assertNotNull($expected);
        $client = $this->client([new Response(200, ['Content-Type' => 'application/json'], json_encode($expected, JSON_THROW_ON_ERROR))]);
        $api = $client->$resource();
        $actual = $api->$method(...$arguments);
        self::assertSame($expected, $actual);
        $mismatch = (new PayloadContract())->response($api, $method, $actual, true);
        self::assertNull($mismatch, $mismatch ?? '');
    }

    public function testRunAllowsMissingAndNullFieldsAndPreservesNewFields(): void
    {
        $expected = [
            'id' => 17,
            'head_branch' => 'release/production',
            'status' => 'queued',
            'previous_attempt_url' => null,
            'queued_by_schedule' => true,
        ];
        $client = $this->client([new Response(200, ['Content-Type' => 'application/json'], json_encode($expected, JSON_THROW_ON_ERROR))]);
        $actual = $client->actions()->run('studio', 'weather-station', 17);
        self::assertSame($expected, $actual);
        self::assertArrayNotHasKey('head_repository', $actual);
        self::assertNull((new PayloadContract())->response($client->actions(), 'run', $actual));
    }

    public function testJobsRejectInvalidListEntries(): void
    {
        $client = $this->client([new Response(200, ['Content-Type' => 'application/json'], '{"jobs":[17]}')]);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Invalid Gitea list entry: jobs');
        $client->actions()->jobs('studio', 'weather-station', 17);
    }

    public function testRunsCanReturnAnEmptyListWithoutACount(): void
    {
        $client = $this->client([new Response(200, ['Content-Type' => 'application/json'], '{"workflow_runs":[]}')]);
        $actions = $client->actions();
        $actual = $actions->runs('studio', 'weather-station', 'deploy.yml');
        self::assertSame(['workflow_runs' => []], $actual);
        self::assertNull((new PayloadContract())->response($actions, 'runs', $actual));
    }

    public static function errors(): array
    {
        return [[401,UnauthorizedException::class],[403,ForbiddenException::class],[404,NotFoundException::class],[500,RuntimeException::class]];
    }

    #[DataProvider('errors')]
    public function testErrorsDoNotBecomeEmptyLists(int $status, string $exception): void
    {
        $body = ContractFixtures::get('errors', 'APIError');
        self::assertNotNull($body);
        $client = $this->client([new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR))]);
        $this->expectException($exception);
        $this->expectExceptionCode($status);
        $this->expectExceptionMessage($body['message']);
        (new ResultPager($client))->fetchAll($client->actions(), 'runs', ['example','application','.deploy-production.yml']);
    }

    public function testCrossOriginRedirectDoesNotLeakToken(): void
    {
        $client = $this->client([new Response(302, ['Location' => 'https://other.example/target']), $this->response('repository')]);
        $client->repositories()->show('example', 'application');
        self::assertSame('', $this->history[1]['request']->getHeaderLine('Authorization'));
    }

    public function testChangingUrlAndTokenUsesNewConfiguration(): void
    {
        $client = $this->client([$this->response('repository'), $this->response('repository')]);
        $client->repositories()->show('example', 'application');
        $client->setUrl('https://second.example/nested/git');
        $client->authenticate('second-fixture-token');
        $client->repositories()->show('example', 'application');
        self::assertSame('https://second.example/nested/git/api/v1/repos/example/application', (string)$this->history[1]['request']->getUri());
        self::assertSame('token second-fixture-token', $this->history[1]['request']->getHeaderLine('Authorization'));
    }

    public function testMalformedListFailsClearly(): void
    {
        $client = $this->client([new Response(200, [], '{"total_count":1}')]);
        $this->expectException(RuntimeException::class);
        (new ResultPager($client))->fetchAll($client->actions(), 'jobs', ['example','application',42]);
    }

    public function testMalformedJsonFailsClearly(): void
    {
        $client = $this->client([new Response(200, [], 'not JSON')]);
        $this->expectException(RuntimeException::class);
        $client->repositories()->show('example', 'application');
    }

    public function testRejectsPathTraversal(): void
    {
        $client = $this->client([]);
        $this->expectException(\InvalidArgumentException::class);
        $client->repositories()->contents('example', 'application', '../secret');
    }

    public function testRejectsZeroPage(): void
    {
        $client = $this->client([]);
        $this->expectException(\InvalidArgumentException::class);
        $client->actions()->runs('example', 'application', '.deploy-production.yml', ['page' => 0]);
    }

    public function testRejectsInvalidBaseUrl(): void
    {
        $client = $this->client([]);
        $this->expectException(\InvalidArgumentException::class);
        $client->setUrl('https://user:password@gitea.example/git?ref=x');
    }
}
