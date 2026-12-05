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

namespace Gitea\HttpClient\Plugin;

use Gitea\Client;
use Gitea\Exception\RuntimeException;
use Http\Client\Common\Plugin;
use Http\Promise\Promise;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\UriInterface;

/**
 * Add authentication to the request.
 *
 * @author Tobias Nyholm <tobias.nyholm@gmail.com>
 * @author Fabien Bourigault <bourigaultfabien@gmail.com>
 *
 * @internal
 */
final class Authentication implements Plugin
{
    private const BASIC = 'http_basic';

    /**
     * @var array<string,string>
     */
    private readonly array $headers;

    private UriInterface $url;

    public function __construct(
        string $method,
        #[\SensitiveParameter] string $token,
        UriInterface $url,
        #[\SensitiveParameter] ?string $otp = null,
    ) {
        $headers = self::buildHeaders($method, $token);
        $this->headers = $method === self::BASIC && $otp !== null ? $headers + ['X-Gitea-OTP' => $otp] : $headers;
        $this->url = $url;
    }

    public static function basic(
        string $username,
        #[\SensitiveParameter] string $password,
        #[\SensitiveParameter] ?string $otp,
        UriInterface $url,
    ): self {
        return new self(self::BASIC, base64_encode($username.':'.$password), $url, $otp);
    }

    public function withUrl(UriInterface $url): self
    {
        $plugin = clone $this;
        $plugin->url = $url;

        return $plugin;
    }

    /**
     * Handle the request and return the response coming from the next callable.
     *
     * @return Promise
     */
    public function handleRequest(RequestInterface $request, callable $next, callable $first): Promise
    {
        $sameOrigin = self::isSameOrigin($request->getUri(), $this->url);
        $credential = (string) \array_key_first($this->headers);
        $carried = $request->getHeaderLine($credential) === $this->headers[$credential];

        foreach ($this->headers as $header => $value) {
            if ($sameOrigin) {
                $request = $request->withHeader($header, $value);
            } elseif ($carried && $request->getHeaderLine($header) === $value) {
                // a redirected request already carries it
                $request = $request->withoutHeader($header);
            }
        }

        return $next($request);
    }

    private static function isSameOrigin(UriInterface $a, UriInterface $b): bool
    {
        return 0 === \strcasecmp($a->getScheme(), $b->getScheme())
            && 0 === \strcasecmp($a->getHost(), $b->getHost())
            && self::getPort($a) === self::getPort($b);
    }

    private static function getPort(UriInterface $uri): ?int
    {
        return $uri->getPort() ?? ['http' => 80, 'https' => 443][\strtolower($uri->getScheme())] ?? null;
    }

    /**
     * Build the headers to be attached to the request.
     *
     * @throws RuntimeException
     *
     * @return array<string,string>
     */
    /** @return array<string, string> */
    private static function buildHeaders(string $method, #[\SensitiveParameter] string $token): array
    {
        if ($method === self::BASIC) {
            return ['Authorization' => 'Basic '.$token];
        }
        if ($method !== Client::AUTH_HTTP_TOKEN) {
            throw new RuntimeException(sprintf('Authentication method "%s" not implemented.', $method));
        }
        return ['Authorization' => 'token '.$token];
    }
}
