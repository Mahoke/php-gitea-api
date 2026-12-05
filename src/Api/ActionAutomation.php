<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;
use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiActionArtifact from PayloadTypes
 * @phpstan-import-type ApiActionArtifactsResponse from PayloadTypes
 * @phpstan-import-type ApiActionTaskResponse from PayloadTypes
 * @phpstan-import-type ApiCreateActionWorkflowDispatch from PayloadTypes
 * @phpstan-import-type ApiRunDetails from PayloadTypes
 * @phpstan-import-type Workflow from Actions
 * @phpstan-import-type WorkflowJob from Actions
 * @phpstan-import-type WorkflowJobsPage from Actions
 * @phpstan-import-type WorkflowRun from Actions
 * @phpstan-import-type WorkflowRunsPage from Actions
 */
final class ActionAutomation extends AbstractApi
{
    /**
     * @return Workflow
     */
    public function workflow(string $owner, string $repo, string $workflowId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/workflows/'.self::segment($workflowId));
    }

    public function enableWorkflow(string $owner, string $repo, string $workflowId): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/actions/workflows/'.self::segment($workflowId).'/enable');
    }

    public function disableWorkflow(string $owner, string $repo, string $workflowId): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/actions/workflows/'.self::segment($workflowId).'/disable');
    }

    /**
     * @param ApiCreateActionWorkflowDispatch $options
     * @param array{return_run_details?: bool|null, scoped_workflow_source_repo_id?: int|null, ...} $parameters
     * @return ApiRunDetails|null
     */
    public function dispatchWorkflow(
        string $owner,
        string $repo,
        string $workflowId,
        array $options,
        array $parameters = [],
    ): ?array {
        $response = $this->sendJson('POST', self::repositoryPath($owner, $repo).'/actions/workflows/'.self::segment($workflowId).'/dispatches', $parameters, $options);
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    /**
     * @param array{
     *     event?: string|null,
     *     branch?: string|null,
     *     status?: string|null,
     *     actor?: string|null,
     *     head_sha?: string|null,
     *     exclude_pull_requests?: bool|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return WorkflowRunsPage
     */
    public function repositoryRuns(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runs', $parameters, true);
    }

    /**
     * @param array{
     *     event?: string|null,
     *     branch?: string|null,
     *     status?: string|null,
     *     actor?: string|null,
     *     head_sha?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return WorkflowRunsPage
     */
    public function organizationRuns(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/runs', $parameters, true);
    }

    /**
     * @param array{
     *     event?: string|null,
     *     branch?: string|null,
     *     status?: string|null,
     *     actor?: string|null,
     *     head_sha?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return WorkflowRunsPage
     */
    public function userRuns(array $parameters = []): array
    {
        return $this->get('/user/actions/runs', $parameters, true);
    }

    /**
     * @param array{
     *     event?: string|null,
     *     branch?: string|null,
     *     status?: string|null,
     *     actor?: string|null,
     *     head_sha?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return WorkflowRunsPage
     */
    public function adminRuns(array $parameters = []): array
    {
        return $this->get('/admin/actions/runs', $parameters, true);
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
     * @return WorkflowJobsPage
     */
    public function repositoryJobs(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/jobs', $parameters, true);
    }

    /**
     * @param array{status?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return WorkflowJobsPage
     */
    public function organizationJobs(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/jobs', $parameters, true);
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
     * @return WorkflowJobsPage
     */
    public function userJobs(array $parameters = []): array
    {
        return $this->get('/user/actions/jobs', $parameters, true);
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
     * @return WorkflowJobsPage
     */
    public function adminJobs(array $parameters = []): array
    {
        return $this->get('/admin/actions/jobs', $parameters, true);
    }

    /**
     * @return WorkflowJob
     */
    public function job(string $owner, string $repo, int|string $jobId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/jobs/'.self::segment((string) $jobId));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return ApiActionTaskResponse
     */
    public function tasks(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/tasks', $parameters, true);
    }

    /**
     * @return WorkflowRun
     */
    public function attempt(string $owner, string $repo, int $runId, int $attempt): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/attempts/'.self::id($attempt));
    }

    /**
     * @param array{status?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return WorkflowJobsPage
     */
    public function attemptJobs(string $owner, string $repo, int $runId, int $attempt, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/attempts/'.self::id($attempt).'/jobs', $parameters, true);
    }

    public function deleteRun(string $owner, string $repo, int $runId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId));
    }

    /**
     * @return WorkflowRun
     */
    public function approveRun(string $owner, string $repo, int $runId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/approve');
    }

    /**
     * @return WorkflowRun
     */
    public function cancelRun(string $owner, string $repo, int $runId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/cancel');
    }

    /**
     * @return WorkflowRun
     */
    public function forceCancelRun(string $owner, string $repo, int $runId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/force-cancel');
    }

    /**
     * @return WorkflowRun
     */
    public function rerun(string $owner, string $repo, int $runId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/rerun');
    }

    public function rerunFailedJobs(string $owner, string $repo, int $runId): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/rerun-failed-jobs');
    }

    /**
     * @return WorkflowJob
     */
    public function rerunJob(string $owner, string $repo, int $runId, int|string $jobId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/jobs/'.self::segment((string) $jobId).'/rerun');
    }

    /**
     * @param array{name?: string|null, ...} $parameters
     * @return ApiActionArtifactsResponse
     */
    public function artifacts(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/artifacts', $parameters);
    }

    /**
     * @param array{name?: string|null, ...} $parameters
     * @return ApiActionArtifactsResponse
     */
    public function runArtifacts(string $owner, string $repo, int $runId, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/artifacts', $parameters);
    }

    /**
     * @return ApiActionArtifact
     */
    public function artifact(string $owner, string $repo, int|string $artifactId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/artifacts/'.self::segment((string) $artifactId));
    }

    public function downloadArtifact(string $owner, string $repo, int|string $artifactId): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/actions/artifacts/'.self::segment((string) $artifactId).'/zip');
    }

    public function deleteArtifact(string $owner, string $repo, int|string $artifactId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/actions/artifacts/'.self::segment((string) $artifactId));
    }

    public function jobLogs(string $owner, string $repo, int|string $jobId): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/actions/jobs/'.self::segment((string) $jobId).'/logs');
    }

    public function runLogs(string $owner, string $repo, int $runId): StreamInterface
    {
        return $this->download(self::repositoryPath($owner, $repo).'/actions/runs/'.self::id($runId).'/logs');
    }

    public function paginationKey(string $method): string
    {
        return match ($method) {
            'repositoryRuns' => 'workflow_runs',
            'organizationRuns' => 'workflow_runs',
            'userRuns' => 'workflow_runs',
            'adminRuns' => 'workflow_runs',
            'repositoryJobs' => 'jobs',
            'organizationJobs' => 'jobs',
            'userJobs' => 'jobs',
            'adminJobs' => 'jobs',
            'tasks' => 'workflow_runs',
            'attemptJobs' => 'jobs',
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
