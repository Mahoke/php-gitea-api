<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiAddTimeOption from PayloadTypes
 * @phpstan-import-type ApiCreateIssueOption from PayloadTypes
 * @phpstan-import-type ApiEditDeadlineOption from PayloadTypes
 * @phpstan-import-type ApiEditIssueOption from PayloadTypes
 * @phpstan-import-type ApiEditReactionOption from PayloadTypes
 * @phpstan-import-type ApiIssue from PayloadTypes
 * @phpstan-import-type ApiIssueAssigneesOption from PayloadTypes
 * @phpstan-import-type ApiIssueConfig from PayloadTypes
 * @phpstan-import-type ApiIssueConfigValidation from PayloadTypes
 * @phpstan-import-type ApiIssueDeadline from PayloadTypes
 * @phpstan-import-type ApiIssueLabelsOption from PayloadTypes
 * @phpstan-import-type ApiIssueMeta from PayloadTypes
 * @phpstan-import-type ApiIssueTemplate from PayloadTypes
 * @phpstan-import-type ApiLabel from PayloadTypes
 * @phpstan-import-type ApiLockIssueOption from PayloadTypes
 * @phpstan-import-type ApiNewIssuePinsAllowed from PayloadTypes
 * @phpstan-import-type ApiReaction from PayloadTypes
 * @phpstan-import-type ApiTrackedTime from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 * @phpstan-import-type ApiWatchInfo from PayloadTypes
 */
final class Issues extends AbstractApi
{
    /**
     * @param array{
     *     state?: string|null,
     *     labels?: string|null,
     *     milestones?: string|null,
     *     q?: string|null,
     *     type?: string|null,
     *     since?: string|null,
     *     before?: string|null,
     *     assigned?: bool|null,
     *     created?: bool|null,
     *     mentioned?: bool|null,
     *     review_requested?: bool|null,
     *     reviewed?: bool|null,
     *     owner?: string|null,
     *     created_by?: string|null,
     *     team?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiIssue>
     */
    public function search(array $parameters = []): array
    {
        return $this->get('/repos/issues/search', $parameters, true);
    }

    /**
     * @param array{
     *     state?: string|null,
     *     labels?: string|null,
     *     q?: string|null,
     *     type?: string|null,
     *     milestones?: string|null,
     *     since?: string|null,
     *     before?: string|null,
     *     created_by?: string|null,
     *     assigned_by?: string|null,
     *     mentioned_by?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiIssue>
     */
    public function all(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues', $parameters, true);
    }

