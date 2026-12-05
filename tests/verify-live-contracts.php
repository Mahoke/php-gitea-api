<?php

declare(strict_types=1);

use Gitea\Client;
use Gitea\Tests\Support\PayloadContract;

require __DIR__.'/../vendor/autoload.php';

if ($argc !== 2) {
    throw new InvalidArgumentException('Pass the local integration state file.');
}

$config = json_decode(file_get_contents($argv[1]), true, flags: JSON_THROW_ON_ERROR);
if ($config['base_url'] !== 'http://localhost:33080/git') {
    throw new InvalidArgumentException('Live contract fixtures run only on the local Gitea stack.');
}

$client = new Client();
$client->setUrl($config['base_url']);
$client->authenticate($config['token']);
$owner = $config['owner'];
$repo = $config['repo'];
$shape = new PayloadContract();

function verifyResponse(PayloadContract $shape, object $resource, string $method, array $response): void
{
    $failure = $shape->response($resource, $method, $response);
    if ($failure !== null) {
        throw new RuntimeException($resource::class.'::'.$method.': '.$failure);
    }
}

$actions = $client->actions();
$runs = $actions->runs($owner, $repo, '.deploy-production.yml');
$run = $actions->run($owner, $repo, $runs['workflow_runs'][0]['id']);
$jobs = $actions->jobs($owner, $repo, $run['id']);
foreach ([
    [$client->repositories(), 'show', [$owner, $repo]],
    [$client->repositories(), 'contents', [$owner, $repo, '.gitea/workflows', 'release/production']],
    [$client->repositories(), 'contents', [$owner, $repo, '.gitea/workflows/.deploy-production.yml', 'release/production']],
    [$client->repositoryContents(), 'extended', [$owner, $repo, '.gitea/workflows']],
    [$client->repositoryContents(), 'extended', [$owner, $repo, '.gitea/workflows/.deploy-production.yml']],
    [$actions, 'workflows', [$owner, $repo]],
    [$actions, 'runs', [$owner, $repo, '.deploy-production.yml']],
    [$actions, 'runs', [$owner, $repo, 'manual.yml']],
    [$actions, 'run', [$owner, $repo, $run['id']]],
    [$actions, 'jobs', [$owner, $repo, $run['id']]],
    [$client->actionAutomation(), 'runArtifacts', [$owner, $repo, $run['id']]],
    [$client->users(), 'current', []],
    [$client->settings(), 'api', []],
    [$client->settings(), 'attachments', []],
    [$client->settings(), 'repositories', []],
    [$client->settings(), 'ui', []],
] as [$resource, $method, $arguments]) {
    verifyResponse($shape, $resource, $method, $resource->$method(...$arguments));
}
if ($jobs['jobs'] === []) {
    throw new RuntimeException('The local workflow needs job results.');
}

$name = 'sdk-contract-'.bin2hex(random_bytes(6));
$repositories = $client->repositories();
$repositories->create(['name' => $name, 'private' => true, 'auto_init' => true]);
try {
    $issues = $client->issues();
    $issue = $issues->create($owner, $name, [
        'title' => 'Calibrate outdoor sensors',
        'body' => "Readings drift by two degrees at midday.\n\n- [ ] Check the probe",
    ]);
    verifyResponse($shape, $issues, 'create', $issue);
    verifyResponse($shape, $issues, 'show', $issues->show($owner, $name, $issue['number']));
    $list = $issues->all($owner, $name);
    if ($list === []) {
        throw new RuntimeException('The live issue list should contain the fixture issue.');
    }
    verifyResponse($shape, $issues, 'all', $list);

    $git = $client->git();
    verifyResponse($shape, $git, 'createBranch', $git->createBranch($owner, $name, ['new_branch_name' => 'feature/sensors', 'old_branch_name' => 'main']));
    $contents = $client->repositoryContents();
    $written = $contents->createFile($owner, $name, 'calibration.txt', [
        'branch' => 'feature/sensors',
        'content' => base64_encode("Offset: 2 degrees\n"),
    ]);
    verifyResponse($shape, $contents, 'createFile', $written);
    $pulls = $client->pullRequests();
    $pull = $pulls->create($owner, $name, [
        'head' => 'feature/sensors',
        'base' => 'main',
        'title' => 'Calibrate outdoor sensors',
    ]);
    verifyResponse($shape, $pulls, 'create', $pull);
    verifyResponse($shape, $pulls, 'show', $pulls->show($owner, $name, $pull['number']));
} finally {
    $repositories->delete($owner, $name);
}

echo "Live PHPDoc contracts passed for 23 Gitea responses, including populated workflow jobs, issues and pull requests.\n";
