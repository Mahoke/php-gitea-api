<?php

declare(strict_types=1);

namespace Gitea\Api;

use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiAnnotatedTag from PayloadTypes
 * @phpstan-import-type ApiBranch from PayloadTypes
 * @phpstan-import-type ApiBranchProtection from PayloadTypes
 * @phpstan-import-type ApiCombinedStatus from PayloadTypes
 * @phpstan-import-type ApiCommit from PayloadTypes
 * @phpstan-import-type ApiCommitStatus from PayloadTypes
 * @phpstan-import-type ApiCompare from PayloadTypes
 * @phpstan-import-type ApiCreateBranchProtectionOption from PayloadTypes
 * @phpstan-import-type ApiCreateBranchRepoOption from PayloadTypes
 * @phpstan-import-type ApiCreateStatusOption from PayloadTypes
 * @phpstan-import-type ApiCreateTagOption from PayloadTypes
 * @phpstan-import-type ApiCreateTagProtectionOption from PayloadTypes
 * @phpstan-import-type ApiEditBranchProtectionOption from PayloadTypes
 * @phpstan-import-type ApiEditTagProtectionOption from PayloadTypes
 * @phpstan-import-type ApiGitBlobResponse from PayloadTypes
 * @phpstan-import-type ApiGitTreeResponse from PayloadTypes
 * @phpstan-import-type ApiNote from PayloadTypes
 * @phpstan-import-type ApiReference from PayloadTypes
 * @phpstan-import-type ApiRenameBranchRepoOption from PayloadTypes
 * @phpstan-import-type ApiTag from PayloadTypes
 * @phpstan-import-type ApiTagProtection from PayloadTypes
 * @phpstan-import-type ApiUpdateBranchProtectionPriories from PayloadTypes
 * @phpstan-import-type ApiUpdateBranchRepoOption from PayloadTypes
 */
final class Git extends AbstractApi
{
    /**
     * List a repository's branches.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, q?: string|null, ...} $parameters
     * @return array<int, ApiBranch>
     */
    public function branches(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/branches', $parameters, true);
    }

