<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\Exception\RuntimeException;

/**
 * @phpstan-import-type ApiActionWorkflow from PayloadTypes as Workflow
 * @phpstan-import-type ApiActionWorkflowRun from PayloadTypes as WorkflowRun
 * @phpstan-import-type ApiActionWorkflowJob from PayloadTypes as WorkflowJob
 * @phpstan-type WorkflowRunsPage array{total_count?: int, workflow_runs?: list<WorkflowRun>, ...}
 * @phpstan-type WorkflowJobsPage array{total_count?: int, jobs?: list<WorkflowJob>, ...}
 */
final class Actions extends AbstractApi
{
    /**
     * Gitea returns all workflows in one envelope (no page/limit parameters).
     *
     * @return array{total_count?: int, workflows: list<Workflow>, ...}
     */
    public function workflows(string $owner, string $repo): array
    {
        $response = $this->get(self::repositoryPath($owner, $repo).'/actions/workflows');
        $response['workflows'] = self::requireList($response['workflows'] ?? null, 'workflows');

        return $response;
    }

    /**
     * @param array{
     *     branch?: string|null,
     *     event?: string|null,
     *     status?: string|null,
     *     actor?: string|null,
     *     head_sha?: string|null,
     *     exclude_pull_requests?: bool|null,
     *     scoped_workflow_source_repo_id?: int|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array{total_count?: int, workflow_runs: list<WorkflowRun>, ...}
     */
    public function runs(string $owner, string $repo, string $workflowId, array $parameters = []): array
    {
        $response = $this->get(self::repositoryPath($owner, $repo).'/actions/workflows/'.self::segment($workflowId).'/runs', $parameters, true);
        $response['workflow_runs'] = self::requireList($response['workflow_runs'] ?? null, 'workflow_runs');

        return $response;
    }

    /** @return WorkflowRun */
    public function run(string $owner, string $repo, int $runId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runs/'.self::runId($runId));
    }

    /**
     * @param array{
     *     status?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     sort?: string|null,
     *     order?: string|null,
     *     ...,
     * } $parameters
     * @return array{total_count?: int, jobs: list<WorkflowJob>, ...}
     */
    public function jobs(string $owner, string $repo, int $runId, array $parameters = []): array
    {
        $response = $this->get(self::repositoryPath($owner, $repo).'/actions/runs/'.self::runId($runId).'/jobs', $parameters, true);
        $response['jobs'] = self::requireList($response['jobs'] ?? null, 'jobs');

        return $response;
    }

    /** @return list<array<array-key, mixed>> */
    private static function requireList(mixed $value, string $key): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new RuntimeException('Invalid Gitea list: '.$key);
        }
        foreach ($value as $item) {
            if (!is_array($item)) {
                throw new RuntimeException('Invalid Gitea list entry: '.$key);
            }
        }

        return $value;
    }

    public function paginationKey(string $method): string
    {
        return match ($method) {
            'workflows' => 'workflows',
            'runs' => 'workflow_runs',
            'jobs' => 'jobs',
            default => throw new \InvalidArgumentException('Only workflows, runs and jobs are lists.'),
        };
    }

    public function isPaginated(string $method): bool
    {
        return $method !== 'workflows';
    }

    private static function runId(int $id): string
    {
        if ($id < 1) {
            throw new \InvalidArgumentException('Run ID must be positive.');
        }
        return (string) $id;
    }
}
