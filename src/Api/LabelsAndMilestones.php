<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiCreateLabelOption from PayloadTypes
 * @phpstan-import-type ApiCreateMilestoneOption from PayloadTypes
 * @phpstan-import-type ApiEditLabelOption from PayloadTypes
 * @phpstan-import-type ApiEditMilestoneOption from PayloadTypes
 * @phpstan-import-type ApiLabel from PayloadTypes
 * @phpstan-import-type ApiMilestone from PayloadTypes
 */
final class LabelsAndMilestones extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiLabel>
     */
    public function labels(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/labels', $parameters, true);
    }

    /**
     * @return ApiLabel
     */
    public function label(string $owner, string $repo, int $labelId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/labels/'.self::id($labelId));
    }

    /**
     * @param ApiCreateLabelOption $options
     * @return ApiLabel
     */
    public function createLabel(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/labels', [], $options);
    }

    /**
     * @param ApiEditLabelOption $options
     * @return ApiLabel
     */
    public function updateLabel(string $owner, string $repo, int $labelId, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/labels/'.self::id($labelId), [], $options);
    }

    public function deleteLabel(string $owner, string $repo, int $labelId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/labels/'.self::id($labelId));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiLabel>
     */
    public function organizationLabels(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/labels', $parameters, true);
    }

    /**
     * @return ApiLabel
     */
    public function organizationLabel(string $org, int $labelId): array
    {
        return $this->get('/orgs/'.self::segment($org).'/labels/'.self::id($labelId));
    }

    /**
     * @param ApiCreateLabelOption $options
     * @return ApiLabel
     */
    public function createOrganizationLabel(string $org, array $options): array
    {
        return $this->json('POST', '/orgs/'.self::segment($org).'/labels', [], $options);
    }

    /**
     * @param ApiEditLabelOption $options
     * @return ApiLabel
     */
    public function updateOrganizationLabel(string $org, int $labelId, array $options): array
    {
        return $this->json('PATCH', '/orgs/'.self::segment($org).'/labels/'.self::id($labelId), [], $options);
    }

    public function deleteOrganizationLabel(string $org, int $labelId): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/labels/'.self::id($labelId));
    }

    /**
     * @param array{state?: string|null, name?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiMilestone>
     */
    public function milestones(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/milestones', $parameters, true);
    }

    /**
     * @return ApiMilestone
     */
    public function milestone(string $owner, string $repo, int|string $milestoneId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/milestones/'.self::segment((string) $milestoneId));
    }

    /**
     * @param ApiCreateMilestoneOption $options
     * @return ApiMilestone
     */
    public function createMilestone(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/milestones', [], $options);
    }

    /**
     * @param ApiEditMilestoneOption $options
     * @return ApiMilestone
     */
    public function updateMilestone(string $owner, string $repo, int|string $milestoneId, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/milestones/'.self::segment((string) $milestoneId), [], $options);
    }

    public function deleteMilestone(string $owner, string $repo, int|string $milestoneId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/milestones/'.self::segment((string) $milestoneId));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'labels' => null,
            'organizationLabels' => null,
            'milestones' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
