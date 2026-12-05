<?php

declare(strict_types=1);

namespace Gitea\Api;

use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiAttachment from PayloadTypes
 * @phpstan-import-type ApiCreateReleaseOption from PayloadTypes
 * @phpstan-import-type ApiEditAttachmentOptions from PayloadTypes
 * @phpstan-import-type ApiEditReleaseOption from PayloadTypes
 * @phpstan-import-type ApiRelease from PayloadTypes
 */
final class Releases extends AbstractApi
{
    /**
     * List a repo's releases.
     *
     * @param array{
     *     draft?: bool|null,
     *     'pre-release'?: bool|null,
     *     tag_filter?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiRelease>
     */
    public function all(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases', $parameters, true);
    }

    /**
     * Get a release.
     *
     * @return ApiRelease
     */
    public function show(string $owner, string $repo, int $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases/'.self::id($id));
    }

    /**
     * Gets the most recent non-prerelease, non-draft release of a repository, sorted by created_at.
     *
     * @return ApiRelease
     */
    public function latest(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases/latest');
    }

    /**
     * Get a release by tag name.
     *
     * @return ApiRelease
     */
    public function byTag(string $owner, string $repo, string $tag): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases/tags/'.self::segment($tag));
    }

    /**
     * List release's attachments.
     *
     * @return array<int, ApiAttachment>
     */
    public function assets(string $owner, string $repo, int $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases/'.self::id($id).'/assets');
    }

    /**
     * Upload a release attachment from a readable PSR-7 stream.
     *
     * @return ApiAttachment
     */
    public function uploadAsset(
        string $owner,
        string $repo,
        int $releaseId,
        string $name,
        StreamInterface $attachment,
    ): array {
        return $this->uploadAttachment(
            self::repositoryPath($owner, $repo).'/releases/'.self::id($releaseId).'/assets',
            $name,
            $attachment,
        );
    }

    /**
     * Get a release attachment.
     *
     * @return ApiAttachment
     */
    public function asset(string $owner, string $repo, int $id, int $attachmentId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/releases/'.self::id($id).'/assets/'.self::id($attachmentId));
    }

    /**
     * Create a release.
     *
     * @param ApiCreateReleaseOption $options
     * @return ApiRelease
     */
    public function create(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/releases', [], $options);
    }

    /**
     * Update a release.
     *
     * @param ApiEditReleaseOption $options
     * @return ApiRelease
     */
    public function update(string $owner, string $repo, int $id, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/releases/'.self::id($id), [], $options);
    }

    /** Delete a release. */
    public function delete(string $owner, string $repo, int $id): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/releases/'.self::id($id));
    }

    /** Delete a release by tag name. */
    public function deleteByTag(string $owner, string $repo, string $tag): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/releases/tags/'.self::segment($tag));
    }

    /**
     * Edit a release attachment.
     *
     * @param ApiEditAttachmentOptions $options
     * @return ApiAttachment
     */
    public function updateAsset(string $owner, string $repo, int $id, int $attachmentId, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/releases/'.self::id($id).'/assets/'.self::id($attachmentId), [], $options);
    }

    /** Delete a release attachment. */
    public function deleteAsset(string $owner, string $repo, int $id, int $attachmentId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/releases/'.self::id($id).'/assets/'.self::id($attachmentId));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
