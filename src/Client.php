<?php

declare(strict_types=1);

/*
 * This file is part of the Gitea API library.
 *
 * (c) Matt Humphrey <matth@windsor-telecom.co.uk>
 * (c) Graham Campbell <hello@gjcampbell.co.uk>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Gitea;

use Gitea\Api\ActionAutomation;
use Gitea\Api\ActionConfiguration;
use Gitea\Api\ActionRunners;
use Gitea\Api\Actions;
use Gitea\Api\Admin;
use Gitea\Api\Git;
use Gitea\Api\IssueAttachments;
use Gitea\Api\IssueComments;
use Gitea\Api\Issues;
use Gitea\Api\LabelsAndMilestones;
use Gitea\Api\Miscellaneous;
use Gitea\Api\Notifications;
use Gitea\Api\Organizations;
use Gitea\Api\Packages;
use Gitea\Api\Projects;
use Gitea\Api\PullRequests;
use Gitea\Api\Releases;
use Gitea\Api\Repositories;
use Gitea\Api\RepositoryAccess;
use Gitea\Api\RepositoryContents;
use Gitea\Api\Settings;
use Gitea\Api\Teams;
use Gitea\Api\UserCredentials;
use Gitea\Api\UserRelationships;
use Gitea\Api\Users;
use Gitea\Api\Wiki;
use Gitea\HttpClient\Builder;
use Gitea\HttpClient\Plugin\Authentication;
use Gitea\HttpClient\Plugin\ExceptionThrower;
use Gitea\HttpClient\Plugin\History;
use Gitea\HttpClient\Plugin\ReadRedirect;
use Http\Client\Common\HttpMethodsClientInterface;
use Http\Client\Common\Plugin\HeaderDefaultsPlugin;
use Http\Client\Common\Plugin\HistoryPlugin;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriInterface;

class Client
{
    public const AUTH_HTTP_TOKEN = 'http_token';

    private readonly Builder $httpClientBuilder;
    private readonly History $responseHistory;
    private UriInterface $url;
    private ?Authentication $authentication = null;

    public function __construct(?Builder $httpClientBuilder = null)
    {
        $this->httpClientBuilder = $builder = $httpClientBuilder ?? new Builder();
        $this->responseHistory = new History();
        $builder->addPlugin(new ExceptionThrower());
        $builder->addPlugin(new HistoryPlugin($this->responseHistory));
        $builder->addPlugin(new HeaderDefaultsPlugin([
            'User-Agent' => 'mahoke-php-gitea-api/1.0.0',
            'Accept' => 'application/json',
        ]));
        $builder->addPlugin(new ReadRedirect($builder->getUriFactory(), $builder->getStreamFactory()));
        $this->setUrl('https://gitea.com');
    }

    public static function createWithHttpClient(ClientInterface $httpClient): self
    {
        return new self(new Builder($httpClient));
    }

    public function repositories(): Repositories
    {
        return new Repositories($this);
    }

    public function actions(): Actions
    {
        return new Actions($this);
    }

    public function repositoryContents(): RepositoryContents
    {
        return new RepositoryContents($this);
    }

    public function git(): Git
    {
        return new Git($this);
    }

    public function releases(): Releases
    {
        return new Releases($this);
    }

    public function repositoryAccess(): RepositoryAccess
    {
        return new RepositoryAccess($this);
    }

    public function issues(): Issues
    {
        return new Issues($this);
    }

    public function issueComments(): IssueComments
    {
        return new IssueComments($this);
    }

    public function issueAttachments(): IssueAttachments
    {
        return new IssueAttachments($this);
    }

    public function pullRequests(): PullRequests
    {
        return new PullRequests($this);
    }

    public function labelsAndMilestones(): LabelsAndMilestones
    {
        return new LabelsAndMilestones($this);
    }

    public function projects(): Projects
    {
        return new Projects($this);
    }

    public function wiki(): Wiki
    {
        return new Wiki($this);
    }

    public function users(): Users
    {
        return new Users($this);
    }

    public function userRelationships(): UserRelationships
    {
        return new UserRelationships($this);
    }

    public function userCredentials(): UserCredentials
    {
        return new UserCredentials($this);
    }

    public function organizations(): Organizations
    {
        return new Organizations($this);
    }

    public function teams(): Teams
    {
        return new Teams($this);
    }

    public function actionAutomation(): ActionAutomation
    {
        return new ActionAutomation($this);
    }

    public function actionRunners(): ActionRunners
    {
        return new ActionRunners($this);
    }

    public function actionConfiguration(): ActionConfiguration
    {
        return new ActionConfiguration($this);
    }

    public function packages(): Packages
    {
        return new Packages($this);
    }

    public function notifications(): Notifications
    {
        return new Notifications($this);
    }

    public function admin(): Admin
    {
        return new Admin($this);
    }

    public function settings(): Settings
    {
        return new Settings($this);
    }

    public function miscellaneous(): Miscellaneous
    {
        return new Miscellaneous($this);
    }

    public function authenticate(#[\SensitiveParameter] string $token, string $authMethod = self::AUTH_HTTP_TOKEN): void
    {
        $this->setAuthentication(new Authentication($authMethod, $token, $this->url));
    }

    /** Authenticate endpoints such as personal access token management that require Basic auth. */
    public function authenticateBasic(
        string $username,
        #[\SensitiveParameter] string $password,
        #[\SensitiveParameter] ?string $otp = null,
    ): void {
        if ($username === '' || str_contains($username, ':')) {
            throw new \InvalidArgumentException('A Basic authentication username cannot be empty or contain a colon.');
        }

        $this->setAuthentication(Authentication::basic($username, $password, $otp, $this->url));
    }

    private function setAuthentication(Authentication $authentication): void
    {
        $this->authentication = $authentication;
        $this->httpClientBuilder->removePlugin(Authentication::class);
        $this->httpClientBuilder->addPlugin($authentication);
    }

    /** Set the installation URL, including any installation subpath (without /api/v1). */
    public function setUrl(string $url): void
    {
        $uri = $this->httpClientBuilder->getUriFactory()->createUri($url);
        if (!in_array($uri->getScheme(), ['http', 'https'], true) || $uri->getHost() === ''
            || $uri->getQuery() !== '' || $uri->getFragment() !== '' || $uri->getUserInfo() !== '') {
            throw new \InvalidArgumentException('Use an absolute HTTP(S) installation URL without credentials, query or fragment.');
        }
        $this->url = $uri->withPath(rtrim($uri->getPath(), '/'));
        if ($this->authentication !== null) {
            $this->authentication = $this->authentication->withUrl($this->url);
            $this->httpClientBuilder->removePlugin(Authentication::class);
            $this->httpClientBuilder->addPlugin($this->authentication);
        }
    }

    public function getApiUrl(): string
    {
        return (string) $this->url.'/api/v1';
    }

    public function getLastResponse(): ?ResponseInterface
    {
        return $this->responseHistory->getLastResponse();
    }

    public function getHttpClient(): HttpMethodsClientInterface
    {
        return $this->httpClientBuilder->getHttpClient();
    }

    public function getStreamFactory(): StreamFactoryInterface
    {
        return $this->httpClientBuilder->getStreamFactory();
    }
}
