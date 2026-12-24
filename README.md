# Gitea PHP API Client

A PHP client for the Gitea REST API. Work with repositories, issues, pull requests,
Actions, organizations, packages, and more through a consistent API.

The client returns Gitea's response data as PHP arrays, supports pagination, and
works with any PSR-18 HTTP client. It has no framework dependency. For Laravel
applications, see [Gitea for Laravel](https://github.com/Mahoke/gitea-bridge).

## Requirements

- PHP 8.3 or later.
- A PSR-18 HTTP client and PSR-17 factories, such as Guzzle.
- Access to a Gitea instance. Available endpoints depend on its version, enabled
  features, and your account's permissions.

## Installation

Install the client with Composer. Include Guzzle if your application does not
already provide a PSR-18 HTTP client and PSR-17 factories:

```sh
composer require mahoke/php-gitea-api guzzlehttp/guzzle
```

The package requires `guzzlehttp/psr7` for HTTP messages and factories, but leaves
the HTTP transport to your application. `guzzlehttp/guzzle` supplies that
transport. If you already have a compatible client installed, you can require
just `mahoke/php-gitea-api`.

## Quick start

```php
require 'vendor/autoload.php';

use Gitea\Client;

$client = new Client();
$client->setUrl('https://gitea.example.com');
$client->authenticate(getenv('GITEA_TOKEN') ?: throw new RuntimeException('Set GITEA_TOKEN.'));

$repository = $client->repositories()->show('acme', 'website');
$issues = $client->issues()->all('acme', 'website', ['state' => 'open']);
```

Use the installation URL, including any subpath, without `/api/v1`. For example,
`https://example.com/git` is valid. Omit `authenticate()` for public endpoints that
allow anonymous access. Endpoints that require Basic authentication can use
`authenticateBasic($username, $password, $otp)`; the OTP argument is optional.

Pass owner names, repository names, refs, and paths without URL encoding. The
client encodes them for the request.

## Usage

### Create an issue

```php
$issue = $client->issues()->create('acme', 'website', [
    'title' => 'Update the installation guide',
    'body' => 'Include an example for self-hosted instances.',
]);
```

Options use Gitea's JSON field names; query parameters use Gitea's query names.
JSON responses retain the server's fields and list envelopes. Downloads such as
archives and raw files return PSR-7 streams, while operations with no response
body return `void`. See the resource reference below for individual methods.

### Read repository files

```php
$file = $client->repositories()->contents('acme', 'website', 'README.md', 'main');
$content = base64_decode($file['content'] ?? '', true);
```

A file read returns metadata and base64 content. A directory read returns a list
of entries. The client does not parse file contents.

### Workflow investigation

```php
$workflows = $client->actions()->workflows('acme', 'website');
$runs = $client->actions()->runs('acme', 'website', 'deploy.yml', [
    'branch' => 'main',
    'limit' => 20,
]);

foreach ($runs['workflow_runs'] as $run) {
    $jobs = $client->actions()->jobs('acme', 'website', $run['id']);

    foreach ($jobs['jobs'] as $job) {
        printf("%s: %s\n", $job['name'], $job['conclusion'] ?? $job['status']);
    }
}
```

Workflow-specific run listing requires Gitea 1.27 or newer. Run and job responses
preserve their own status and conclusion, including skipped jobs.

### Pagination

Pass `page` and `limit` to a resource method to request a single page. To iterate
over all pages, use `ResultPager`:

```php
use Gitea\ResultPager;

$pager = new ResultPager($client, 50);

foreach ($pager->fetchAllLazy($client->issues(), 'all', [
    'acme', 'website', ['state' => 'open'],
]) as $issue) {
    echo $issue['title'], PHP_EOL;
}
```

`fetchAllLazy()` fetches pages as you iterate. `fetchAll()` returns all items in
one array. Both flatten list envelopes, start at page 1, and use the pager's page
size in place of explicit pagination parameters.

### Error handling

Failed API requests throw exceptions in the `Gitea\Exception` namespace:

| HTTP status | Exception |
| --- | --- |
| 400, 422 | `ValidationFailedException` |
| 401 | `UnauthorizedException` |
| 403 | `ForbiddenException` |
| 404 | `NotFoundException` |
| 429 | `ApiLimitExceededException` |
| Other HTTP errors | `RuntimeException` |

These exceptions implement `Gitea\Exception\ExceptionInterface` and expose the
HTTP status through `getCode()`. A successful empty list stays an empty list; a missing
resource or unsupported endpoint raises an error. PSR-18 network exceptions
propagate from the HTTP client.

### Use an existing HTTP client

```php
$client = Client::createWithHttpClient(new \GuzzleHttp\Client([
    'connect_timeout' => 10,
    'timeout' => 30,
]));
$client->setUrl('https://gitea.example.com');
```

For explicit PSR-17 factories or HTTP plugins, pass a
`Gitea\HttpClient\Builder` to the `Client` constructor.

## API coverage

The client covers the 537 REST operations in the Gitea 28.4.0 specification.
Browse the method and route references by resource:

- [Repositories, files, Git, releases, and repository access](docs/REPOSITORY-GIT.md)
- [Issues, pull requests, comments, labels, milestones, projects, and wikis](docs/COLLABORATION.md)
- [Users, organizations, teams, and credentials](docs/ACCOUNTS.md)
- [Actions, runners, secrets, and variables](docs/AUTOMATION.md)
- [Packages and notifications](docs/PACKAGES-NOTIFICATIONS.md)
- [Administration, settings, and utilities](docs/ADMINISTRATION.md)

Endpoint availability varies on older servers. Live verification targets Gitea
28.4.0; registry protocols and runner RPC are outside this REST client.

## Contributing

Bug reports and pull requests are welcome. Read the
[contributing guide](.github/CONTRIBUTING.md) and
[security policy](.github/SECURITY.md) before submitting a report.

```sh
composer install
composer validate --strict
composer check
```

CI runs PHPUnit 12.5 on PHP 8.3 and PHPUnit 13 on PHP 8.4–8.6, each with
Guzzle 7 and 8. Tests use a mock HTTP transport, so no Gitea instance or token
is needed.

Use PHP 8.3–8.5 for the full `composer check` and `composer fix` because
PHP CS Fixer currently supports syntax through PHP 8.5. On PHP 8.6, run
`composer test` and `composer analyse` separately. See [CHANGELOG.md](CHANGELOG.md)
for release history.

## Credits and license

This client is adapted from [GitLabPHP/Client](https://github.com/GitLabPHP/Client)
(`m4tthumphrey/php-gitlab-api`), originally created by Matt Humphrey and maintained
by Graham Campbell and the upstream contributors. It builds on upstream version
12.1.1 and preserves the upstream copyright notices.

Endpoint descriptions, route references, and synthetic fixtures are based on the
[Gitea API specification](https://github.com/go-gitea/gitea/blob/v28.4.0/templates/swagger/v1-swagger.generated.json).
The Gitea authors' [MIT notices](licenses/GITEA-MIT.txt) accompany that material.

Released under the [MIT license](LICENSE).
