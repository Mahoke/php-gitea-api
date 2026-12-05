<?php

declare(strict_types=1);

namespace Gitea\Api;

use Gitea\HttpClient\Util\JsonArray;

/**
 * @phpstan-import-type ApiActionVariable from PayloadTypes
 * @phpstan-import-type ApiCreateOrUpdateSecretOption from PayloadTypes
 * @phpstan-import-type ApiCreateVariableOption from PayloadTypes
 * @phpstan-import-type ApiSecret from PayloadTypes
 * @phpstan-import-type ApiUpdateVariableOption from PayloadTypes
 */
final class ActionConfiguration extends AbstractApi
{
    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiSecret>
     */
    public function repositorySecrets(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/secrets', $parameters, true);
    }

    /**
     * @param ApiCreateOrUpdateSecretOption $options
     */
    public function putRepositorySecret(
        string $owner,
        string $repo,
        string $secretName,
        #[\SensitiveParameter] array $options,
    ): void {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/actions/secrets/'.self::segment($secretName), [], $options);
    }

    public function deleteRepositorySecret(string $owner, string $repo, string $secretName): void
    {
        $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/actions/secrets/'.self::segment($secretName));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiSecret>
     */
    public function organizationSecrets(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/secrets', $parameters, true);
    }

    /**
     * @param ApiCreateOrUpdateSecretOption $options
     */
    public function putOrganizationSecret(string $org, string $secretName, #[\SensitiveParameter] array $options): void
    {
        $this->sendJson('PUT', '/orgs/'.self::segment($org).'/actions/secrets/'.self::segment($secretName), [], $options);
    }

    public function deleteOrganizationSecret(string $org, string $secretName): void
    {
        $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/actions/secrets/'.self::segment($secretName));
    }

    /**
     * @param ApiCreateOrUpdateSecretOption $options
     */
    public function putUserSecret(string $secretName, #[\SensitiveParameter] array $options): void
    {
        $this->sendJson('PUT', '/user/actions/secrets/'.self::segment($secretName), [], $options);
    }

    public function deleteUserSecret(string $secretName): void
    {
        $this->sendJson('DELETE', '/user/actions/secrets/'.self::segment($secretName));
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActionVariable>
     */
    public function repositoryVariables(string $owner, string $repo, array $parameters = []): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/variables', $parameters, true);
    }

    /**
     * @return ApiActionVariable
     */
    public function repositoryVariable(string $owner, string $repo, string $variableName): array
    {
        return $this->get(self::repositoryPath($owner, $repo).'/actions/variables/'.self::segment($variableName));
    }

    /**
     * @param ApiCreateVariableOption $options
     */
    public function createRepositoryVariable(string $owner, string $repo, string $variableName, array $options): void
    {
        $this->sendJson('POST', self::repositoryPath($owner, $repo).'/actions/variables/'.self::segment($variableName), [], $options);
    }

    /**
     * @param ApiUpdateVariableOption $options
     */
    public function updateRepositoryVariable(string $owner, string $repo, string $variableName, array $options): void
    {
        $this->sendJson('PUT', self::repositoryPath($owner, $repo).'/actions/variables/'.self::segment($variableName), [], $options);
    }

    /**
     * @return ApiActionVariable|null
     */
    public function deleteRepositoryVariable(string $owner, string $repo, string $variableName): ?array
    {
        $response = $this->sendJson('DELETE', self::repositoryPath($owner, $repo).'/actions/variables/'.self::segment($variableName));
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActionVariable>
     */
    public function organizationVariables(string $org, array $parameters = []): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/variables', $parameters, true);
    }

    /**
     * @return ApiActionVariable
     */
    public function organizationVariable(string $org, string $variableName): array
    {
        return $this->get('/orgs/'.self::segment($org).'/actions/variables/'.self::segment($variableName));
    }

    /**
     * @param ApiCreateVariableOption $options
     */
    public function createOrganizationVariable(string $org, string $variableName, array $options): void
    {
        $this->sendJson('POST', '/orgs/'.self::segment($org).'/actions/variables/'.self::segment($variableName), [], $options);
    }

    /**
     * @param ApiUpdateVariableOption $options
     */
    public function updateOrganizationVariable(string $org, string $variableName, array $options): void
    {
        $this->sendJson('PUT', '/orgs/'.self::segment($org).'/actions/variables/'.self::segment($variableName), [], $options);
    }

    /**
     * @return ApiActionVariable|null
     */
    public function deleteOrganizationVariable(string $org, string $variableName): ?array
    {
        $response = $this->sendJson('DELETE', '/orgs/'.self::segment($org).'/actions/variables/'.self::segment($variableName));
        $body = (string) $response->getBody();
        return $body === '' ? null : JsonArray::decode($body);
    }

    /**
     * @param array{page?: positive-int|null, limit?: positive-int|null, ...} $parameters
     * @return array<int, ApiActionVariable>
     */
    public function userVariables(array $parameters = []): array
    {
        return $this->get('/user/actions/variables', $parameters, true);
    }

    /**
     * @return ApiActionVariable
     */
    public function userVariable(string $variableName): array
    {
        return $this->get('/user/actions/variables/'.self::segment($variableName));
    }

    /**
     * @param ApiCreateVariableOption $options
     */
    public function createUserVariable(string $variableName, array $options): void
    {
        $this->sendJson('POST', '/user/actions/variables/'.self::segment($variableName), [], $options);
    }

    /**
     * @param ApiUpdateVariableOption $options
     */
    public function updateUserVariable(string $variableName, array $options): void
    {
        $this->sendJson('PUT', '/user/actions/variables/'.self::segment($variableName), [], $options);
    }

    public function deleteUserVariable(string $variableName): void
    {
        $this->sendJson('DELETE', '/user/actions/variables/'.self::segment($variableName));
    }

    public function paginationKey(string $method): ?string
    {
        return match ($method) {
            'repositorySecrets' => null,
            'organizationSecrets' => null,
            'repositoryVariables' => null,
            'organizationVariables' => null,
            'userVariables' => null,
            default => throw new \InvalidArgumentException('This method is not a paginated list.'),
        };
    }
}
