<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\Exception\RuntimeException;
use Gitea\HttpClient\Util\JsonArray;

/**
 * @phpstan-import-type ApiActionRunner from PayloadTypes
 * @phpstan-import-type ApiActionRunnersResponse from PayloadTypes
 * @phpstan-import-type ApiEditActionRunnerOption from PayloadTypes
 */
final class ActionRunners extends AbstractApi
{
    /**
     * @param array{disabled?: bool|null, ...} $parameters
     * @return ApiActionRunnersResponse
     */
    public function repositoryRunners(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runners', $parameters);
    }

    /**
     * @return ApiActionRunner
     */
    public function repositoryRunner(string $owner, string $repo, int|string $runnerId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @return array{token: non-empty-string, ...}
     */
    public function createRepositoryRegistrationToken(string $owner, string $repo): array
    {
        return $this->registrationToken(self::repositoryPath($owner, $repo).'/actions/runners/registration-token');
    }

    /**
     * @param ApiEditActionRunnerOption $options
     * @return ApiActionRunner
     */
    public function updateRepositoryRunner(string $owner, string $repo, int|string $runnerId, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/actions/runners/'.self::segment((string) $runnerId), [], $options);
    }

    public function deleteRepositoryRunner(string $owner, string $repo, int|string $runnerId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @param array{disabled?: bool|null, ...} $parameters
     * @return ApiActionRunnersResponse
     */
    public function organizationRunners(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/runners', $parameters);
    }

    /**
     * @return ApiActionRunner
     */
    public function organizationRunner(string $org, int|string $runnerId): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @return array{token: non-empty-string, ...}
     */
    public function createOrganizationRegistrationToken(string $org): array
    {
        return $this->registrationToken('/orgs/'.self::segment($org).'/actions/runners/registration-token');
    }

    /**
     * @param ApiEditActionRunnerOption $options
     * @return ApiActionRunner
     */
    public function updateOrganizationRunner(string $org, int|string $runnerId, array $options): array
    {
        return $this->json('PATCH', '/orgs/'.self::segment($org).'/actions/runners/'.self::segment((string) $runnerId), [], $options);
    }

    public function deleteOrganizationRunner(string $org, int|string $runnerId): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @param array{disabled?: bool|null, ...} $parameters
     * @return ApiActionRunnersResponse
     */
    public function userRunners(array $parameters = []): array
    {
        return $this->get('/user/actions/runners', $parameters);
    }

    /**
     * @return ApiActionRunner
     */
    public function userRunner(int|string $runnerId): array
    {
        return $this->get('/user/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @return array{token: non-empty-string, ...}
     */
    public function createUserRegistrationToken(): array
    {
        return $this->registrationToken('/user/actions/runners/registration-token');
    }

    /**
     * @param ApiEditActionRunnerOption $options
     * @return ApiActionRunner
     */
    public function updateUserRunner(int|string $runnerId, array $options): array
    {
        return $this->json('PATCH', '/user/actions/runners/'.self::segment((string) $runnerId), [], $options);
    }

    public function deleteUserRunner(int|string $runnerId): void
    {
        $this->sendJson('DELETE', '/user/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @param array{disabled?: bool|null, ...} $parameters
     * @return ApiActionRunnersResponse
     */
    public function adminRunners(array $parameters = []): array
    {
        return $this->get('/admin/actions/runners', $parameters);
    }

    /**
     * @return ApiActionRunner
     */
    public function adminRunner(int|string $runnerId): array
    {
        return $this->get('/admin/actions/runners/'.self::segment((string) $runnerId));
    }

    /**
     * @return array{token: non-empty-string, ...}
     */
    public function createAdminRegistrationToken(): array
    {
        return $this->registrationToken('/admin/actions/runners/registration-token');
    }

    /**
     * @param ApiEditActionRunnerOption $options
     * @return ApiActionRunner
     */
    public function updateAdminRunner(int|string $runnerId, array $options): array
    {
        return $this->json('PATCH', '/admin/actions/runners/'.self::segment((string) $runnerId), [], $options);
    }

    public function deleteAdminRunner(int|string $runnerId): void
    {
        $this->sendJson('DELETE', '/admin/actions/runners/'.self::segment((string) $runnerId));
    }

    /** @return array{token: non-empty-string, ...} */
    private function registrationToken(string $path): array
    {
        $response = $this->send('POST', $path);
        $body = (string) $response->getBody();
        $result = $body === '' ? ['token' => $response->getHeaderLine('token')] : JsonArray::decode($body);
        if (!is_string($result['token'] ?? null) || $result['token'] === '') {
            throw new RuntimeException('Gitea did not return a runner registration token.');
        }

        return $result;
    }

    public function paginationKey(string $method): ?string
    {
        throw new \InvalidArgumentException('This resource has no paginated lists.');
    }
}