    /**
     * @return ApiIssue
     */
    public function show(string $owner, string $repo, int $number): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number));
    }

    /**
     * @return array<int, ApiIssue>
     */
    public function pinned(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/pinned');
    }

    /**
     * @return ApiNewIssuePinsAllowed
     */
    public function pinAllowance(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/new_pin_allowed');
    }

    /**
     * @return array<int, ApiUser>
     */
    public function availableAssignees(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/assignees');
    }

    public function checkAvailableAssignee(string $owner, string $repo, string $assignee): void
    {
        $this->sendJson('GET', self::repositoryPath($owner, $repo).'/assignees/'.self::segment($assignee));
    }

    /**
     * @return ApiIssueConfig
     */
    public function configuration(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issue_config');
    }

    /**
     * @return ApiIssueConfigValidation
     */
    public function validateConfiguration(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issue_config/validate');
    }

    /**
     * @return array<int, ApiIssueTemplate>
     */
    public function templates(string $owner, string $repo): array
    {
        // Gitea 28.4 returns JSON null when the repository has no issue templates.
        return $this->get(self::repositoryPath($owner, $repo).'/issue_templates', nullAsEmpty: true);
    }

    /**
     * @return array<int, ApiLabel>
     */
    public function labels(string $owner, string $repo, int $number): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/labels');
    }

    public function checkAssignee(string $owner, string $repo, int $number, string $assignee): void
    {
        $this->sendJson('GET', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assignees/'.self::segment($assignee));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiIssue>
     */
    public function blocks(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/blocks', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiIssue>
     */
    public function dependencies(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/dependencies', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiReaction>
     */
    public function reactions(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/reactions', $parameters, true, nullAsEmpty: true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiUser>
     */
    public function subscribers(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/subscriptions', $parameters, true);
    }

    /**
     * @return ApiWatchInfo
     */
    public function subscription(string $owner, string $repo, int $number): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/subscriptions/check');
    }

    /**
     * @param array{
     *     user?: string|null,
     *     since?: string|null,
     *     before?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiTrackedTime>
     */
    public function trackedTimes(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/times', $parameters, true);
    }

    /**
     * @param array{
     *     user?: string|null,
     *     since?: string|null,
     *     before?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiTrackedTime>
     */
    public function repositoryTrackedTimes(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/times', $parameters, true);
    }

    /**
     * @return array<int, ApiTrackedTime>
     */
    public function repositoryUserTrackedTimes(string $owner, string $repo, string $user): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/times/'.self::segment($user));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, since?: string|null, before?: string|null, ...} $parameters
     * @return array<int, ApiTrackedTime>
     */
    public function currentUserTrackedTimes(array $parameters = []): array
    {
        return $this->get('/user/times', $parameters, true);
    }

    /**
     * @param ApiCreateIssueOption $options
     * @return ApiIssue
     */
    public function create(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues', [], $options);
    }

    /**
     * @param ApiEditIssueOption $options
     * @return ApiIssue
     */
    public function update(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/issues/'.self::id($number), [], $options);
    }

    public function delete(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number));
    }

    /**
     * @param ApiIssueAssigneesOption $options
     * @return ApiIssue
     */
    public function addAssignees(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assignees', [], $options);
    }

    /**
     * @param ApiIssueAssigneesOption $options
     * @return ApiIssue
     */
    public function removeAssignees(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/assignees', [], $options);
    }

    /**
     * @param ApiIssueMeta $options
     * @return ApiIssue
     */
    public function addBlock(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/blocks', [], $options);
    }

    /**
     * @param ApiIssueMeta $options
     * @return ApiIssue
     */
    public function removeBlock(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/blocks', [], $options);
    }

    /**
     * @param ApiIssueMeta $options
     * @return ApiIssue
     */
    public function addDependency(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/dependencies', [], $options);
    }

    /**
     * @param ApiIssueMeta $options
     * @return ApiIssue
     */
    public function removeDependency(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/dependencies', [], $options);
    }

    /**
     * @param ApiEditDeadlineOption $options
     * @return ApiIssueDeadline
     */
    public function updateDeadline(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/deadline', [], $options);
    }

    /**
     * @param ApiIssueLabelsOption $options
     * @return array<int, ApiLabel>
     */
    public function replaceLabels(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('PUT', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/labels', [], $options);
    }

    /**
     * @param ApiIssueLabelsOption $options
     * @return array<int, ApiLabel>
     */
    public function addLabels(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/labels', [], $options);
    }

    public function clearLabels(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/labels');
    }

    public function removeLabel(string $owner, string $repo, int $number, int $labelId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/labels/'.self::id($labelId));
    }

    /**
     * @param ApiLockIssueOption $options
     */
    public function lock(string $owner, string $repo, int $number, array $options): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/lock', [], $options);
    }

    public function unlock(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/lock');
    }

    public function pin(string $owner, string $repo, int $number): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/pin');
    }

    public function unpin(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/pin');
    }

    public function movePin(string $owner, string $repo, int $number, int $position): void
    {
        $this->sendJson('PATCH', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/pin/'.(string) $position);
    }

    /**
     * @param ApiEditReactionOption $options
     * @return ApiReaction
     */
    public function addReaction(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/reactions', [], $options);
    }

    /**
     * @param ApiEditReactionOption $options
     */
    public function removeReaction(string $owner, string $repo, int $number, array $options): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/reactions', [], $options);
    }

    public function startStopwatch(string $owner, string $repo, int $number): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/stopwatch/start');
    }

    public function stopStopwatch(string $owner, string $repo, int $number): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/stopwatch/stop');
    }

    public function deleteStopwatch(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/stopwatch/delete');
    }

    public function subscribe(string $owner, string $repo, int $number, string $user): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/subscriptions/'.self::segment($user));
    }

    public function unsubscribe(string $owner, string $repo, int $number, string $user): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/subscriptions/'.self::segment($user));
    }

    /**
     * @param ApiAddTimeOption $options
     * @return ApiTrackedTime
     */
    public function addTime(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/times', [], $options);
    }

    public function resetTime(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/times');
    }

    public function deleteTime(string $owner, string $repo, int $number, int $timeId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/issues/'.self::id($number).'/times/'.self::id($timeId));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'search' => null,
            'all' => null,
            'blocks' => null,
            'dependencies' => null,
            'reactions' => null,
            'subscribers' => null,
            'trackedTimes' => null,
            'repositoryTrackedTimes' => null,
            'currentUserTrackedTimes' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
