<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;
use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiApplyDiffPatchFileOptions from PayloadTypes
 * @phpstan-import-type ApiChangeFilesOptions from PayloadTypes
 * @phpstan-import-type ApiContentsExtResponse from PayloadTypes
 * @phpstan-import-type ApiContentsResponse from PayloadTypes
 * @phpstan-import-type ApiCreateFileOptions from PayloadTypes
 * @phpstan-import-type ApiDeleteFileOptions from PayloadTypes
 * @phpstan-import-type ApiFileDeleteResponse from PayloadTypes
 * @phpstan-import-type ApiFileResponse from PayloadTypes
 * @phpstan-import-type ApiFilesResponse from PayloadTypes
 * @phpstan-import-type ApiUpdateFileOptions from PayloadTypes
 */
final class RepositoryContents extends AbstractApi
{
    /**
     * List entries in the repository root at an optional ref.
     *
     * @param array{ref?: string|null, ...} $parameters
     * @return array<int, ApiContentsResponse>
     */
    public function rootDirectory(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/contents', $parameters);
    }

    /**
     * Get a file or directory as an extended contents envelope.
     *
     * @param array{ref?: string|null, includes?: string|null, ...} $parameters
     * @return ApiContentsExtResponse
     */
    public function extended(string $owner, string $repo, string $filepath, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/contents-ext/'.self::path($filepath), $parameters);
    }

    /**
     * Get a file from a repository.
     *
     * @param array{ref?: string|null, ...} $parameters
     */
    public function raw(string $owner, string $repo, string $filepath, array $parameters = []): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/raw/'.self::path($filepath), $parameters);
    }

    /**
     * Download a file or the Git LFS object it points to.
     *
     * @param array{ref?: string|null, ...} $parameters
     */
    public function media(string $owner, string $repo, string $filepath, array $parameters = []): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/media/'.self::path($filepath), $parameters);
    }

    /**
     * Get the EditorConfig definitions of a file in a repository.
     *
     * @param array{ref?: string|null, ...} $parameters
     */
    public function editorConfig(string $owner, string $repo, string $filepath, array $parameters = []): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/editorconfig/'.self::segment($filepath), $parameters, 'text/plain');
    }

    /**
     * Get metadata and contents for a list of paths using a JSON-encoded query parameter.
     *
     * @param array<int, string> $files
     * @return array<int, ApiContentsResponse>
     */
    public function files(string $owner, string $repo, array $files, ?string $ref = null): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/file-contents', ['ref' => $ref, 'body' => JsonArray::encode(['files' => $files])]);
    }

    /**
     * Get metadata and contents for a list of paths using a JSON POST body.
     *
     * @param array<int, string> $files
     * @return array<int, ApiContentsResponse>
     */
    public function filesViaPost(string $owner, string $repo, array $files, ?string $ref = null): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/file-contents', ['ref' => $ref], ['files' => $files]);
    }

    /**
     * Modify multiple files in a repository.
     *
     * @param ApiChangeFilesOptions $options
     * @return ApiFilesResponse
     */
    public function changeFiles(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/contents', [], $options);
    }

    /**
     * Send Gitea file options, with content encoded as base64.
     *
     * @param ApiCreateFileOptions $options
     * @return ApiFileResponse
     */
    public function createFile(string $owner, string $repo, string $filepath, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/contents/'.self::path($filepath), [], $options);
    }

    /**
     * Send Gitea file options, with content encoded as base64.
     *
     * @param ApiUpdateFileOptions $options
     * @return ApiFileResponse
     */
    public function updateFile(string $owner, string $repo, string $filepath, array $options): array
    {
        return $this->json('PUT', self::repositoryPath($owner, $repo).'/contents/'.self::path($filepath), [], $options);
    }

    /**
     * Delete a file in a repository.
     *
     * @param ApiDeleteFileOptions $options
     * @return ApiFileDeleteResponse
     */
    public function deleteFile(string $owner, string $repo, string $filepath, array $options): array
    {
        return $this->json('DELETE', self::repositoryPath($owner, $repo).'/contents/'.self::path($filepath), [], $options);
    }

    /**
     * Apply a base64-encoded patch with Gitea file change options.
     *
     * @param ApiApplyDiffPatchFileOptions $options
     * @return ApiFileResponse
     */
    public function applyPatch(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/diffpatch', [], $options);
    }

    public function paginationKey(string $method): ?string
    {
        throw new \InvalidArgumentException('This resource has no paginated lists.');
    }
}
