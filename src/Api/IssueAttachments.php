<?php

declare(strict_types=1);

namespace Gitea\Api;

use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiAttachment from PayloadTypes
 * @phpstan-import-type ApiEditAttachmentOptions from PayloadTypes
 */
final class IssueAttachments extends AbstractApi
{
    /**
     * @return array<int, ApiAttachment>
     */
    public function forIssue(string $owner, string $repo, int $number): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assets');
    }

    /**
     * @return ApiAttachment
     */
    public function show(string $owner, string $repo, int $number, int $attachmentId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assets/'.self::id($attachmentId));
    }

    /**
     * @return array<int, ApiAttachment>
     */
    public function forComment(string $owner, string $repo, int $commentId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/assets');
    }

    /**
     * @return ApiAttachment
     */
    public function showForComment(string $owner, string $repo, int $commentId, int $attachmentId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/assets/'.self::id($attachmentId));
    }

    /**
     * @return ApiAttachment
     */
    public function upload(string $owner, string $repo, int $number, string $name, StreamInterface $attachment): array
    {
        return $this->uploadAttachment(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assets', $name, $attachment);
    }

    /** @return ApiAttachment */
    public function uploadForComment(
        string $owner,
        string $repo,
        int $commentId,
        string $name,
        StreamInterface $attachment,
    ): array {
        return $this->uploadAttachment(self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/assets', $name, $attachment);
    }

    /**
     * @param ApiEditAttachmentOptions $options
     * @return ApiAttachment
     */
    public function update(string $owner, string $repo, int $number, int $attachmentId, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assets/'.self::id($attachmentId), [], $options);
    }

    /**
     * @param ApiEditAttachmentOptions $options
     * @return ApiAttachment
     */
    public function updateForComment(
        string $owner,
        string $repo,
        int $commentId,
        int $attachmentId,
        array $options,
    ): array {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/assets/'.self::id($attachmentId), [], $options);
    }

    public function delete(string $owner, string $repo, int $number, int $attachmentId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assets/'.self::id($attachmentId));
    }

    public function deleteForComment(string $owner, string $repo, int $commentId, int $attachmentId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/comments/'.self::id($commentId).'/assets/'.self::id($attachmentId));
    }

    public function paginationKey(string $method): ?string
    {
        throw new \InvalidArgumentException('This resource has no paginated lists.');
    }
}
