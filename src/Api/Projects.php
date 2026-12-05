<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiCreateProjectColumnOption from PayloadTypes
 * @phpstan-import-type ApiCreateProjectOption from PayloadTypes
 * @phpstan-import-type ApiEditProjectColumnOption from PayloadTypes
 * @phpstan-import-type ApiEditProjectOption from PayloadTypes
 * @phpstan-import-type ApiIssue from PayloadTypes
 * @phpstan-import-type ApiMoveProjectColumnsOption from PayloadTypes
 * @phpstan-import-type ApiMoveProjectIssueOption from PayloadTypes
 * @phpstan-import-type ApiProject from PayloadTypes
 * @phpstan-import-type ApiProjectColumn from PayloadTypes
 */
final class Projects extends AbstractApi
{
    private string $scope = '/user/projects';

    public function forRepository(string $owner, string $repo): self
    {
        $projects = clone $this;
        $projects->scope = self::repositoryPath($owner, $repo).'/projects';

        return $projects;
    }

    public function forOrganization(string $organization): self
    {
        $projects = clone $this;
        $projects->scope = '/orgs/'.self::segment($organization).'/projects';

        return $projects;
    }

    /**
     * @param array{state?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiProject>
     */
    public function all(array $parameters = []): array
    {
        return $this->get($this->scope, $parameters, true);
    }

    /**
     * @return ApiProject
     */
    public function show(int $projectId): array
    {
        return $this->get($this->scope.'/'.self::id($projectId));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiProjectColumn>
     */
    public function columns(int $projectId, array $parameters = []): array
    {
        return $this->get($this->scope.'/'.self::id($projectId).'/columns', $parameters, true);
    }

    /**
     * @return ApiProjectColumn
     */
    public function column(int $projectId, int $columnId): array
    {
        return $this->get($this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiIssue>
     */
    public function columnIssues(int $projectId, int $columnId, array $parameters = []): array
    {
        return $this->get($this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId).'/issues', $parameters, true);
    }

    /**
     * @param array{state?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiProject>
     */
    public function forUser(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/projects', $parameters, true);
    }

    /**
     * @param ApiCreateProjectOption $options
     * @return ApiProject
     */
    public function create(array $options): array
    {
        return $this->json('POST', $this->scope, [], $options);
    }

    /**
     * @param ApiEditProjectOption $options
     * @return ApiProject
     */
    public function update(int $projectId, array $options): array
    {
        return $this->json('PATCH', $this->scope.'/'.self::id($projectId), [], $options);
    }

    public function delete(int $projectId): void
    {
        $this->sendJson('DELETE', $this->scope.'/'.self::id($projectId));
    }

    /**
     * @param ApiCreateProjectColumnOption $options
     * @return ApiProjectColumn
     */
    public function createColumn(int $projectId, array $options): array
    {
        return $this->json('POST', $this->scope.'/'.self::id($projectId).'/columns', [], $options);
    }

    /**
     * @param ApiEditProjectColumnOption $options
     * @return ApiProjectColumn
     */
    public function updateColumn(int $projectId, int $columnId, array $options): array
    {
        return $this->json('PATCH', $this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId), [], $options);
    }

    public function deleteColumn(int $projectId, int $columnId): void
    {
        $this->sendJson('DELETE', $this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId));
    }

    public function setDefaultColumn(int $projectId, int $columnId): void
    {
        $this->sendJson('POST', $this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId).'/default');
    }

    /**
     * @param ApiMoveProjectColumnsOption $options
     */
    public function reorderColumns(int $projectId, array $options): void
    {
        $this->sendJson('POST', $this->scope.'/'.self::id($projectId).'/columns/move', [], $options);
    }

    public function addIssue(int $projectId, int $columnId, int $issueId): void
    {
        $this->sendJson('POST', $this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId).'/issues/'.self::id($issueId));
    }

    public function removeIssue(int $projectId, int $columnId, int $issueId): void
    {
        $this->sendJson('DELETE', $this->scope.'/'.self::id($projectId).'/columns/'.self::id($columnId).'/issues/'.self::id($issueId));
    }

    /**
     * @param ApiMoveProjectIssueOption $options
     */
    public function moveIssue(int $projectId, int $issueId, array $options): void
    {
        $this->sendJson('POST', $this->scope.'/'.self::id($projectId).'/issues/'.self::id($issueId).'/move', [], $options);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            'columns' => null,
            'columnIssues' => null,
            'forUser' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
