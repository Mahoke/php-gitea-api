<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiPackage from PayloadTypes
 * @phpstan-import-type ApiPackageFile from PayloadTypes
 */
final class Packages extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, type?: string|null, q?: string|null, ...} $parameters
     * @return array<int, ApiPackage>
     */
    public function all(string $owner, array $parameters = []): array
    {
        return $this->get('/packages/'.self::segment($owner), $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiPackage>
     */
    public function versions(string $owner, string $type, string $name, array $parameters = []): array
    {
        return $this->get('/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name), $parameters, true);
    }

    /**
     * @return ApiPackage
     */
    public function latest(string $owner, string $type, string $name): array
    {
        return $this->get('/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/-/latest');
    }

    /**
     * @return ApiPackage
     */
    public function show(string $owner, string $type, string $name, string $version): array
    {
        return $this->get('/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/'.self::segment($version));
    }

    /**
     * @return array<int, ApiPackageFile>
     */
    public function files(string $owner, string $type, string $name, string $version): array
    {
        return $this->get('/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/'.self::segment($version).'/files');
    }

    public function delete(string $owner, string $type, string $name): void
    {
        $this->sendJson('DELETE', '/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name));
    }

    public function deleteVersion(string $owner, string $type, string $name, string $version): void
    {
        $this->sendJson('DELETE', '/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/'.self::segment($version));
    }

    public function link(string $owner, string $type, string $name, string $repoName): void
    {
        $this->sendJson('POST', '/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/-/link/'.self::segment($repoName));
    }

    public function unlink(string $owner, string $type, string $name): void
    {
        $this->sendJson('POST', '/packages/'.self::segment($owner).'/'.self::segment($type).'/'.self::segment($name).'/-/unlink');
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, type?: string|null, q?: string|null, ...} $parameters
     * @return array<int, ApiPackage>
     */
    public function adminPackages(array $parameters = []): array
    {
        return $this->get('/admin/packages', $parameters, true);
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'all' => null,
            'versions' => null,
            'adminPackages' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
