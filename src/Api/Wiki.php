<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiCreateWikiPageOptions from PayloadTypes
 * @phpstan-import-type ApiWikiCommitList from PayloadTypes
 * @phpstan-import-type ApiWikiPage from PayloadTypes
 * @phpstan-import-type ApiWikiPageMetaData from PayloadTypes
 */
final class Wiki extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiWikiPageMetaData>
     */
    public function pages(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/wiki/pages', $parameters, true);
    }

    /**
     * @return ApiWikiPage
     */
    public function show(string $owner, string $repo, string $pageName): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/wiki/page/'.self::segment($pageName));
    }

    /**
     * @param array{page?: positive-int|null, ...} $parameters
     * @return ApiWikiCommitList
     */
    public function revisions(string $owner, string $repo, string $pageName, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/wiki/revisions/'.self::segment($pageName), $this->pageParameters($parameters, null));
    }

    /**
     * Supply the wiki page body as base64 in content_base64.
     *
     * @param ApiCreateWikiPageOptions $options
     * @return ApiWikiPage
     */
    public function create(string $owner, string $repo, array $options): array
    {
        return $this->json('POST', self::repositoryPath($owner, $repo).'/wiki/new', [], $options);
    }

    /**
     * Supply the wiki page body as base64 in content_base64.
     *
     * @param ApiCreateWikiPageOptions $options
     * @return ApiWikiPage
     */
    public function update(string $owner, string $repo, string $pageName, array $options): array
    {
        return $this->json('PATCH', self::repositoryPath($owner, $repo).'/wiki/page/'.self::segment($pageName), [], $options);
    }

    public function delete(string $owner, string $repo, string $pageName): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/wiki/page/'.self::segment($pageName));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'pages' => null,
            'revisions' => 'commits',
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
