<?php

declare(strict_types=1);

use Gitea\Client;
use Gitea\Exception\NotFoundException;
use Gitea\ResultPager;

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
$owner = $config['username'];
$name = 'sdk-m7-'.bin2hex(random_bytes(6));
$version = '1.2.3';
$file = 'fixture.bin';
$content = "Package fixture\x00\xFF";
$packages = $client->packages();
$notifications = $client->notifications();
$registryUrl = $config['base_url'].'/api/packages/'.rawurlencode($owner).'/generic/'.$name.'/'.$version.'/'.$file;
$client->repositories()->create(['name' => $name, 'private' => true, 'auto_init' => true]);
try {
    $upload = $client->getHttpClient()->put($registryUrl, ['Content-Type' => 'application/octet-stream'], $content);
    verify($upload->getStatusCode() === 201, 'Generic registry fixture upload failed.');
    verify($packages->show($owner, 'generic', $name, $version)['version'] === $version, 'Package lookup failed.');
    verify($packages->latest($owner, 'generic', $name)['version'] === $version, 'Latest package lookup failed.');
    $pager = new ResultPager($client, 1);
    verify(array_column($pager->fetchAll($packages, 'versions', [$owner, 'generic', $name]), 'version') === [$version], 'Package version pagination failed.');
    verify(array_column($packages->files($owner, 'generic', $name, $version), 'name') === [$file], 'Package file metadata lookup failed.');
    verify((string) $client->getHttpClient()->get($registryUrl)->getBody() === $content, 'Generic registry fixture download failed.');
    $packages->link($owner, 'generic', $name, $name);
    verify($packages->show($owner, 'generic', $name, $version)['repository']['name'] === $name, 'Package link failed.');
    $packages->unlink($owner, 'generic', $name);
    verify(empty($packages->show($owner, 'generic', $name, $version)['repository']), 'Package unlink failed.');
    $packages->deleteVersion($owner, 'generic', $name, $version);
    try {
        $packages->show($owner, 'generic', $name, $version);
        throw new RuntimeException('Deleted package version was still found.');
    } catch (NotFoundException) {
        // Expected after deleting the version.
    }
    echo "Package lookup, version pagination, file metadata, linking and deletion passed.\n";

    verify(is_array($notifications->unreadCount()), 'Unread notification lookup failed.');
    verify($notifications->forRepository($owner, $name) === [], 'Disposable repository should have an empty inbox.');
    $notifications->markForRepository($owner, $name, ['all' => true]);
    echo "Unread notifications, an empty repository inbox and repository-scoped marking passed.\n";
} finally {
    try {
        $packages->delete($owner, 'generic', $name);
    } catch (NotFoundException) {
        // The last version deletion may already have removed the package.
    } finally {
        $client->repositories()->delete($owner, $name);
    }
}
