<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiActivity from PayloadTypes
 * @phpstan-import-type ApiContentsResponse from PayloadTypes
 * @phpstan-import-type ApiCreateForkOption from PayloadTypes
 * @phpstan-import-type ApiCreatePushMirrorOption from PayloadTypes
 * @phpstan-import-type ApiCreateRepoOption from PayloadTypes
 * @phpstan-import-type ApiEditRepoOption from PayloadTypes
 * @phpstan-import-type ApiGenerateRepoOption from PayloadTypes
 * @phpstan-import-type ApiMergeUpstreamRequest from PayloadTypes
 * @phpstan-import-type ApiMergeUpstreamResponse from PayloadTypes
 * @phpstan-import-type ApiMigrateRepoOptions from PayloadTypes
 * @phpstan-import-type ApiPushMirror from PayloadTypes
 * @phpstan-import-type ApiRepoTopicOptions from PayloadTypes
 * @phpstan-import-type ApiRepository from PayloadTypes
 * @phpstan-import-type ApiSearchResults from PayloadTypes
 * @phpstan-import-type ApiTopicListResponse from PayloadTypes
 * @phpstan-import-type ApiTopicName from PayloadTypes
 * @phpstan-import-type ApiTransferRepoOption from PayloadTypes
 * @phpstan-import-type ApiUpdateRepoAvatarOption from PayloadTypes
 */
