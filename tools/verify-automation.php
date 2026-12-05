<?php

declare(strict_types=1);

use Gitea\Client;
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
$owner = $config['owner'];
$fixture = $config['repo'];
$automation = $client->actionAutomation();
$configuration = $client->actionConfiguration();
$runners = $client->actionRunners();
$workflow = $automation->workflow($owner, $fixture, '.deploy-two.yml');
verify($workflow['id'] === '.deploy-two.yml', 'Workflow lookup failed.');
$run = $client->actions()->runs($owner, $fixture, $workflow['id'])['workflow_runs'][0];
verify(count((new ResultPager($client, 1))->fetchAll($automation, 'repositoryRuns', [$owner, $fixture])) > 1, 'Run pagination failed.');
$attempt = $automation->attempt($owner, $fixture, $run['id'], $run['run_attempt']);
verify($attempt['id'] === $run['id'], 'Run attempt lookup failed.');
$jobs = $automation->attemptJobs($owner, $fixture, $run['id'], $run['run_attempt'])['jobs'];
verify(count($jobs) > 0 && $automation->job($owner, $fixture, $jobs[0]['id'])['id'] === $jobs[0]['id'], 'Job lookup failed.');
verify($automation->jobLogs($owner, $fixture, $jobs[0]['id'])->getContents() !== '', 'Job logs are empty.');
verify($automation->runLogs($owner, $fixture, $run['id'])->read(2) === 'PK', 'Run logs are not a ZIP archive.');
verify(is_array($automation->artifacts($owner, $fixture)['artifacts']), 'Artifact envelope missing.');
verify(count($runners->adminRunners()['runners']) >= 2, 'The fixture runners were not registered.');
echo "Workflow, paged runs, attempts, jobs, log downloads, artifact listing and runner lookup passed.\n";

$repo = 'sdk-m6-'.bin2hex(random_bytes(6));
$repositories = $client->repositories();
$repositories->create(['name' => $repo, 'private' => true, 'auto_init' => true, 'default_branch' => 'main']);
try {
    $repositories->update($owner, $repo, ['has_actions' => true]);
    $yaml = <<<'YAML'
name: M6 disposable dispatch fixture
on: workflow_dispatch
jobs:
  no-execution:
    runs-on: sdk-m6-unregistered-fixture-label
    steps:
      - run: echo fixture
YAML;
    $filename = '.fixture.yml';
    $client->repositoryContents()->createFile($owner, $repo, '.gitea/workflows/'.$filename, ['content' => base64_encode($yaml."\n")]);
    $configuration->createRepositoryVariable($owner, $repo, 'SDK_FIXTURE', ['value' => 'before']);
    $configuration->updateRepositoryVariable($owner, $repo, 'SDK_FIXTURE', ['value' => 'after']);
    verify($configuration->repositoryVariable($owner, $repo, 'SDK_FIXTURE')['data'] === 'after', 'Variable update failed.');
    $configuration->deleteRepositoryVariable($owner, $repo, 'SDK_FIXTURE');
    $configuration->putRepositorySecret($owner, $repo, 'SDK_SYNTHETIC', ['data' => 'synthetic input']);
    $secrets = $configuration->repositorySecrets($owner, $repo);
    verify(in_array('SDK_SYNTHETIC', array_column($secrets, 'name'), true), 'Secret metadata missing.');
    $configuration->deleteRepositorySecret($owner, $repo, 'SDK_SYNTHETIC');
    $registration = $runners->createRepositoryRegistrationToken($owner, $repo);
    verify(is_string($registration['token'] ?? null) && $registration['token'] !== '', 'Registration token missing.');
    $automation->disableWorkflow($owner, $repo, $filename);
    $automation->enableWorkflow($owner, $repo, $filename);
    $details = $automation->dispatchWorkflow($owner, $repo, $filename, ['ref' => 'main'], ['return_run_details' => true]);
    verify(is_array($details) && isset($details['workflow_run_id']), 'Workflow dispatch did not return the run ID.');
    $automation->cancelRun($owner, $repo, $details['workflow_run_id']);
    verify($automation->dispatchWorkflow($owner, $repo, $filename, ['ref' => 'main']) === null, 'Empty dispatch response was not null.');
    echo "Actions variables, secret metadata, registration token, workflow toggle, dispatch and cancellation passed.\n";
} finally {
    $repositories->delete($owner, $repo);
}
