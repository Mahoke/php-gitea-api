<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;

/**
 * @phpstan-import-type ApiComment from PayloadTypes
 * @phpstan-import-type ApiCreateIssueCommentOption from PayloadTypes
 * @phpstan-import-type ApiEditIssueCommentOption from PayloadTypes
 * @phpstan-import-type ApiEditReactionOption from PayloadTypes
 * @phpstan-import-type ApiReaction from PayloadTypes
 * @phpstan-import-type ApiTimelineComment from PayloadTypes
 */
final class IssueComments extends AbstractApi
{
    /**
     * @param array{since?: string|null, before?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiComment>
     */
    public function forRepository(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/comments', $parameters, true);
    }

    /**
     * @param array{since?: string|null, before?: string|null, ...} $parameters
     * @return array<int, ApiComment>
     */
    public function forIssue(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/comments', $parameters);
    }

    /**
     * @param array{since?: string|null, page?: positive-int|null, limit?: positive-int|null, before?: string|null, ...} $parameters
     * @return array<int, ApiTimelineComment>
     */
    public function timeline(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/timeline', $parameters, true);
    }

    /**
     * @return ApiComment|null
     */
    public function show(string $owner, string $repo, int $commentId): ?array
    {
        $response = $this->sendJson('GET', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId));
        return $response->getStatusCode() === 204 ? null : JsonArray::decode((string) $response->getBody());
    }

    /**
     * @return array<int, ApiReaction>
     */
    public function reactions(string $owner, string $repo, int $commentId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/reactions', nullAsEmpty: true);
    }

    /**
     * @param ApiCreateIssueCommentOption $options
     * @return ApiComment
     */
    public function create(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/comments', [], $options);
    }

    /**
     * @param ApiEditIssueCommentOption $options
     * @return ApiComment|null
     */
    public function update(string $owner, string $repo, int $commentId, array $options): ?array
    {
        $response = $this->sendJson('PATCH', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId), [], $options);
        return $response->getStatusCode() === 204 ? null : JsonArray::decode((string) $response->getBody());
    }

    public function delete(string $owner, string $repo, int $commentId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId));
    }

    /**
     * Use the legacy issue-scoped comment route when needed.
     *
     * @param ApiEditIssueCommentOption $options
     * @return ApiComment|null
     */
    public function updateByIssue(string $owner, string $repo, int $number, int $commentId, array $options): ?array
    {
        $response = $this->sendJson('PATCH', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/comments/'.self::id($commentId), [], $options);
        return $response->getStatusCode() === 204 ? null : JsonArray::decode((string) $response->getBody());
    }

    /** Use the legacy issue-scoped comment route when needed. */
    public function deleteByIssue(string $owner, string $repo, int $number, int $commentId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/comments/'.self::id($commentId));
    }

    /**
     * @param ApiEditReactionOption $options
     * @return ApiReaction
     */
    public function addReaction(string $owner, string $repo, int $commentId, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/reactions', [], $options);
    }

    /**
     * @param ApiEditReactionOption $options
     */
    public function removeReaction(string $owner, string $repo, int $commentId, array $options): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/reactions', [], $options);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'forRepository' => null,
            'timeline' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
