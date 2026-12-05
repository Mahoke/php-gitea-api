<?php

declare(strict_types=1);

namespace Gitea\Api;

use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiAddCollaboratorOption from PayloadTypes
 * @phpstan-import-type ApiCreateDeployKeyTokenOption from PayloadTypes
 * @phpstan-import-type ApiCreateHookOption from PayloadTypes
 * @phpstan-import-type ApiCreateKeyOption from PayloadTypes
 * @phpstan-import-type ApiDeployKey from PayloadTypes
 * @phpstan-import-type ApiEditGitHookOption from PayloadTypes
 * @phpstan-import-type ApiEditHookOption from PayloadTypes
 * @phpstan-import-type ApiGitHook from PayloadTypes
 * @phpstan-import-type ApiHook from PayloadTypes
 * @phpstan-import-type ApiRepoCollaboratorPermission from PayloadTypes
 * @phpstan-import-type ApiTeam from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 */
final class RepositoryAccess extends AbstractApi
{
    /**
     * List a repository's collaborators.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function collaborators(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/collaborators', $parameters, true);
    }

    /** Check if a user is a collaborator of a repository. */
    public function checkCollaborator(string $owner, string $repo, string $collaborator): void
    {
        $this->sendJson('GET', self::repositoryPath($owner, $repo).'/collaborators/'.self::segment($collaborator));
    }

    /**
     * Get repository permissions for a user.
     *
     * @return ApiRepoCollaboratorPermission
     */
    public function collaboratorPermission(string $owner, string $repo, string $collaborator): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/collaborators/'.self::segment($collaborator).'/permission');
    }

    /**
     * List a repository's teams.
     *
     * @return array<int, ApiTeam>
     */
    public function teams(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/teams');
    }

    /**
     * Check if a team is assigned to a repository.
     *
     * @return ApiTeam
     */
    public function team(string $owner, string $repo, string $team): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/teams/'.self::segment($team));
    }

    /**
     * List a repository's keys.
     *
     * @param array{key_id?: int|null, fingerprint?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiDeployKey>
     */
    public function deployKeys(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/keys', $parameters, true);
    }

    /**
     * Get a repository's key by id.
     *
     * @return ApiDeployKey
     */
    public function deployKey(string $owner, string $repo, int $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/keys/'.self::id($id));
    }

    /**
     * List the hooks in a repository.
     *
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiHook>
     */
    public function hooks(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/hooks', $parameters, true);
    }

    /**
     * Get a hook.
     *
     * @return ApiHook
     */
    public function hook(string $owner, string $repo, int $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/hooks/'.self::id($id));
    }

    /**
     * List the Git hooks in a repository.
     *
     * @return array<int, ApiGitHook>
     */
    public function gitHooks(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/hooks/git');
    }

    /**
     * Get a Git hook.
     *
     * @return ApiGitHook
     */
    public function gitHook(string $owner, string $repo, string $id): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/hooks/git/'.self::segment($id));
    }

    /** Get signing-key.gpg for given repository. */
    public function signingGpgKey(string $owner, string $repo): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/signing-key.gpg', [], 'text/plain');
    }

    /** Get signing-key.pub for given repository. */
    public function signingSshKey(string $owner, string $repo): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/signing-key.pub', [], 'text/plain');
    }

    /**
     * Add or Update a collaborator to a repository.
     *
     * @param ApiAddCollaboratorOption $options
     */
    public function addCollaborator(string $owner, string $repo, string $collaborator, array $options): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/collaborators/'.self::segment($collaborator), [], $options);
    }

    /** Delete a collaborator from a repository. */
    public function removeCollaborator(string $owner, string $repo, string $collaborator): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/collaborators/'.self::segment($collaborator));
    }

    /** Add a team to a repository. */
    public function addTeam(string $owner, string $repo, string $team): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/teams/'.self::segment($team));
    }

    /** Delete a team from a repository. */
    public function removeTeam(string $owner, string $repo, string $team): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/teams/'.self::segment($team));
    }

    /**
     * Add a key to a repository.
     *
     * @param ApiCreateKeyOption $options
     * @return ApiDeployKey
     */
    public function createDeployKey(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/keys', [], $options);
    }

    /** Delete a key from a repository. */
    public function deleteDeployKey(string $owner, string $repo, int $id): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/keys/'.self::id($id));
    }

    /**
     * Add a deploy token to a repository, it authenticates git over HTTPS.
     *
     * @param ApiCreateDeployKeyTokenOption $options
     * @return ApiDeployKey
     */
    public function createDeployToken(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/keys/tokens', [], $options);
    }

    /**
     * Create a hook.
     *
     * @param ApiCreateHookOption $options
     * @return ApiHook
     */
    public function createHook(string $owner, string $repo, #[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/hooks', [], $options);
    }

    /**
     * Edit a hook in a repository.
     *
     * @param ApiEditHookOption $options
     * @return ApiHook
     */
    public function updateHook(string $owner, string $repo, int $id, #[\SensitiveParameter] array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/hooks/'.self::id($id), [], $options);
    }

    /** Delete a hook in a repository. */
    public function deleteHook(string $owner, string $repo, int $id): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/hooks/'.self::id($id));
    }

    /**
     * Test a push webhook.
     *
     * @param array{ref?: string|null, ...} $parameters
     */
    public function testHook(string $owner, string $repo, int $id, array $parameters = []): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/hooks/'.self::id($id).'/tests', $parameters);
    }

    /**
     * Edit a Git hook in a repository.
     *
     * @param ApiEditGitHookOption $options
     * @return ApiGitHook
     */
    public function updateGitHook(string $owner, string $repo, string $id, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/hooks/git/'.self::segment($id), [], $options);
    }

    /** Delete a Git hook in a repository. */
    public function deleteGitHook(string $owner, string $repo, string $id): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/hooks/git/'.self::segment($id));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'collaborators' => null,
            'deployKeys' => null,
            'hooks' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
