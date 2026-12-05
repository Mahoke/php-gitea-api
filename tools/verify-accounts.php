<?php

declare(strict_types=1);

use Gitea\Client;
use Gitea\Exception\NotFoundException;

require __DIR__.'/../vendor/autoload.php';

if ($argc !== 2) {
    throw new InvalidArgumentException('Pass the local integration state file.');
}

$config = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
if ($config['base_url'] !== 'http://localhost:33080/git') {
    throw new InvalidArgumentException('This smoke test writes only to the local Gitea fixture stack.');
}

function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$client = new Client();
$client->setUrl($config['base_url']);
$client->authenticate($config['token']);
$username = $config['username'];
verify($client->users()->current()['login'] === $username, 'Authenticated user lookup failed.');
verify($client->users()->show($username)['login'] === $username, 'Public user lookup failed.');
verify($client->userCredentials()->currentToken()['user']['login'] === $username, 'Token introspection failed.');

$basic = new Client();
$basic->setUrl($config['base_url']);
$basic->authenticateBasic($username, $config['password']);
$credentials = $basic->userCredentials();
$temporary = $credentials->createToken($username, [
    'name' => 'sdk-m5-'.bin2hex(random_bytes(6)), 'scopes' => ['read:user'],
]);
try {
    verify(in_array($temporary['id'], array_column($credentials->tokens($username), 'id'), true), 'Basic token list missed the new token.');
    $probe = new Client();
    $probe->setUrl($config['base_url']);
    $probe->authenticate($temporary['sha1']);
    verify($probe->users()->current()['login'] === $username, 'Created token could not authenticate.');
} finally {
    $credentials->deleteToken($username, $temporary['id']);
}
echo "Account lookup, token introspection, Basic token creation, listing and cleanup passed.\n";

$org = 'sdk-m5-'.bin2hex(random_bytes(6));
$organizations = $client->organizations();
$teams = $client->teams();
$relationships = $client->userRelationships();
$organizations->create(['username' => $org, 'visibility' => 'private']);
$repo = null;
try {
    $organizations->update($org, ['description' => 'Disposable M5 fixture']);
    verify($organizations->show($org)['description'] === 'Disposable M5 fixture', 'Organization update failed.');
    $organizations->checkMember($org, $username);
    $repo = $client->repositories()->createForOrganization($org, ['name' => 'fixture', 'private' => true, 'auto_init' => true]);
    $team = $teams->create($org, ['name' => 'sdk-team', 'permission' => 'read', 'includes_all_repositories' => false]);
    $teams->addMember($team['id'], $username);
    verify($teams->member($team['id'], $username)['login'] === $username, 'Team membership lookup failed.');
    $teams->addRepository($team['id'], $org, $repo['name']);
    verify($teams->repository($team['id'], $org, $repo['name'])['id'] === $repo['id'], 'Team repository lookup failed.');
    $teams->removeRepository($team['id'], $org, $repo['name']);
    $teams->delete($team['id']);

    $relationships->star($org, $repo['name']);
    $relationships->checkStar($org, $repo['name']);
    $relationships->unstar($org, $repo['name']);
    try {
        $relationships->checkStar($org, $repo['name']);
        throw new RuntimeException('An unstarred repository still reported as starred.');
    } catch (NotFoundException) {
        // Expected from the relationship check.
    }
    $relationships->watch($org, $repo['name']);
    verify($relationships->watchStatus($org, $repo['name'])['subscribed'], 'Repository watch failed.');
    $relationships->unwatch($org, $repo['name']);
    echo "Organization, team membership and repository access, stars and watches passed.\n";
} finally {
    if ($repo !== null) {
        $client->repositories()->delete($org, $repo['name']);
    }
    $organizations->delete($org);
}
