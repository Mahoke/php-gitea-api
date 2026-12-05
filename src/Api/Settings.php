<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiGeneralAPISettings from PayloadTypes
 * @phpstan-import-type ApiGeneralAttachmentSettings from PayloadTypes
 * @phpstan-import-type ApiGeneralRepoSettings from PayloadTypes
 * @phpstan-import-type ApiGeneralUISettings from PayloadTypes
 */
final class Settings extends AbstractApi
{
    /**
     * @return ApiGeneralAPISettings
     */
    public function api(): array
    {
        return $this->get('/settings/api');
    }

    /**
     * @return ApiGeneralAttachmentSettings
     */
    public function attachments(): array
    {
        return $this->get('/settings/attachment');
    }

    /**
     * @return ApiGeneralRepoSettings
     */
    public function repositories(): array
    {
        return $this->get('/settings/repository');
    }

    /**
     * @return ApiGeneralUISettings
     */
    public function ui(): array
    {
        return $this->get('/settings/ui');
    }

    public function paginationKey(string $method): ?string
    {
        throw new \InvalidArgumentException('This resource has no paginated lists.');
    }
}
