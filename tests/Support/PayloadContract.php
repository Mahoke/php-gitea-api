<?php

declare(strict_types=1);

namespace Gitea\Tests\Support;

use LogicException;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocNode;
use PHPStan\PhpDocParser\Ast\Type\ArrayShapeNode;
use PHPStan\PhpDocParser\Ast\Type\GenericTypeNode;
use PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode;
use PHPStan\PhpDocParser\Ast\Type\IntersectionTypeNode;
use PHPStan\PhpDocParser\Ast\Type\NullableTypeNode;
use PHPStan\PhpDocParser\Ast\Type\TypeNode;
use PHPStan\PhpDocParser\Ast\Type\UnionTypeNode;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\ConstExprParser;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\PhpDocParser\Parser\TokenIterator;
use PHPStan\PhpDocParser\Parser\TypeParser;
use PHPStan\PhpDocParser\ParserConfig;
use ReflectionClass;
use ReflectionMethod;

/** Checks PHPDoc against the data actually returned by the mock HTTP client. */
final class PayloadContract
{
    private readonly Lexer $lexer;
    private readonly PhpDocParser $parser;
    private array $docs = [];
    private bool $documented = false;

    public function __construct()
    {
        $config = new ParserConfig([]);
        $this->lexer = new Lexer($config);
        $constants = new ConstExprParser($config);
        $this->parser = new PhpDocParser($config, new TypeParser($config, $constants), $constants);
    }

    public function response(object $api, string $method, array $response, bool $documented = false): ?string
    {
        $this->documented = $documented;
        $reflection = new ReflectionMethod($api, $method);
        $type = $this->doc($reflection)->getReturnTagValues()[0]->type
            ?? throw new LogicException($reflection->getDeclaringClass()->getName().'::'.$method.' needs a response type.');

        return $this->mismatch($response, $type, $reflection->getDeclaringClass(), 'response');
    }

    public function arguments(object $api, string $method, array $arguments, bool $documented = false): ?string
    {
        $this->documented = false;
        $reflection = new ReflectionMethod($api, $method);
        $types = [];
        foreach ($this->doc($reflection)->getParamTagValues() as $tag) {
            $types[ltrim($tag->parameterName, '$')] = $tag->type;
        }
        foreach ($reflection->getParameters() as $index => $parameter) {
            if (!is_array($arguments[$index] ?? null)) {
                continue;
            }
            $name = $parameter->getName();
            $this->documented = $documented && $name === 'options';
            $type = $types[$name] ?? throw new LogicException($method.' needs a type for $'.$name.'.');
            $error = $this->mismatch($arguments[$index], $type, $reflection->getDeclaringClass(), 'argument '.$name);
            if ($error !== null) {
                return $error;
            }
        }

        return null;
    }

    private function doc(ReflectionClass|ReflectionMethod $reflection): PhpDocNode
    {
        $doc = $reflection->getDocComment() ?: '/** */';

        return $this->docs[$doc] ??= $this->parser->parse(new TokenIterator($this->lexer->tokenize($doc)));
    }

