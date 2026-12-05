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

namespace Gitea;

use Gitea\Api\AbstractApi;
use Gitea\Exception\RuntimeException;
use Gitea\HttpClient\Message\ResponseMediator;

/**
 * Iterate envelope items without conflating an empty list with an API error.
 *
 * @author Ramon de la Fuente <ramon@future500.nl>
 * @author Mitchel Verschoof <mitchel@future500.nl>
 * @author Graham Campbell <hello@gjcampbell.co.uk>
 */
final class ResultPager
{
    public function __construct(private readonly Client $client, private readonly int $perPage = 50)
    {
        if ($perPage < 1) {
            throw new \InvalidArgumentException('Page size must be positive.');
        }
    }

    /**
     * @param array<array-key, mixed> $parameters Positional or named arguments for the selected resource method.
     * @return list<mixed>
     */
    public function fetchAll(AbstractApi $api, string $method, array $parameters = []): array
    {
        return iterator_to_array($this->fetchAllLazy($api, $method, $parameters), false);
    }

    /**
     * Starts at page one; explicit page options belong on a direct resource call.
     *
     * @param array<array-key, mixed> $parameters Positional or named arguments for the selected resource method.
     * @return \Generator<int, mixed, void, void>
     */
    public function fetchAllLazy(AbstractApi $api, string $method, array $parameters = []): \Generator
    {
        $key = $api->paginationKey($method);
        $page = 1;
        $seen = 0;
        do {
            $envelope = $api->withPagination($page, $this->perPage)->$method(...$parameters);
            $items = $key === null ? $envelope : ($envelope[$key] ?? null);
            if (!is_array($items) || !array_is_list($items)) {
                throw new RuntimeException('Invalid Gitea list: '.($key ?? 'top-level response'));
            }
            // Snapshot headers before yielding: callers may issue other requests while iterating.
            $response = $this->client->getLastResponse();
            $links = $response === null ? [] : ResponseMediator::getPagination($response);
            $totalCount = $envelope['total_count'] ?? $response?->getHeaderLine('X-Total-Count');
            $seen += count($items);
            $nextPage = null;
            if ($api->isPaginated($method) && $items !== []) {
                if (isset($links['next'])) {
                    parse_str((string) parse_url($links['next'], PHP_URL_QUERY), $query);
                    $nextPage = filter_var($query['page'] ?? null, FILTER_VALIDATE_INT);
                    if ($nextPage === false || $nextPage <= $page) {
                        throw new RuntimeException('Invalid next-page link.');
                    }
                } elseif (($envelope['truncated'] ?? false) === true
                    || ($links === [] && is_numeric($totalCount) && $seen < (int) $totalCount)) {
                    $nextPage = $page + 1;
                }
            }
            foreach ($items as $item) {
                yield $item;
            }
            $page = $nextPage;
        } while ($page !== null);
    }
}