final class Repositories extends AbstractApi
{
    /**
     * @return ApiRepository
     */
    public function show(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo));
    }

    /**
     * Returns a directory array or a file object; file content remains base64 encoded.
     *
     * @return ApiContentsResponse|array<int, ApiContentsResponse>
     */
    public function contents(string $owner, string $repo, string $filepath = '', ?string $ref = null): array
    {
        $path = $filepath === '' ? '' : implode('/', array_map(self::segment(...), explode('/', $filepath)));
        return $this->get(
            self::repositoryPath($owner, $repo).'/contents'.($path === '' ? '' : '/'.$path),
            $ref === null ? [] : ['ref' => $ref]
        );
    }

    /**
     * Get a repository by id.
     *
     * @return ApiRepository
     */
    public function byId(int $id): array
    {
        return $this->get('/repositories/'.self::id($id));
    }

    /**
     * Search for repositories.
     *
     * @param array{
     *     q?: string|null,
     *     topic?: bool|null,
     *     includeDesc?: bool|null,
     *     uid?: int|null,
     *     priority_owner_id?: int|null,
     *     team_id?: int|null,
     *     starredBy?: int|null,
     *     private?: bool|null,
     *     is_private?: bool|null,
     *     template?: bool|null,
     *     archived?: bool|null,
     *     mode?: string|null,
     *     exclusive?: bool|null,
     *     sort?: string|null,
     *     order?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return ApiSearchResults
     */
    public function search(array $parameters = []): array
    {
        return $this->get('/repos/search', $parameters, true);
    }

    /**
     * List the repos that the authenticated user owns.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function forCurrentUser(array $parameters = []): array
    {
        return $this->get('/user/repos', $parameters, true);
    }

    /**
     * List an organization's repos.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function forOrganization(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/repos', $parameters, true);
    }

    /**
     * List a repository's activity feeds.
     *
     * @param array{date?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActivity>
     */
    public function activity(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/activities/feeds', $parameters, true);
    }

    /**
     * List a repository's forks.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiRepository>
     */
    public function forks(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/forks', $parameters, true);
    }

    /**
     * Get languages and number of bytes of code written.
     *
     * @return array<string, int>
     */
    public function languages(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/languages');
    }

    /**
     * Get repo licenses.
     *
     * @return array<int, string>
     */
    public function licenses(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/licenses');
    }

    /**
     * Get list of topics that a repository has.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return ApiTopicName
     */
    public function topics(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/topics', $parameters, true);
    }

    /**
     * search topics via keyword.
     *
     * @param array{q?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return ApiTopicListResponse
     */
    public function searchTopics(string $query, array $parameters = []): array
    {
        return $this->get('/topics/search', ['q' => $query] + $parameters, true);
    }

    /**
     * Get all push mirrors of the repository.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiPushMirror>
     */
    public function pushMirrors(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/push_mirrors', $parameters, true);
    }

    /**
     * Get push mirror of the repository by remoteName.
     *
     * @return ApiPushMirror
     */
    public function pushMirror(string $owner, string $repo, string $name): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/push_mirrors/'.self::segment($name));
    }

    /**
     * Create a repository.
     *
     * @param ApiCreateRepoOption $options
     * @return ApiRepository
     */
    public function create(array $options): array
    {
        return $this->json('POST', '/user/repos', [], $options);
    }

    /**
     * Create a repository in an organization.
     *
     * @param ApiCreateRepoOption $options
     * @return ApiRepository
     */
    public function createForOrganization(string $org, array $options): array
    {
        return $this->json('POST', '/orgs/'.self::segment($org).'/repos', [], $options);
    }

    /**
     * Edit a repository's properties. Only fields that are set will be changed.
     *
     * @param ApiEditRepoOption $options
     * @return ApiRepository
     */
    public function update(string $owner, string $repo, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo), [], $options);
    }

    /** Delete a repository. */
    public function delete(string $owner, string $repo): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo));
    }

    /**
     * Migrate a remote git repository.
     *
     * @param ApiMigrateRepoOptions $options
     * @return ApiRepository
     */
    public function migrate(#[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', '/repos/migrate', [], $options);
    }

    /**
     * Create a repository using a template.
     *
     * @param ApiGenerateRepoOption $options
     * @return ApiRepository
     */
    public function fromTemplate(string $templateOwner, string $templateRepo, array $options): array
    {
        return $this->json('POST', '/repos/'.self::segment($templateOwner).'/'.self::segment($templateRepo).'/generate', [], $options);
    }

    /**
     * Fork a repository.
     *
     * @param ApiCreateForkOption $options
     * @return ApiRepository
     */
    public function createFork(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/forks', [], $options);
    }

    /**
     * Merge a branch from upstream.
     *
     * @param ApiMergeUpstreamRequest $options
     * @return ApiMergeUpstreamResponse
     */
    public function mergeUpstream(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/merge-upstream', [], $options);
    }

    /**
     * Update avatar.
     *
     * @param ApiUpdateRepoAvatarOption $options
     */
    public function updateAvatar(string $owner, string $repo, array $options): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/avatar', [], $options);
    }

    /** Delete avatar. */
    public function deleteAvatar(string $owner, string $repo): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/avatar');
    }

    /** Sync a mirrored repository. */
    public function syncMirror(string $owner, string $repo): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/mirror-sync');
    }

    /**
     * add a push mirror to the repository.
     *
     * @param ApiCreatePushMirrorOption $options
     * @return ApiPushMirror
     */
    public function addPushMirror(string $owner, string $repo, #[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/push_mirrors', [], $options);
    }

    /** deletes a push mirror from a repository by remoteName. */
    public function deletePushMirror(string $owner, string $repo, string $name): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/push_mirrors/'.self::segment($name));
    }

    /** Sync all push mirrored repository. */
    public function syncPushMirrors(string $owner, string $repo): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/push_mirrors-sync');
    }

    /**
     * Replace list of topics for a repository.
     *
     * @param ApiRepoTopicOptions $options
     */
    public function replaceTopics(string $owner, string $repo, array $options): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/topics', [], $options);
    }

    /** Add a topic to a repository. */
    public function addTopic(string $owner, string $repo, string $topic): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/topics/'.self::segment($topic));
    }

    /** Delete a topic from a repository. */
    public function deleteTopic(string $owner, string $repo, string $topic): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/topics/'.self::segment($topic));
    }

    /**
     * Transfer a repo ownership.
     *
     * @param ApiTransferRepoOption $options
     * @return ApiRepository
     */
    public function transfer(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/transfer', [], $options);
    }

    /**
     * Accept a repo transfer.
     *
     * @return ApiRepository
     */
    public function acceptTransfer(string $owner, string $repo): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/transfer/accept');
    }

    /**
     * Reject a repo transfer.
     *
     * @return ApiRepository
     */
    public function rejectTransfer(string $owner, string $repo): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/transfer/reject');
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'search' => 'data',
            'forCurrentUser' => null,
            'forOrganization' => null,
            'activity' => null,
            'forks' => null,
            'topics' => 'topics',
            'searchTopics' => 'topics',
            'pushMirrors' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