    /**
     * Retrieve a specific branch from a repository, including its effective branch protection.
     *
     * @return ApiBranch
     */
    public function branch(string $owner, string $repo, string $branch): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/branches/'.self::path($branch));
    }

    /**
     * List branch protections for a repository.
     *
     * @return array<int, ApiBranchProtection>
     */
    public function branchProtections(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/branch_protections');
    }

    /**
     * Get a specific branch protection for the repository.
     *
     * @return ApiBranchProtection
     */
    public function branchProtection(string $owner, string $repo, string $name): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/branch_protections/'.self::path($name));
    }

    /**
     * List tag protections for a repository.
     *
     * @return array<int, ApiTagProtection>
     */
    public function tagProtections(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/tag_protections');
    }

    /**
     * Get a specific tag protection for the repository.
     *
     * @return ApiTagProtection
     */
    public function tagProtection(string $owner, string $repo, int $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/tag_protections/'.self::id($id));
    }

    /**
     * List a repository's tags.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiTag>
     */
    public function tags(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/tags', $parameters, true);
    }

    /**
     * Get the tag of a repository by tag name.
     *
     * @return ApiTag
     */
    public function tag(string $owner, string $repo, string $tag): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/tags/'.self::path($tag));
    }

    /**
     * Get a list of all commits from a repository.
     *
     * @param array{
     *     sha?: string|null,
     *     path?: string|null,
     *     since?: string|null,
     *     until?: string|null,
     *     stat?: bool|null,
     *     verification?: bool|null,
     *     files?: bool|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     not?: string|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiCommit>
     */
    public function commits(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/commits', $parameters, true);
    }

    /**
     * Get a single commit from a repository, it has a GitHub-compatible alias "/repos/{owner}/{repo}/commits/{ref}".
     *
     * @param array{stat?: bool|null, verification?: bool|null, files?: bool|null, ...} $parameters
     * @return ApiCommit
     */
    public function commit(string $owner, string $repo, string $sha, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/commits/'.self::segment($sha), $parameters);
    }

    /**
     * Get a commit's combined status, by branch/tag/commit reference.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return ApiCombinedStatus
     */
    public function combinedStatus(string $owner, string $repo, string $ref, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/commits/'.self::path($ref).'/status', $parameters, true);
    }

    /**
     * Get a commit's statuses, by branch/tag/commit reference.
     *
     * @param array{sort?: string|null, state?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiCommitStatus>
     */
    public function statusesByRef(string $owner, string $repo, string $ref, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/commits/'.self::path($ref).'/statuses', $parameters, true);
    }

    /**
     * Get a commit's statuses.
     *
     * @param array{sort?: string|null, state?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiCommitStatus>
     */
    public function statuses(string $owner, string $repo, string $sha, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/statuses/'.self::segment($sha), $parameters, true);
    }

    /**
     * Return comparison metadata, or a stream when output is diff or patch.
     *
     * @param array{output?: string|null, verification?: bool|null, files?: bool|null, ...} $parameters
     * @return ApiCompare|StreamInterface
     */
    public function compare(
        string $owner,
        string $repo,
        string $baseHead,
        array $parameters = [],
    ): array|StreamInterface {
        if (in_array($parameters['output'] ?? null, ['diff', 'patch'], true)) {
            return $this->download(self::repositoryPath($owner, $repo).'/compare/'.self::path($baseHead), $parameters, 'text/plain');
        }

        return $this->get(self::repositoryPath($owner, $repo).'/compare/'.self::path($baseHead), $parameters);
    }

    /** Get a commit's diff or patch. */
    public function commitDiff(string $owner, string $repo, string $sha, string $format): StreamInterface
    {
        if (!in_array($format, ['diff', 'patch'], true)) {
            throw new \InvalidArgumentException('Use diff or patch.');
        }

        return $this->download(self::repositoryPath($owner, $repo).'/git/commits/'.self::segment($sha).'.'.self::segment($format), [], 'text/plain');
    }

    /**
     * Get an archive of a repository.
     *
     * @param array{path?: array<array-key, string|null>|null, ...} $parameters
     */
    public function archive(string $owner, string $repo, string $archive, array $parameters = []): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/archive/'.self::path($archive), $parameters, 'application/octet-stream');
    }

    /**
     * Get specified ref or filtered repository's refs.
     *
     * @return array<int, ApiReference>
     */
    public function refs(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/refs');
    }

    /**
     * Get specified ref or filtered repository's refs.
     *
     * @return array<int, ApiReference>
     */
    public function refsMatching(string $owner, string $repo, string $ref): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/refs/'.self::path($ref));
    }

    /**
     * Gets the blob of a repository.
     *
     * @return ApiGitBlobResponse
     */
    public function blob(string $owner, string $repo, string $sha): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/blobs/'.self::segment($sha));
    }

    /**
     * Gets the tree of a repository.
     *
     * @param array{recursive?: bool|null, page?: positive-int|null, per_page?: positive-int|null, ...} $parameters
     * @return ApiGitTreeResponse
     */
    public function tree(string $owner, string $repo, string $sha, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/trees/'.self::segment($sha), $this->pageParameters($parameters, 'per_page'));
    }

    /**
     * Gets the tag object of an annotated tag (not lightweight tags).
     *
     * @return ApiAnnotatedTag
     */
    public function annotatedTag(string $owner, string $repo, string $sha): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/tags/'.self::segment($sha));
    }

    /**
     * Get a note corresponding to a single commit from a repository.
     *
     * @param array{verification?: bool|null, files?: bool|null, ...} $parameters
     * @return ApiNote
     */
    public function note(string $owner, string $repo, string $sha, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/git/notes/'.self::segment($sha), $parameters);
    }

    /**
     * Create a branch.
     *
     * @param ApiCreateBranchRepoOption $options
     * @return ApiBranch
     */
    public function createBranch(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/branches', [], $options);
    }

    /**
     * Update a branch reference to a new commit.
     *
     * @param ApiUpdateBranchRepoOption $options
     */
    public function updateBranch(string $owner, string $repo, string $branch, array $options): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/branches/'.self::path($branch), [], $options);
    }

    /**
     * Rename a branch.
     *
     * @param ApiRenameBranchRepoOption $options
     */
    public function renameBranch(string $owner, string $repo, string $branch, array $options): void
    {
        $this->sendJson('PATCH', self::repositoryPath($owner, $repo).'/branches/'.self::path($branch), [], $options);
    }

    /** Delete a specific branch from a repository. */
    public function deleteBranch(string $owner, string $repo, string $branch): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/branches/'.self::path($branch));
    }

    /**
     * Create a branch protections for a repository.
     *
     * @param ApiCreateBranchProtectionOption $options
     * @return ApiBranchProtection
     */
    public function createBranchProtection(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/branch_protections', [], $options);
    }

    /**
     * Edit a branch protections for a repository. Only fields that are set will be changed.
     *
     * @param ApiEditBranchProtectionOption $options
     * @return ApiBranchProtection
     */
    public function updateBranchProtection(string $owner, string $repo, string $name, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/branch_protections/'.self::path($name), [], $options);
    }

    /** Delete a specific branch protection for the repository. */
    public function deleteBranchProtection(string $owner, string $repo, string $name): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/branch_protections/'.self::path($name));
    }

    /**
     * Update the priorities of branch protections for a repository.
     *
     * @param ApiUpdateBranchProtectionPriories $options
     */
    public function reorderBranchProtections(string $owner, string $repo, array $options): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/branch_protections/priority', [], $options);
    }

    /**
     * Create a tag protections for a repository.
     *
     * @param ApiCreateTagProtectionOption $options
     * @return ApiTagProtection
     */
    public function createTagProtection(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/tag_protections', [], $options);
    }

    /**
     * Edit a tag protections for a repository. Only fields that are set will be changed.
     *
     * @param ApiEditTagProtectionOption $options
     * @return ApiTagProtection
     */
    public function updateTagProtection(string $owner, string $repo, int $id, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/tag_protections/'.self::id($id), [], $options);
    }

    /** Delete a specific tag protection for the repository. */
    public function deleteTagProtection(string $owner, string $repo, int $id): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/tag_protections/'.self::id($id));
    }

    /**
     * Create a new git tag in a repository.
     *
     * @param ApiCreateTagOption $options
     * @return ApiTag
     */
    public function createTag(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/tags', [], $options);
    }

    /** Delete a repository's tag by name. */
    public function deleteTag(string $owner, string $repo, string $tag): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/tags/'.self::path($tag));
    }

    /**
     * Create a commit status.
     *
     * @param ApiCreateStatusOption $options
     * @return ApiCommitStatus
     */
    public function createStatus(string $owner, string $repo, string $sha, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/statuses/'.self::segment($sha), [], $options);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'branches' => null,
            'tags' => null,
            'commits' => null,
            'combinedStatus' => 'statuses',
            'statusesByRef' => null,
            'statuses' => null,
            'tree' => 'tree',
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
