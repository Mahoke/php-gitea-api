<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

// Config is untracked. No credentials or response payloads are printed.
$config = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$client = new Gitea\Client();
$client->setUrl($config['base_url']);
$client->authenticate($config['token']);
$owner = $config['owner'];
$repo = $config['repo'];
$check = static function (bool $valid, string $message): void {
    if (!$valid) {
        throw new RuntimeException($message);
    }
};
$check($client->repositories()->show($owner, $repo)['name'] === $repo, 'Repository lookup failed.');
$directory = $client->repositories()->contents($owner, $repo, '.gitea/workflows', 'release/production');
$check(array_is_list($directory) && count($directory) === 3, 'Directory shape mismatch.');
$file = $client->repositories()->contents($owner, $repo, '.gitea/workflows/.deploy-production.yml', 'release/production');
$check($file['encoding'] === 'base64' && str_contains(base64_decode($file['content'], true), 'needs: test'), 'Definition mismatch.');
$check(count($client->actions()->workflows($owner, $repo)['workflows']) === 3, 'Workflow discovery failed.');
$check($client->actions()->runs($owner, $repo, 'manual.yml')['workflow_runs'] === [], 'Manual workflow should have no runs.');
$pager = new Gitea\ResultPager($client, 1);
foreach (['.deploy-production.yml', '.deploy-two.yml'] as $workflow) {
    $runs = $pager->fetchAll($client->actions(), 'runs', [$owner, $repo, $workflow, ['branch' => 'release/production']]);
    $check(count($runs) >= 2, 'Expected multiple runs for pagination.');
    $pageTwo = $client->actions()->runs($owner, $repo, $workflow, ['branch' => 'release/production', 'page' => 2, 'limit' => 1]);
    $check(count($pageTwo['workflow_runs']) === 1, 'Second page failed.');
    $run = $client->actions()->run($owner, $repo, $runs[0]['id']);
    $check($run['status'] === 'completed' && $run['conclusion'] === 'failure', 'Fixture runs have not finished failing yet.');
    $jobs = $pager->fetchAll($client->actions(), 'jobs', [$owner, $repo, $run['id']]);
    $conclusions = array_column($jobs, 'conclusion', 'name');
    if ($workflow === '.deploy-production.yml') {
        $check(in_array('skipped', $conclusions, true) && in_array('failure', $conclusions, true), 'Expected failed build and skipped deployment.');
    } else {
        $check(in_array('success', $conclusions, true) && in_array('failure', $conclusions, true), 'Expected independent deployment outcomes.');
    }
}
echo "Live Gitea verification passed: all six read operations, subpath/ref encoding, page two, no runs, skipped deployment and divergent deployment outcomes.\n";
