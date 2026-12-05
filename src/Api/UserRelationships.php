<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 * @phpstan-import-type ApiWatchInfo from PayloadTypes
 */
final class UserRelationships extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function followers(array $parameters = []): array
    {
        return $this->get('/user/followers', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function following(array $parameters = []): array
    {
        return $this->get('/user/following', $parameters, true);
    }

    public function checkFollowing(string $username): void
    {
        $this->sendJson('GET', '/user/following/'.self::segment($username));
    }

    public function follow(string $username): void
    {
        $this->sendJson('PUT', '/user/following/'.self::segment($username));
    }

    public function unfollow(string $username): void
    {
        $this->sendJson('DELETE', '/user/following/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function followersOf(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/followers', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function followingOf(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/following', $parameters, true);
    }

    public function checkFollowingOf(string $username, string $target): void
    {
        $this->sendJson('GET', '/users/'.self::segment($username).'/following/'.self::segment($target));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function starred(array $parameters = []): array
    {
        return $this->get('/user/starred', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function starredBy(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/starred', $parameters, true);
    }

    public function checkStar(string $owner, string $repo): void
    {
        $this->sendJson('GET', '/user/starred/'.self::segment($owner).'/'.self::segment($repo));
    }

    public function star(string $owner, string $repo): void
    {
        $this->sendJson('PUT', '/user/starred/'.self::segment($owner).'/'.self::segment($repo));
    }

    public function unstar(string $owner, string $repo): void
    {
        $this->sendJson('DELETE', '/user/starred/'.self::segment($owner).'/'.self::segment($repo));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function stargazers(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/stargazers', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function watched(array $parameters = []): array
    {
        return $this->get('/user/subscriptions', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function watchedBy(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/subscriptions', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function watchers(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/subscribers', $parameters, true);
    }

    /**
     * @return ApiWatchInfo
     */
    public function watchStatus(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/subscription');
    }

    /**
     * @return ApiWatchInfo
     */
    public function watch(string $owner, string $repo): array
    {
        return $this->json('PUT', self::repositoryPath($owner, $repo).'/subscription');
    }

    public function unwatch(string $owner, string $repo): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/subscription');
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'followers' => null,
            'following' => null,
            'followersOf' => null,
            'followingOf' => null,
            'starred' => null,
            'starredBy' => null,
            'stargazers' => null,
            'watched' => null,
            'watchedBy' => null,
            'watchers' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