    private function mismatch(mixed $value, TypeNode $type, ReflectionClass $context, string $path): ?string
    {
        if ($type instanceof UnionTypeNode) {
            $failures = [];
            foreach ($type->types as $candidate) {
                $failure = $this->mismatch($value, $candidate, $context, $path);
                if ($failure === null) {
                    return null;
                }
                $failures[] = $failure;
            }

            return implode(' or ', $failures);
        }
        if ($type instanceof NullableTypeNode) {
            return $value === null ? null : $this->mismatch($value, $type->type, $context, $path);
        }
        if ($type instanceof IntersectionTypeNode) {
            $fields = [];
            foreach ($type->types as $part) {
                if ($part instanceof IdentifierTypeNode) {
                    $part = $this->localAlias($context, $part->name);
                }
                if (!$part instanceof ArrayShapeNode || $part->sealed || $part->unsealedType === null) {
                    throw new LogicException('Expected an intersection of open response shapes.');
                }
                array_push($fields, ...$part->items);
            }

            return $this->mismatch($value, ArrayShapeNode::createUnsealed($fields, $part->unsealedType), $context, $path);
        }
        if ($type instanceof ArrayShapeNode) {
            return is_array($value)
                ? $this->checkShape($value, $type, $context, $path)
                : $this->wrongType($path, 'object', $value);
        }
        if ($type instanceof GenericTypeNode) {
            if (!is_array($value)) {
                return $this->wrongType($path, 'array', $value);
            }
            $types = $type->genericTypes;
            if ($type->type->name === 'list') {
                if (!array_is_list($value)) {
                    return $this->wrongType($path, 'list', $value);
                }
            } elseif ($type->type->name !== 'array') {
                throw new LogicException('Unsupported PHPDoc generic '.$type->type.'.');
            }
            foreach ($value as $key => $item) {
                $child = $path.'['.$key.']';
                if (count($types) === 2 && ($error = $this->mismatch($key, $types[0], $context, $child.' key')) !== null) {
                    return $error;
                }
                if (($error = $this->mismatch($item, $types[array_key_last($types)], $context, $child)) !== null) {
                    return $error;
                }
            }

            return null;
        }
        if (!$type instanceof IdentifierTypeNode) {
            throw new LogicException('Unsupported PHPDoc type '.$type.'.');
        }

        $valid = match ($type->name) {
            'mixed' => true,
            'array-key' => is_int($value) || is_string($value),
            'bool' => is_bool($value),
            'int' => is_int($value),
            'positive-int' => is_int($value) && $value > 0,
            'float' => is_float($value),
            'string' => is_string($value),
            'non-empty-string' => is_string($value) && $value !== '',
            'scalar' => is_scalar($value),
            'null' => $value === null,
            'StreamInterface' => $value instanceof \Psr\Http\Message\StreamInterface,
            default => null,
        };
        if ($valid !== null) {
            return $valid ? null : $this->wrongType($path, $type->name, $value);
        }
        foreach ($this->doc($context)->getTypeAliasImportTagValues() as $import) {
            if (($import->importedAs ?? $import->importedAlias) === $type->name) {
                $owner = new ReflectionClass($context->getNamespaceName().'\\'.$import->importedFrom);

                return $this->mismatch($value, new IdentifierTypeNode($import->importedAlias), $owner, $path);
            }
        }
        return $this->mismatch($value, $this->localAlias($context, $type->name), $context, $path);
    }

    private function localAlias(ReflectionClass $context, string $name): TypeNode
    {
        foreach ($this->doc($context)->getTypeAliasTagValues() as $alias) {
            if ($alias->alias === $name) {
                return $alias->type;
            }
        }

        throw new LogicException('Unknown response type '.$name.' in '.$context->getName().'.');
    }

    private function checkShape(array $value, ArrayShapeNode $type, ReflectionClass $context, string $path): ?string
    {
        $extra = $value;
        foreach ($type->items as $item) {
            $key = $item->keyName->value ?? $item->keyName->name;
            $child = $path.'.'.$key;
            if (!array_key_exists($key, $value)) {
                if (!$item->optional) {
                    return $child.' is required';
                }
                continue;
            }
            unset($extra[$key]);
            if (($error = $this->mismatch($value[$key], $item->valueType, $context, $child)) !== null) {
                return $error;
            }
        }
        if ($extra !== [] && ($type->sealed || $this->documented)) {
            return $path.' has an undocumented key '.array_key_first($extra);
        }
        if ($type->unsealedType !== null) {
            foreach ($extra as $key => $item) {
                $child = $path.'.'.$key;
                if ($type->unsealedType->keyType !== null
                    && ($error = $this->mismatch($key, $type->unsealedType->keyType, $context, $child.' key')) !== null) {
                    return $error;
                }
                if (($error = $this->mismatch($item, $type->unsealedType->valueType, $context, $child)) !== null) {
                    return $error;
                }
            }
        }

        return null;
    }

    private function wrongType(string $path, string $expected, mixed $value): string
    {
        return $path.' expects '.$expected.', got '.get_debug_type($value);
    }
}
