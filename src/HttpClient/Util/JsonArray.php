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

namespace Gitea\HttpClient\Util;

use Gitea\Exception\RuntimeException;

/**
 * @internal
 */
final class JsonArray
{
    /**
     * Decode a JSON string into a PHP array.
     *
     * @return array<array-key, mixed>
     * @throws RuntimeException
     */
    public static function decode(string $json, bool $nullAsEmpty = false): array
    {
        $data = \json_decode($json, true);

        if (\JSON_ERROR_NONE !== \json_last_error()) {
            throw new RuntimeException(\sprintf('json_decode error: %s', \json_last_error_msg()));
        }

        if ($data === null && $nullAsEmpty) {
            return [];
        }

        if (!\is_array($data)) {
            throw new RuntimeException(\sprintf('json_decode error: Expected JSON of type array, %s given.', \get_debug_type($data)));
        }

        return $data;
    }

    /**
     * Encode a PHP array into a JSON string.
     *
     * @param array<array-key, mixed> $value
     * @throws RuntimeException
     */
    public static function encode(array $value): string
    {
        $json = \json_encode($value);

        if ($json === false || \JSON_ERROR_NONE !== \json_last_error()) {
            throw new RuntimeException(\sprintf('json_encode error: %s', \json_last_error_msg()));
        }

        return $json;
    }
}
