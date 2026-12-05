<?php

declare(strict_types=1);

namespace Gitea\Api;

/**
 * @phpstan-import-type ApiAccessToken from PayloadTypes
 * @phpstan-import-type ApiCreateAccessTokenOption from PayloadTypes
 * @phpstan-import-type ApiCreateGPGKeyOption from PayloadTypes
 * @phpstan-import-type ApiCreateHookOption from PayloadTypes
 * @phpstan-import-type ApiCreateKeyOption from PayloadTypes
 * @phpstan-import-type ApiCreateOAuth2ApplicationOptions from PayloadTypes
 * @phpstan-import-type ApiCurrentAccessToken from PayloadTypes
 * @phpstan-import-type ApiEditHookOption from PayloadTypes
 * @phpstan-import-type ApiGPGKey from PayloadTypes
 * @phpstan-import-type ApiHook from PayloadTypes
 * @phpstan-import-type ApiOAuth2Application from PayloadTypes
 * @phpstan-import-type ApiPublicKey from PayloadTypes
 */
final class UserCredentials extends AbstractApi
{
    /**
     * @return ApiCurrentAccessToken
     */
    public function currentToken(): array
    {
        return $this->get('/token');
    }

    public function revokeCurrentToken(): void
    {
        $this->sendJson('DELETE', '/token');
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiAccessToken>
     */
    public function tokens(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/tokens', $parameters, true);
    }

    /**
     * @param ApiCreateAccessTokenOption $options
     * @return ApiAccessToken
     */
    public function createToken(string $username, array $options): array
    {
        return $this->json('POST', '/users/'.self::segment($username).'/tokens', [], $options);
    }

    public function deleteToken(string $username, int|string $tokenIdOrName): void
    {
        $this->sendJson('DELETE', '/users/'.self::segment($username).'/tokens/'.self::segment((string) $tokenIdOrName));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiOAuth2Application>
     */
    public function oauthApplications(array $parameters = []): array
    {
        return $this->get('/user/applications/oauth2', $parameters, true);
    }

    /**
     * @return ApiOAuth2Application
     */
    public function oauthApplication(int $id): array
    {
        return $this->get('/user/applications/oauth2/'.self::id($id));
    }

    /**
     * @param ApiCreateOAuth2ApplicationOptions $options
     * @return ApiOAuth2Application
     */
    public function createOAuthApplication(array $options): array
    {
        return $this->json('POST', '/user/applications/oauth2', [], $options);
    }

    /**
     * @param ApiCreateOAuth2ApplicationOptions $options
     * @return ApiOAuth2Application
     */
    public function updateOAuthApplication(int $id, array $options): array
    {
        return $this->json('PATCH', '/user/applications/oauth2/'.self::id($id), [], $options);
    }

    public function deleteOAuthApplication(int $id): void
    {
        $this->sendJson('DELETE', '/user/applications/oauth2/'.self::id($id));
    }

    /**
     * @param array{fingerprint?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiPublicKey>
     */
    public function sshKeys(array $parameters = []): array
    {
        return $this->get('/user/keys', $parameters, true);
    }

    /**
     * @param array{fingerprint?: string|null, page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiPublicKey>
     */
    public function sshKeysForUser(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/keys', $parameters, true);
    }

    /**
     * @return ApiPublicKey
     */
    public function sshKey(int $id): array
    {
        return $this->get('/user/keys/'.self::id($id));
    }

    /**
     * @param ApiCreateKeyOption $options
     * @return ApiPublicKey
     */
    public function addSshKey(array $options): array
    {
        return $this->json('POST', '/user/keys', [], $options);
    }

    public function deleteSshKey(int $id): void
    {
        $this->sendJson('DELETE', '/user/keys/'.self::id($id));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiGPGKey>
     */
    public function gpgKeys(array $parameters = []): array
    {
        return $this->get('/user/gpg_keys', $parameters, true);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiGPGKey>
     */
    public function gpgKeysForUser(string $username, array $parameters = []): array
    {
        return $this->get('/users/'.self::segment($username).'/gpg_keys', $parameters, true);
    }

    /**
     * @return ApiGPGKey
     */
    public function gpgKey(int $id): array
    {
        return $this->get('/user/gpg_keys/'.self::id($id));
    }

    /**
     * @param ApiCreateGPGKeyOption $options
     * @return ApiGPGKey
     */
    public function addGpgKey(array $options): array
    {
        return $this->json('POST', '/user/gpg_keys', [], $options);
    }

    public function deleteGpgKey(int $id): void
    {
        $this->sendJson('DELETE', '/user/gpg_keys/'.self::id($id));
    }

    public function gpgVerificationToken(): string
    {
        return (string) $this->download('/user/gpg_key_token', [], 'text/plain');
    }

    /**
     * @param array{key_id: string, armored_signature: string, ...} $options
     * @return ApiGPGKey
     */
    public function verifyGpgKey(array $options): array
    {
        return $this->json('POST', '/user/gpg_key_verify', [], $options);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiHook>
     */
    public function hooks(array $parameters = []): array
    {
        return $this->get('/user/hooks', $parameters, true);
    }

    /**
     * @return ApiHook
     */
    public function hook(int $id): array
    {
        return $this->get('/user/hooks/'.self::id($id));
    }

    /**
     * @param ApiCreateHookOption $options
     * @return ApiHook
     */
    public function createHook(#[\SensitiveParameter] array $options): array
    {
        return $this->json('POST', '/user/hooks', [], $options);
    }

    /**
     * @param ApiEditHookOption $options
     * @return ApiHook
     */
    public function updateHook(int $id, #[\SensitiveParameter] array $options): array
    {
        return $this->json('PATCH', '/user/hooks/'.self::id($id), [], $options);
    }

    public function deleteHook(int $id): void
    {
        $this->sendJson('DELETE', '/user/hooks/'.self::id($id));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'tokens' => null,
            'oauthApplications' => null,
            'sshKeys' => null,
            'sshKeysForUser' => null,
            'gpgKeys' => null,
            'gpgKeysForUser' => null,
            'hooks' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
