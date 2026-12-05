<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;
use Psr\Http\Message\StreamInterface;

/**
 * @phpstan-import-type ApiGitignoreTemplateInfo from PayloadTypes
 * @phpstan-import-type ApiLabelTemplate from PayloadTypes
 * @phpstan-import-type ApiLicenseTemplateInfo from PayloadTypes
 * @phpstan-import-type ApiLicensesTemplateListEntry from PayloadTypes
 * @phpstan-import-type ApiMarkdownOption from PayloadTypes
 * @phpstan-import-type ApiMarkupOption from PayloadTypes
 * @phpstan-import-type ApiServerVersion from PayloadTypes
 */
final class Miscellaneous extends AbstractApi
{
    /**
     * @return ApiServerVersion
     */
    public function version(): array
    {
        return $this->get('/version');
    }

    /**
     * @return array<int, string>
     */
    public function gitignoreTemplates(): array
    {
        return $this->get('/gitignore/templates');
    }

    /**
     * @return ApiGitignoreTemplateInfo
     */
    public function gitignoreTemplate(string $name): array
    {
        return $this->get('/gitignore/templates/'.self::segment($name));
    }

    /**
     * @return array<int, string>
     */
    public function labelTemplates(): array
    {
        return $this->get('/label/templates');
    }

    /**
     * @return array<int, ApiLabelTemplate>
     */
    public function labelTemplate(string $name): array
    {
        return $this->get('/label/templates/'.self::segment($name));
    }

    /**
     * @return array<int, ApiLicensesTemplateListEntry>
     */
    public function licenseTemplates(): array
    {
        return $this->get('/licenses');
    }

    /**
     * @return ApiLicenseTemplateInfo
     */
    public function licenseTemplate(string $name): array
    {
        return $this->get('/licenses/'.self::segment($name));
    }

    /**
     * @param ApiMarkdownOption $options
     */
    public function markdown(array $options): string
    {
        return (string) $this->send(
            'POST',
            '/markdown',
            [],
            ['Content-Type' => 'application/json', 'Accept' => 'text/html'],
            $options === [] ? '{}' : JsonArray::encode($options)
        )->getBody();
    }

    public function rawMarkdown(string $markdown): string
    {
        return (string) $this->send('POST', '/markdown/raw', [], ['Content-Type' => 'text/plain', 'Accept' => 'text/html'], $markdown)->getBody();
    }

    /**
     * @param ApiMarkupOption $options
     */
    public function markup(array $options): string
    {
        return (string) $this->send(
            'POST',
            '/markup',
            [],
            ['Content-Type' => 'application/json', 'Accept' => 'text/html'],
            $options === [] ? '{}' : JsonArray::encode($options)
        )->getBody();
    }

    public function signingGpgKey(): StreamInterface
    {
        return $this->download('/signing-key.gpg', [], 'text/plain');
    }

    public function signingSshKey(): StreamInterface
    {
        return $this->download('/signing-key.pub', [], 'text/plain');
    }

    public function paginationKey(string $method): ?string
    {
        throw new \InvalidArgumentException('This resource has no paginated lists.');
    }
}
