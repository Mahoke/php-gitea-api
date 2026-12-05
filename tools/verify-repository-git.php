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

$client = new Client();
$client->setUrl($config['base_url']);
$client->authenticate($config['token']);
$owner = $config['owner'];
$fixture = $config['repo'];
$repositories = $client->repositories();
$contents = $client->repositoryContents();
$git = $client->git();
$releases = $client->releases();
$pager = new ResultPager($client, 1);

function check(bool $valid, string $message): void
{
    if (!$valid) {
        throw new RuntimeException($message);
    }
}

$fixtureRepo = $repositories->show($owner, $fixture);
check($repositories->byId($fixtureRepo['id'])['name'] === $fixture, 'Repository by ID failed.');
$branches = $pager->fetchAll($git, 'branches', [$owner, $fixture]);
check(in_array('release/production', array_column($branches, 'name'), true), 'Branch pagination lost the slash ref.');
$branch = $git->branch($owner, $fixture, 'release/production');
check($branch['name'] === 'release/production', 'Branch lookup with a slash failed.');
$sha = $branch['commit']['id'];
$tree = $pager->fetchAll($git, 'tree', [$owner, $fixture, $sha, ['recursive' => true]]);
check(in_array('.gitea/workflows/.deploy-production.yml', array_column($tree, 'path'), true), 'Recursive tree pagination lost a file.');
$archive = $git->archive($owner, $fixture, 'release/production.zip');
check($archive->read(2) === 'PK', 'ZIP archive download failed.');
$archive->close();
$diff = $git->compare($owner, $fixture, 'main...release/production', ['output' => 'diff']);
check(str_contains($diff->getContents(), 'diff --git'), 'Comparison diff download failed.');
echo "Repository lookup, slash-branch lookup, pagination, ZIP and diff reads passed.\n";

$repo = 'sdk-m3-'.bin2hex(random_bytes(6));
$created = $repositories->create(['name' => $repo, 'private' => true, 'auto_init' => true, 'default_branch' => 'main']);
try {
    $repositories->update($owner, $repo, ['description' => 'Disposable M3 SDK fixture']);
    check($repositories->byId($created['id'])['description'] === 'Disposable M3 SDK fixture', 'Repository update failed.');
    $git->createBranch($owner, $repo, ['new_branch_name' => 'test/slash', 'old_branch_name' => 'main']);

    $filename = 'docs/hello world.txt';
    $contents->createFile($owner, $repo, $filename, ['branch' => 'test/slash', 'content' => base64_encode("hello\n")]);
    $file = $repositories->contents($owner, $repo, $filename, 'test/slash');
    $contents->updateFile($owner, $repo, $filename, [
        'branch' => 'test/slash', 'sha' => $file['sha'], 'content' => base64_encode("updated\n"),
    ]);
    $current = $repositories->contents($owner, $repo, $filename, 'test/slash');
    check($contents->raw($owner, $repo, $filename, ['ref' => 'test/slash'])->getContents() === "updated\n", 'Raw file read failed.');
    $files = $contents->files($owner, $repo, [$filename, 'missing.txt'], 'test/slash');
    $postedFiles = $contents->filesViaPost($owner, $repo, [$filename, 'missing.txt'], 'test/slash');
    check($files === $postedFiles && $files[0]['sha'] === $current['sha'] && $files[1] === null, 'Batch contents did not preserve the missing file.');
    $contents->deleteFile($owner, $repo, $filename, ['branch' => 'test/slash', 'sha' => $current['sha']]);
    try {
        $repositories->contents($owner, $repo, $filename, 'test/slash');
        throw new RuntimeException('File deletion left the file in place.');
    } catch (NotFoundException) {
        // Expected for a deleted file.
    }

    $branchName = 'test/renamed';
    $git->renameBranch($owner, $repo, 'test/slash', ['name' => $branchName]);
    $commitId = $git->branch($owner, $repo, $branchName)['commit']['id'];
    $git->createStatus($owner, $repo, $commitId, ['state' => 'success', 'context' => 'sdk-fixture']);
    check($git->combinedStatus($owner, $repo, $branchName)['state'] === 'success', 'Combined status lookup failed.');
    $tag = 'fixture/v1';
    $git->createTag($owner, $repo, ['tag_name' => $tag, 'target' => $commitId, 'message' => 'Fixture tag']);
    check($git->tag($owner, $repo, $tag)['name'] === $tag, 'Slash-tag lookup failed.');

    $release = $releases->create($owner, $repo, ['tag_name' => $tag, 'name' => 'Fixture release']);
    check($releases->byTag($owner, $repo, $tag)['id'] === $release['id'], 'Release by slash-tag lookup failed.');
    $bytes = "fixture\0bytes\r\n";
    $attachment = $releases->uploadAsset($owner, $repo, $release['id'], 'sample.bin', $client->getStreamFactory()->createStream($bytes));
    check($releases->asset($owner, $repo, $release['id'], $attachment['id'])['size'] === strlen($bytes), 'Release upload size mismatch.');
    $releases->deleteAsset($owner, $repo, $release['id'], $attachment['id']);
    $releases->delete($owner, $repo, $release['id']);

    $repositories->addTopic($owner, $repo, 'sdk-fixture');
    check($repositories->topics($owner, $repo)['topics'] === ['sdk-fixture'], 'Repository topic update failed.');
    $repositories->deleteTopic($owner, $repo, 'sdk-fixture');
    $git->deleteTag($owner, $repo, $tag);
    $git->deleteBranch($owner, $repo, $branchName);
    echo "Repository settings, file writes, branch/tag operations, commit status, release attachment and topics passed.\n";
} finally {
    $repositories->delete($owner, $repo);
}
