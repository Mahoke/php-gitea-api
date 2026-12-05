<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiActivity from PayloadTypes
 * @phpstan-import-type ApiCreateHookOption from PayloadTypes
 * @phpstan-import-type ApiCreateOrgOption from PayloadTypes
 * @phpstan-import-type ApiCreateRepoOption from PayloadTypes
 * @phpstan-import-type ApiEditHookOption from PayloadTypes
 * @phpstan-import-type ApiEditOrgOption from PayloadTypes
 * @phpstan-import-type ApiHook from PayloadTypes
 * @phpstan-import-type ApiOrganization from PayloadTypes
 * @phpstan-import-type ApiOrganizationPermissions from PayloadTypes
 * @phpstan-import-type ApiRenameOrgOption from PayloadTypes
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiUpdateUserAvatarOption from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 */
final class Organizations extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiOrganization>
     */
    public function all(array $parameters = []): array
    {
        return $this->get('/orgs', $parameters, true);
    }

    /**
     * @return ApiOrganization
     */
    public function show(string $org): array
    {
        return $this->get('/orgs/'.self::segment($org));
    }

    /**
     * @param ApiCreateOrgOption $options
     * @return ApiOrganization
     */
    public function create(array $options): array
    {
        return $this->json('POST', '/orgs', [], $options);
    }

    /**
     * @param ApiEditOrgOption $options
     * @return ApiOrganization
     */
    public function update(string $org, array $options): array
    {
        return $this->json('PATCH', '/orgs/'.self::segment($org), [], $options);
    }

    /**
     * @param ApiRenameOrgOption $options
     */
    public function rename(string $org, array $options): void
    {
        $this->sendJson('POST', '/orgs/'.self::segment($org).'/rename', [], $options);
    }

    public function delete(string $org): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiOrganization>
     */
    public function forCurrentUser(array $parameters = []): array
    {
        return $this->get('/user/orgs', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiOrganization>
     */
    public function forUser(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/orgs', $parameters, true);
    }

    /**
     * @return ApiOrganizationPermissions
     */
    public function userPermissions(string $username, string $org): array
    {
        return $this->get('/users/'.self::segment($username).'/orgs/'.self::segment($org).'/permissions');
    }

    /**
     * @param array{date?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActivity>
     */
    public function activity(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/activities/feeds', $parameters, true);
    }

    /**
     * @param ApiUpdateUserAvatarOption $options
     */
    public function updateAvatar(string $org, array $options): void
    {
        $this->sendJson('POST', '/orgs/'.self::segment($org).'/avatar', [], $options);
    }

    public function deleteAvatar(string $org): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/avatar');
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function members(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/members', $parameters, true);
    }

    public function checkMember(string $org, string $username): void
    {
        $this->sendJson('GET', '/orgs/'.self::segment($org).'/members/'.self::segment($username));
    }

    public function removeMember(string $org, string $username): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/members/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function publicMembers(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/public_members', $parameters, true);
    }

    public function checkPublicMember(string $org, string $username): void
    {
        $this->sendJson('GET', '/orgs/'.self::segment($org).'/public_members/'.self::segment($username));
    }

    public function publicizeMember(string $org, string $username): void
    {
        $this->sendJson('PUT', '/orgs/'.self::segment($org).'/public_members/'.self::segment($username));
    }

    public function concealMember(string $org, string $username): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/public_members/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function blocks(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/blocks', $parameters, true);
    }

    public function checkBlock(string $org, string $username): void
    {
        $this->sendJson('GET', '/orgs/'.self::segment($org).'/blocks/'.self::segment($username));
    }

    /**
     * @param array{note?: string|null, ...} $parameters
     */
    public function block(string $org, string $username, array $parameters = []): void
    {
        $this->sendJson('PUT', '/orgs/'.self::segment($org).'/blocks/'.self::segment($username), $parameters);
    }

    public function unblock(string $org, string $username): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/blocks/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiHook>
     */
    public function hooks(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/hooks', $parameters, true);
    }

    /**
     * @return ApiHook
     */
    public function hook(string $org, int $id): array
    {
        return $this->get('/orgs/'.self::segment($org).'/hooks/'.self::id($id));
    }

    /**
     * @param ApiCreateHookOption $options
     * @return ApiHook
     */
    public function createHook(string $org, #[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', '/orgs/'.self::segment($org).'/hooks', [], $options);
    }

    /**
     * @param ApiEditHookOption $options
     * @return ApiHook
     */
    public function updateHook(string $org, int $id, #[\SensitiveParameter] array $options): array
    {
        return $this->json('PATCH', '/orgs/'.self::segment($org).'/hooks/'.self::id($id), [], $options);
    }

    public function deleteHook(string $org, int $id): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/hooks/'.self::id($id));
    }

    /**
     * @param ApiCreateRepoOption $options
     * @return ApiRepository
     */
    public function createRepositoryLegacy(string $org, array $options): array
    {
        return $this->json('POST', '/org/'.self::segment($org).'/repos', [], $options);
    }

    public function deleteRepositories(string $org): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/repos');
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            'forCurrentUser' => null,
            'forUser' => null,
            'activity' => null,
            'members' => null,
            'publicMembers' => null,
            'blocks' => null,
            'hooks' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
