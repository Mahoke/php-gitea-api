<?php

declare(strict_types=1);

namespace Gitea\HttpClient\Plugin;

use GuzzleHttp\Psr7\UriResolver;
use Http\Client\Common\Exception\CircularRedirectionException;
use Http\Client\Common\Plugin;
use Http\Client\Exception\HttpException;
use Http\Promise\Promise;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Http\Message\UriInterface;

/** @internal */
final class ReadRedirect implements Plugin
{
    private const MAX_REDIRECTS = 10;

    public function __construct(
        private readonly UriFactoryInterface $uriFactory,
        private readonly StreamFactoryInterface $streamFactory,
    ) {
    }

    public function handleRequest(RequestInterface $request, callable $next, callable $first): Promise
    {
        if (!in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            // Write bodies can contain private files or credentials. Send them only once.
            return $next($request);
        }

        return $this->follow($request, $next, [(string) $request->getUri() => true]);
    }

    /** @param array<string,true> $visited */
    private function follow(RequestInterface $request, callable $next, array $visited): Promise
    {
        return $next($request)->then(function (ResponseInterface $response) use ($request, $next, $visited): ResponseInterface {
            if (!in_array($response->getStatusCode(), [300, 301, 302, 303, 307, 308], true)) {
                return $response;
            }

            $locations = $response->getHeader('Location');
            if (count($locations) !== 1 || trim($locations[0]) === '') {
                throw new HttpException('The redirect needs one Location header.', $request, $response);
            }
            if (count($visited) > self::MAX_REDIRECTS) {
                throw new HttpException('Too many Gitea redirects.', $request, $response);
            }

            $uri = $request->getUri();
            try {
                $target = UriResolver::resolve($uri, $this->uriFactory->createUri(trim($locations[0])))->withFragment('');
            } catch (\InvalidArgumentException $exception) {
                throw new HttpException('Invalid Gitea redirect location.', $request, $response, $exception);
            }
            if (!in_array(strtolower($target->getScheme()), ['http', 'https'], true)
                || $target->getHost() === '' || $target->getUserInfo() !== '') {
                throw new HttpException('Redirect location must be an HTTP(S) URL without user info.', $request, $response);
            }
            if (isset($visited[(string) $target])) {
                throw new CircularRedirectionException('Circular redirection detected', $request, $response);
            }
            $visited[(string) $target] = true;
            $redirect = $request->withUri($target);
            if (self::origin($uri) !== self::origin($target)) {
                $redirect = $redirect->withoutHeader('Authorization')->withoutHeader('Cookie')->withoutHeader('X-Gitea-OTP')
                    ->withoutHeader('Proxy-Authorization')->withoutHeader('Content-Type')->withoutHeader('Content-Length')
                    ->withBody($this->streamFactory->createStream());
            }

            return $this->follow($redirect, $next, $visited)->wait();
        });
    }

    /** @return array{string,string,int|null} */
    private static function origin(UriInterface $uri): array
    {
        $scheme = strtolower($uri->getScheme());

        return [$scheme, strtolower($uri->getHost()), $uri->getPort() ?? match ($scheme) {
            'https' => 443,
            'http' => 80,
            default => null,
        }];
    }
}
