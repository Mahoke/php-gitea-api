<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiActivity from PayloadTypes
 * @phpstan-import-type ApiCreateEmailOption from PayloadTypes
 * @phpstan-import-type ApiDeleteEmailOption from PayloadTypes
 * @phpstan-import-type ApiEmail from PayloadTypes
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiStopWatch from PayloadTypes
 * @phpstan-import-type ApiUpdateUserAvatarOption from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 * @phpstan-import-type ApiUserHeatmapData from PayloadTypes
 * @phpstan-import-type ApiUserSettings from PayloadTypes
 * @phpstan-import-type ApiUserSettingsOptions from PayloadTypes
 */
final class Users extends AbstractApi
{
    /**
     * @return ApiUser
     */
    public function current(): array
    {
        return $this->get('/user');
    }

    /**
     * @param array{q?: string|null, uid?: int|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array{data?: list<ApiUser>, ok?: bool, ...<string, mixed>}
     */
    public function search(array $parameters = []): array
    {
        return $this->get('/users/search', $parameters, true);
    }

    /**
     * @return ApiUser
     */
    public function show(string $username): array
    {
        return $this->get('/users/'.self::segment($username));
    }

    /**
     * @return array<int, ApiUserHeatmapData>
     */
    public function heatmap(string $username): array
    {
        return $this->get('/users/'.self::segment($username).'/heatmap');
    }

    /**
     * @param array{
     *     'only-performed-by'?: bool|null,
     *     date?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiActivity>
     */
    public function activity(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/activities/feeds', $parameters, true);
    }

    /**
     * @param ApiUpdateUserAvatarOption $options
     */
    public function updateAvatar(array $options): void
    {
        $this->sendJson('POST', '/user/avatar', [], $options);
    }

    public function deleteAvatar(): void
    {
        $this->sendJson('DELETE', '/user/avatar');
    }

    /**
     * @return array<int, ApiEmail>
     */
    public function emails(): array
    {
        return $this->get('/user/emails');
    }

    /**
     * @param ApiCreateEmailOption $options
     * @return array<int, ApiEmail>
     */
    public function addEmails(array $options): array
    {
        return $this->json('POST', '/user/emails', [], $options);
    }

    /**
     * @param ApiDeleteEmailOption $options
     */
    public function deleteEmails(array $options): void
    {
        $this->sendJson('DELETE', '/user/emails', [], $options);
    }

    /**
     * @return ApiUserSettings
     */
    public function settings(): array
    {
        return $this->get('/user/settings');
    }

    /**
     * @param ApiUserSettingsOptions $options
     * @return ApiUserSettings
     */
    public function updateSettings(array $options): array
    {
        return $this->json('PATCH', '/user/settings', [], $options);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function repositories(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/repos', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function blocks(array $parameters = []): array
    {
        return $this->get('/user/blocks', $parameters, true);
    }

    public function checkBlock(string $username): void
    {
        $this->sendJson('GET', '/user/blocks/'.self::segment($username));
    }

    /**
     * @param array{note?: string|null, ...} $parameters
     */
    public function block(string $username, array $parameters = []): void
    {
        $this->sendJson('PUT', '/user/blocks/'.self::segment($username), $parameters);
    }

    public function unblock(string $username): void
    {
        $this->sendJson('DELETE', '/user/blocks/'.self::segment($username));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiStopWatch>
     */
    public function stopwatches(array $parameters = []): array
    {
        return $this->get('/user/stopwatches', $parameters, true);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'search' => 'data',
            'activity' => null,
            'repositories' => null,
            'blocks' => null,
            'stopwatches' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
