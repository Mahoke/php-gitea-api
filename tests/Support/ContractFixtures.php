<?php

declare(strict_types=1);

namespace Gitea\Tests\Support;

final class ContractFixtures
{
    private static ?array $fixtures = null;

    public static function get(string $kind, string $operation): ?array
    {
        $fixtures = self::$fixtures ??= json_decode(
            file_get_contents(__DIR__.'/../Fixtures/populated-contracts.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        $fixture = $fixtures[$kind][$operation] ?? null;

        return $fixture === null ? null : self::expand($fixture, $fixtures['models']);
    }

    private static function expand(mixed $value, array $models, array $ancestors = []): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_keys($value) === ['fixture_model']) {
            $name = $value['fixture_model'];
            $model = $models[$name];
            if (isset($ancestors[$name])) {
                return array_filter($model, is_scalar(...));
            }

            return self::expand($model, $models, $ancestors + [$name => true]);
        }

        return array_map(static fn (mixed $item): mixed => self::expand($item, $models, $ancestors), $value);
    }
}
