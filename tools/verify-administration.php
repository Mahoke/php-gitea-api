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
$misc = $client->miscellaneous();
$settings = $client->settings();
verify(ltrim($misc->version()['version'], 'v') === '28.4.0', 'Unexpected Gitea version.');
verify($settings->api()['max_response_items'] > 0, 'API settings lookup failed.');
verify($settings->attachments() !== [] && $settings->repositories() !== [] && $settings->ui() !== [], 'Public settings lookup failed.');
verify(in_array('Ada', $misc->gitignoreTemplates(), true), 'Gitignore template list missed Ada.');
verify($misc->gitignoreTemplate('Ada')['source'] !== '', 'Gitignore template lookup failed.');
verify($misc->licenseTemplates() !== [] && str_contains($misc->licenseTemplate('MIT')['body'], 'Permission is hereby granted'), 'MIT template lookup failed.');
foreach ([
    $misc->markdown(['Text' => '**SDK fixture**', 'Mode' => 'markdown']),
    $misc->rawMarkdown('**SDK fixture**'),
    $misc->markup(['Text' => '**SDK fixture**', 'Mode' => 'file', 'FilePath' => 'README.md']),
] as $html) {
    verify(str_contains($html, '<strong>SDK fixture</strong>'), 'Markup did not render as HTML.');
}
echo "Version, public settings, template lookup and three HTML renderers passed.\n";

$admin = $client->admin();
$name = 'sdk-m8-'.bin2hex(random_bytes(6));
$created = $admin->createUser([
    'username' => $name,
    'email' => $name.'@example.invalid',
    'password' => bin2hex(random_bytes(24)),
    'must_change_password' => false,
    'send_notify' => false,
]);
try {
    verify($created['login'] === $name, 'Admin user creation failed.');
    verify(in_array($name, array_column($admin->users(['q' => $name]), 'login'), true), 'Admin user search missed the fixture.');
    $updated = $admin->updateUser($name, ['source_id' => 0, 'login_name' => $name, 'full_name' => 'SDK fixture']);
    verify($updated['full_name'] === 'SDK fixture', 'Admin user update failed.');
    $renamed = $name.'-renamed';
    $admin->renameUser($name, ['new_username' => $renamed]);
    $name = $renamed;
    verify($client->users()->show($name)['id'] === $created['id'], 'Renamed user lookup failed.');
    verify($admin->userBadges($name) === [], 'New user should have no badges.');
    verify($admin->cronTasks(['limit' => 1]) !== [], 'Cron task listing failed.');
} finally {
    $admin->deleteUser($name);
}
try {
    $client->users()->show($name);
    throw new RuntimeException('Deleted fixture user was still found.');
} catch (NotFoundException) {
    // Expected after deleting the fixture user.
}
echo "Admin user creation, filtering, updates, rename, badges, deletion and cron listing passed.\n";
