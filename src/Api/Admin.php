<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiBadge from PayloadTypes
 * @phpstan-import-type ApiCreateHookOption from PayloadTypes
 * @phpstan-import-type ApiCreateKeyOption from PayloadTypes
 * @phpstan-import-type ApiCreateOrgOption from PayloadTypes
 * @phpstan-import-type ApiCreateRepoOption from PayloadTypes
 * @phpstan-import-type ApiCreateUserOption from PayloadTypes
 * @phpstan-import-type ApiCron from PayloadTypes
 * @phpstan-import-type ApiEditHookOption from PayloadTypes
 * @phpstan-import-type ApiEditUserOption from PayloadTypes
 * @phpstan-import-type ApiEmail from PayloadTypes
 * @phpstan-import-type ApiHook from PayloadTypes
 * @phpstan-import-type ApiOrganization from PayloadTypes
 * @phpstan-import-type ApiPublicKey from PayloadTypes
 * @phpstan-import-type ApiRenameUserOption from PayloadTypes
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 * @phpstan-import-type ApiUserBadgeOption from PayloadTypes
 */
final class Admin extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiCron>
     */
    public function cronTasks(array $parameters = []): array
    {
        return $this->get('/admin/cron', $parameters, true);
    }

    public function runCronTask(string $task): void
    {
        $this->sendJson('POST', '/admin/cron/'.self::segment($task));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiEmail>
     */
    public function emails(array $parameters = []): array
    {
        return $this->get('/admin/emails', $parameters, true);
    }

    /**
     * @param array{q?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiEmail>
     */
    public function searchEmails(array $parameters = []): array
    {
        return $this->get('/admin/emails/search', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, type?: string|null, ...} $parameters
     * @return array<int, ApiHook>
     */
    public function hooks(array $parameters = []): array
    {
        return $this->get('/admin/hooks', $parameters, true);
    }

    /**
     * @return ApiHook
     */
    public function hook(int $id): array
    {
        return $this->get('/admin/hooks/'.self::id($id));
    }

    /**
     * @param ApiCreateHookOption $options
     * @return ApiHook
     */
    public function createHook(#[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', '/admin/hooks', [], $options);
    }

    /**
     * @param ApiEditHookOption $options
     * @return ApiHook
     */
    public function updateHook(int $id, #[\SensitiveParameter] array $options): array
    {
        return $this->json('PATCH', '/admin/hooks/'.self::id($id), [], $options);
    }

    public function deleteHook(int $id): void
    {
        $this->sendJson('DELETE', '/admin/hooks/'.self::id($id));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiOrganization>
     */
    public function organizations(array $parameters = []): array
    {
        return $this->get('/admin/orgs', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, query?: string|null, ...} $parameters
     * @return array<int, string>
     */
    public function unadoptedRepositories(array $parameters = []): array
    {
        return $this->get('/admin/unadopted', $parameters, true);
    }

    public function adoptRepository(string $owner, string $repo): void
    {
        $this->sendJson('POST', '/admin/unadopted/'.self::segment($owner).'/'.self::segment($repo));
    }

    public function deleteUnadoptedRepository(string $owner, string $repo): void
    {
        $this->sendJson('DELETE', '/admin/unadopted/'.self::segment($owner).'/'.self::segment($repo));
    }

    /**
     * @param array{
     *     source_id?: int|null,
     *     login_name?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     sort?: string|null,
     *     order?: string|null,
     *     q?: string|null,
     *     visibility?: string|null,
     *     is_active?: bool|null,
     *     is_admin?: bool|null,
     *     is_restricted?: bool|null,
     *     is_2fa_enabled?: bool|null,
     *     is_prohibit_login?: bool|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiUser>
     */
    public function users(array $parameters = []): array
    {
        return $this->get('/admin/users', $parameters, true);
    }

    /**
     * @param ApiCreateUserOption $options
     * @return ApiUser
     */
    public function createUser(#[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', '/admin/users', [], $options);
    }

    /**
     * @param ApiEditUserOption $options
     * @return ApiUser
     */
    public function updateUser(string $username, #[\SensitiveParameter] array $options): array
    {
        return $this->json('PATCH', '/admin/users/'.self::segment($username), [], $options);
    }

    /**
     * @param ApiRenameUserOption $options
     */
    public function renameUser(string $username, array $options): void
    {
        $this->sendJson('POST', '/admin/users/'.self::segment($username).'/rename', [], $options);
    }

    /**
     * @param array{purge?: bool|null, ...} $parameters
     */
    public function deleteUser(string $username, array $parameters = []): void
    {
        $this->sendJson('DELETE', '/admin/users/'.self::segment($username), $parameters);
    }

    /**
     * @return array<int, ApiBadge>
     */
    public function userBadges(string $username): array
    {
        return $this->get('/admin/users/'.self::segment($username).'/badges');
    }

    /**
     * @param ApiUserBadgeOption $options
     */
    public function addUserBadges(string $username, array $options): void
    {
        $this->sendJson('POST', '/admin/users/'.self::segment($username).'/badges', [], $options);
    }

    /**
     * @param ApiUserBadgeOption $options
     */
    public function deleteUserBadges(string $username, array $options): void
    {
        $this->sendJson('DELETE', '/admin/users/'.self::segment($username).'/badges', [], $options);
    }

    /**
     * @param ApiCreateKeyOption $options
     * @return ApiPublicKey
     */
    public function addUserSshKey(string $username, array $options): array
    {
        return $this->json('POST', '/admin/users/'.self::segment($username).'/keys', [], $options);
    }

    public function deleteUserSshKey(string $username, int $id): void
    {
        $this->sendJson('DELETE', '/admin/users/'.self::segment($username).'/keys/'.self::id($id));
    }

    /**
     * @param ApiCreateOrgOption $options
     * @return ApiOrganization
     */
    public function createOrganizationForUser(string $username, array $options): array
    {
        return $this->json('POST', '/admin/users/'.self::segment($username).'/orgs', [], $options);
    }

    /**
     * @param ApiCreateRepoOption $options
     * @return ApiRepository
     */
    public function createRepositoryForUser(string $username, array $options): array
    {
        return $this->json('POST', '/admin/users/'.self::segment($username).'/repos', [], $options);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'cronTasks' => null,
            'emails' => null,
            'searchEmails' => null,
            'hooks' => null,
            'organizations' => null,
            'unadoptedRepositories' => null,
            'users' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
