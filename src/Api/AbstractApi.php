<?php

declare(strict_types=1);

/*
 * This file is part of the Gitea API library.
 *
 * (c) Matt Humphrey <matth@windsor-telecom.co.uk>
 * (c) Graham Campbell <hello@gjcampbell.co.uk>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Gitea\Api;

use Gitea\Client;
use Gitea\Exception\RuntimeException;
use Gitea\HttpClient\Util\JsonArray;
use Http\Message\MultipartStream\MultipartStreamBuilder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * @author Joseph Bielawski <stloyd@gmail.com>
 * @author Matt Humphrey <matt@m4tt.co>
 * @author Radu Topala <radu.topala@trisoft.ro>
 */
abstract class AbstractApi
{
    private ?int $page = null;
    private ?int $limit = null;

    public function __construct(protected readonly Client $client)
    {
    }

    public function withPagination(int $page, int $limit): static
    {
        if ($page < 1 || $limit < 1) {
            throw new \InvalidArgumentException('Page and limit must be positive.');
        }
        $clone = clone $this;
        $clone->page = $page;
        $clone->limit = $limit;
        return $clone;
    }

    /** Return the list's envelope key, or null for a top-level list. */
    abstract public function paginationKey(string $method): ?string;

    public function isPaginated(string $method): bool
    {
        return true;
    }

    /**
     * @param array<array-key, mixed> $parameters
     * @return array<array-key, mixed>
     */
    protected function get(string $path, array $parameters = [], bool $paginated = false, bool $nullAsEmpty = false): array
    {
        if ($paginated) {
            $parameters = $this->pageParameters($parameters);
        }

        return $this->json('GET', $path, $parameters, nullAsEmpty: $nullAsEmpty);
    }

    /**
     * @param array<array-key, mixed> $parameters
     * @return array<array-key, mixed>
     */
    protected function pageParameters(array $parameters, ?string $sizeKey = 'limit'): array
    {
        if ($this->page !== null) {
            $parameters['page'] = $this->page;
            if ($sizeKey !== null) {
                $parameters[$sizeKey] = $this->limit;
            }
        }

        return $parameters;
    }

    /**
     * @param array<array-key, mixed> $query
     * @param array<array-key, mixed>|null $payload
     * @return array<array-key, mixed>
     */
    protected function json(string $method, string $path, array $query = [], #[\SensitiveParameter] ?array $payload = null, bool $nullAsEmpty = false): array
    {
        $response = $this->sendJson($method, $path, $query, $payload);

        return JsonArray::decode((string) $response->getBody(), nullAsEmpty: $nullAsEmpty);
    }

    /**
     * @param array<array-key, mixed> $query
     * @param array<array-key, mixed>|null $payload
     */
    protected function sendJson(string $method, string $path, array $query = [], #[\SensitiveParameter] ?array $payload = null): ResponseInterface
    {
        if ($payload === null) {
            return $this->send($method, $path, $query);
        }

        // Gitea option bodies are JSON objects, including when defaults are used.
        return $this->send(
            $method,
            $path,
            $query,
            ['Content-Type' => 'application/json'],
            $payload === [] ? '{}' : JsonArray::encode($payload)
        );
    }

    /** @param array<array-key, mixed> $query */
    protected function download(string $path, array $query = [], string $accept = 'application/octet-stream'): StreamInterface
    {
        return $this->send('GET', $path, $query, ['Accept' => $accept])->getBody();
    }

    /** @return array<string, mixed> */
    protected function uploadAttachment(string $path, string $name, StreamInterface $attachment): array
    {
        if ($name === '' || in_array($name, ['.', '..'], true) || preg_match('~[\x00-\x1f\x7f"/\\\\]~', $name)) {
            throw new \InvalidArgumentException('The attachment name must be a plain filename.');
        }

        $builder = new MultipartStreamBuilder($this->client->getStreamFactory());
        $builder->addResource('attachment', $attachment, ['filename' => $name]);
        $response = $this->send(
            'POST',
            $path,
            ['name' => $name],
            ['Content-Type' => 'multipart/form-data; boundary='.$builder->getBoundary()],
            $builder->build(),
        );

        return JsonArray::decode((string) $response->getBody());
    }

    /**
     * @param array<array-key, mixed> $query
     * @param array<string, string|list<string>> $headers
     */
    protected function send(
        string $method,
        string $path,
        array $query = [],
        array $headers = [],
        #[\SensitiveParameter] string|StreamInterface|null $body = null,
    ): ResponseInterface {
        foreach (['page', 'limit', 'per_page'] as $name) {
            if (isset($query[$name]) && (!is_int($query[$name]) || $query[$name] < 1)) {
                throw new \InvalidArgumentException($name.' must be a positive integer.');
            }
        }
        $pairs = [];
        foreach ($query as $name => $values) {
            foreach (is_array($values) ? $values : [$values] as $value) {
                if ($value === null) {
                    continue;
                }
                if (!is_scalar($value)) {
                    throw new \InvalidArgumentException('Query values must be scalars or lists of scalars.');
                }
                $encoded = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
                $pairs[] = rawurlencode((string) $name).'='.rawurlencode($encoded);
            }
        }
        $url = $this->client->getApiUrl().$path.($pairs === [] ? '' : '?'.implode('&', $pairs));
        $response = $this->client->getHttpClient()->send($method, $url, $headers, $body);
        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException('Unexpected Gitea HTTP status '.$status.'.', $status);
        }

        return $response;
    }

    protected static function repositoryPath(string $owner, string $repo): string
    {
        return '/repos/'.self::segment($owner).'/'.self::segment($repo);
    }

    protected static function segment(string $value): string
    {
        if ($value === '' || $value === '.' || $value === '..') {
            throw new \InvalidArgumentException('Path segments cannot be empty, dot or dot-dot.');
        }
        return rawurlencode($value);
    }

    protected static function path(string $value): string
    {
        return implode('/', array_map(self::segment(...), explode('/', $value)));
    }

    protected static function id(int $id): string
    {
        if ($id < 1) {
            throw new \InvalidArgumentException('IDs must be positive.');
        }

        return (string) $id;
    }
}
