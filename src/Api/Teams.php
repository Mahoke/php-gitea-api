<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiActivity from PayloadTypes
 * @phpstan-import-type ApiCreateTeamOption from PayloadTypes
 * @phpstan-import-type ApiEditTeamOption from PayloadTypes
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiTeam from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 */
final class Teams extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiTeam>
     */
    public function forOrganization(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/teams', $parameters, true);
    }

    /**
     * @param array{q?: string|null, include_desc?: bool|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array{data?: list<ApiTeam>, ok?: bool, ...<string, mixed>}
     */
    public function search(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/teams/search', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiTeam>
     */
    public function forCurrentUser(array $parameters = []): array
    {
        return $this->get('/user/teams', $parameters, true);
    }

    /**
     * @return ApiTeam
     */
    public function show(int $id): array
    {
        return $this->get('/teams/'.self::id($id));
    }

    /**
     * @param ApiCreateTeamOption $options
     * @return ApiTeam
     */
    public function create(string $org, array $options): array
    {
        return $this->json('POST', '/orgs/'.self::segment($org).'/teams', [], $options);
    }

    /**
     * @param ApiEditTeamOption $options
     * @return ApiTeam
     */
    public function update(int $id, array $options): array
    {
        return $this->json('PATCH', '/teams/'.self::id($id), [], $options);
    }

    public function delete(int $id): void
    {
        $this->sendJson('DELETE', '/teams/'.self::id($id));
    }

    /**
     * @param array{date?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActivity>
     */
    public function activity(int $id, array $parameters = []): array
    {
        return $this->get('/teams/'.self::id($id).'/activities/feeds', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function members(int $id, array $parameters = []): array
    {
        return $this->get('/teams/'.self::id($id).'/members', $parameters, true);
    }

    /**
     * @return ApiUser
     */
    public function member(int $id, string $username): array
    {
        return $this->get('/teams/'.self::id($id).'/members/'.self::segment($username));
    }

    public function addMember(int $id, string $username): void
    {
        $this->sendJson('PUT', '/teams/'.self::id($id).'/members/'.self::segment($username));
    }

    public function removeMember(int $id, string $username): void
    {
        $this->sendJson('DELETE', '/teams/'.self::id($id).'/members/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function repositories(int $id, array $parameters = []): array
    {
        return $this->get('/teams/'.self::id($id).'/repos', $parameters, true);
    }

    /**
     * @return ApiRepository
     */
    public function repository(int $id, string $org, string $repo): array
    {
        return $this->get('/teams/'.self::id($id).'/repos/'.self::segment($org).'/'.self::segment($repo));
    }

    public function addRepository(int $id, string $org, string $repo): void
    {
        $this->sendJson('PUT', '/teams/'.self::id($id).'/repos/'.self::segment($org).'/'.self::segment($repo));
    }

    public function removeRepository(int $id, string $org, string $repo): void
    {
        $this->sendJson('DELETE', '/teams/'.self::id($id).'/repos/'.self::segment($org).'/'.self::segment($repo));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'forOrganization' => null,
            'search' => 'data',
            'forCurrentUser' => null,
            'activity' => null,
            'members' => null,
            'repositories' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
