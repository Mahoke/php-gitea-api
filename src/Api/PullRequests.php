<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\Exception\NotFoundException;
use Gitea\Exception\RuntimeException;
use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiChangedFile from PayloadTypes
 * @phpstan-import-type ApiCommit from PayloadTypes
 * @phpstan-import-type ApiCreatePullRequestOption from PayloadTypes
 * @phpstan-import-type ApiCreatePullReviewCommentReplyOptions from PayloadTypes
 * @phpstan-import-type ApiCreatePullReviewOptions from PayloadTypes
 * @phpstan-import-type ApiDismissPullReviewOptions from PayloadTypes
 * @phpstan-import-type ApiEditPullRequestOption from PayloadTypes
 * @phpstan-import-type ApiMergePullRequestOption from PayloadTypes
 * @phpstan-import-type ApiPullRequest from PayloadTypes
 * @phpstan-import-type ApiPullReview from PayloadTypes
 * @phpstan-import-type ApiPullReviewComment from PayloadTypes
 * @phpstan-import-type ApiPullReviewRequestOptions from PayloadTypes
 * @phpstan-import-type ApiSubmitPullReviewOptions from PayloadTypes
 * @phpstan-import-type ApiUser from PayloadTypes
 */
final class PullRequests extends AbstractApi
{
    /**
     * @param array{
     *     base_branch?: string|null,
     *     state?: string|null,
     *     sort?: string|null,
     *     milestone?: int|null,
     *     labels?: array<array-key, int|null>|null,
     *     poster?: string|null,
     *     page?: positive-int|null,
     *     limit?: positive-int|null,
     *     ...,
     * } $parameters
     * @return array<int, ApiPullRequest>
     */
    public function all(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls', $parameters, true);
    }

    /**
     * @return ApiPullRequest
     */
    public function show(string $owner, string $repo, int $number): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number));
    }

    /**
     * @return ApiPullRequest
     */
    public function forCommit(string $owner, string $repo, string $sha): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/commits/'.self::segment($sha).'/pull');
    }

    /**
     * @return ApiPullRequest
     */
    public function byBaseAndHead(string $owner, string $repo, string $base, string $head): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::segment($base).'/'.self::path($head));
    }

    /**
     * @return array<int, ApiPullRequest>
     */
    public function pinned(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/pinned');
    }

    /**
     * @return array<int, ApiUser>
     */
    public function availableReviewers(string $owner, string $repo): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/reviewers');
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, verification?: bool|null, files?: bool|null, ...} $parameters
     * @return array<int, ApiCommit>
     */
    public function commits(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/commits', $parameters, true);
    }

    /**
     * @param array{'skip-to'?: string|null, whitespace?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiChangedFile>
     */
    public function files(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/files', $parameters, true);
    }

    /**
     * Download a diff or patch as a stream.
     *
     * @param array{binary?: bool|null, ...} $parameters
     */
    public function diff(
        string $owner,
        string $repo,
        int $number,
        string $format,
        array $parameters = [],
    ): StreamInterface {
        if (!in_array($format, ['diff', 'patch'], true)) {
            throw new \InvalidArgumentException('Use diff or patch.');
        }

        return $this->download(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'.'.self::segment($format), $parameters, 'text/plain');
    }

    /** Distinguish a missing pull request from an existing, unmerged one. */
    public function isMerged(string $owner, string $repo, int $number): bool
    {
        try {
            $this->send('GET', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/merge');
        } catch (NotFoundException) {
            // The merge endpoint returns 404 for both unmerged and missing pull requests.
            $merged = $this->show($owner, $repo, $number)['merged'] ?? null;
            if (!is_bool($merged)) {
                throw new RuntimeException('Gitea pull request response does not report merge status.');
            }

            return $merged;
        }

        return true;
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiPullReview>
     */
    public function reviews(string $owner, string $repo, int $number, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews', $parameters, true);
    }

    /**
     * @return ApiPullReview
     */
    public function review(string $owner, string $repo, int $number, int $reviewId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId));
    }

    /**
     * @return array<int, ApiPullReviewComment>
     */
    public function reviewComments(string $owner, string $repo, int $number, int $reviewId): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId).'/comments');
    }

    /**
     * @param ApiCreatePullRequestOption $options
     * @return ApiPullRequest
     */
    public function create(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls', [], $options);
    }

    /**
     * @param ApiEditPullRequestOption $options
     * @return ApiPullRequest
     */
    public function update(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number), [], $options);
    }

    /**
     * @param array{style?: string|null, ...} $parameters
     */
    public function updateBranch(string $owner, string $repo, int $number, array $parameters = []): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/update', $parameters);
    }

    /**
     * @param ApiMergePullRequestOption $options
     */
    public function merge(string $owner, string $repo, int $number, array $options): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/merge', [], $options);
    }

    public function cancelScheduledMerge(string $owner, string $repo, int $number): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/merge');
    }

    /**
     * @param ApiPullReviewRequestOptions $options
     * @return array<int, ApiPullReview>
     */
    public function requestReviewers(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/requested_reviewers', [], $options);
    }

    /**
     * @param ApiPullReviewRequestOptions $options
     */
    public function removeRequestedReviewers(string $owner, string $repo, int $number, array $options): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/requested_reviewers', [], $options);
    }

    /**
     * @param ApiCreatePullReviewOptions $options
     * @return ApiPullReview
     */
    public function createReview(string $owner, string $repo, int $number, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews', [], $options);
    }

    /**
     * @param ApiSubmitPullReviewOptions $options
     * @return ApiPullReview
     */
    public function submitReview(string $owner, string $repo, int $number, int $reviewId, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId), [], $options);
    }

    public function deleteReview(string $owner, string $repo, int $number, int $reviewId): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId));
    }

    /**
     * @param ApiDismissPullReviewOptions $options
     * @return ApiPullReview
     */
    public function dismissReview(string $owner, string $repo, int $number, int $reviewId, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId).'/dismissals', [], $options);
    }

    /**
     * @return ApiPullReview
     */
    public function restoreReview(string $owner, string $repo, int $number, int $reviewId): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/reviews/'.self::id($reviewId).'/undismissals');
    }

    /**
     * @param ApiCreatePullReviewCommentReplyOptions $options
     * @return ApiPullReviewComment
     */
    public function replyToReviewComment(
        string $owner,
        string $repo,
        int $number,
        int $commentId,
        array $options,
    ): array {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/pulls/'.self::id($number).'/comments/'.self::id($commentId).'/replies', [], $options);
    }

    public function resolveReviewComment(string $owner, string $repo, int $commentId): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/pulls/comments/'.self::id($commentId).'/resolve');
    }

    public function unresolveReviewComment(string $owner, string $repo, int $commentId): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/pulls/comments/'.self::id($commentId).'/unresolve');
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            'commits' => null,
            'files' => null,
            'reviews' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
