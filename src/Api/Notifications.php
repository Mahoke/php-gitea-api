<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;

/**
 * @phpstan-import-type ApiNotificationCount from PayloadTypes
 * @phpstan-import-type ApiNotificationThread from PayloadTypes
 */
final class Notifications extends AbstractApi
{
    /**
     * @param array{
     *     all?: bool|null,
     *     'status-types'?: array<array-key, string|null>|null,
     *     'subject-type'?: array<array-key, string|null>|null,
     *     since?: string|null,
     *     before?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiNotificationThread>
     */
    public function all(array $parameters = []): array
    {
        return $this->get('/notifications', $parameters, true);
    }

    /**
     * @param array{
     *     all?: bool|null,
     *     'status-types'?: array<array-key, string|null>|null,
     *     'subject-type'?: array<array-key, string|null>|null,
     *     since?: string|null,
     *     before?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiNotificationThread>
     */
    public function forRepository(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/notifications', $parameters, true);
    }

    /**
     * @return ApiNotificationCount
     */
    public function unreadCount(): array
    {
        return $this->get('/notifications/new');
    }

    /**
     * @return ApiNotificationThread
     */
    public function thread(string $id): array
    {
        return $this->get('/notifications/threads/'.self::segment($id));
    }

    /**
     * @param array{
     *     last_read_at?: string|null,
     *     all?: bool|string|null,
     *     'status-types'?: array<array-key, string|null>|null,
     *     'to-status'?: string|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiNotificationThread>|null
     */
    public function mark(array $parameters = []): ?array
    {
        $response = $this->sendJson('PUT', '/notifications', $parameters);
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    /**
     * @param array{
     *     all?: bool|string|null,
     *     'status-types'?: array<array-key, string|null>|null,
     *     'to-status'?: string|null,
     *     last_read_at?: string|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiNotificationThread>|null
     */
    public function markForRepository(string $owner, string $repo, array $parameters = []): ?array
    {
        $response = $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/notifications', $parameters);
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    /**
     * @param array{'to-status'?: string|null, ...} $parameters
     * @return ApiNotificationThread|null
     */
    public function markThread(string $id, array $parameters = []): ?array
    {
        $response = $this->sendJson('PATCH', '/notifications/threads/'.self::segment($id), $parameters);
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            'forRepository' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
