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
$repo = 'sdk-m4-'.bin2hex(random_bytes(6));
$repositories = $client->repositories();
$repositories->create(['name' => $repo, 'private' => true, 'auto_init' => true, 'default_branch' => 'main']);

try {
    $repositories->update($owner, $repo, [
        'has_projects' => true, 'projects_mode' => 'repo', 'has_wiki' => true, 'has_issues' => true, 'has_pull_requests' => true,
    ]);

    $issues = $client->issues();
    $labels = $client->labelsAndMilestones();
    $milestone = $labels->createMilestone($owner, $repo, ['title' => 'SDK milestone']);
    $label = $labels->createLabel($owner, $repo, ['name' => 'sdk-fixture', 'color' => '#ef8845']);
    $first = $issues->create($owner, $repo, ['title' => 'SDK first issue', 'milestone' => $milestone['id']]);
    $second = $issues->create($owner, $repo, ['title' => 'SDK second issue']);
    $number = $first['number'];
    $issues->addLabels($owner, $repo, $number, ['labels' => [$label['id']]]);
    verify(array_column($issues->labels($owner, $repo, $number), 'id') === [$label['id']], 'Issue labels mismatch.');
    verify($labels->milestone($owner, $repo, $milestone['id'])['title'] === 'SDK milestone', 'Milestone lookup failed.');
    $all = (new ResultPager($client, 1))->fetchAll($issues, 'all', [$owner, $repo, ['state' => 'open']]);
    verify(count($all) === 2, 'The issue pager lost a page.');
    $issues->addAssignees($owner, $repo, $number, ['assignees' => [$owner]]);
    $issues->checkAssignee($owner, $repo, $number, $owner);
    $issues->addDependency($owner, $repo, $number, ['owner' => $owner, 'repo' => $repo, 'index' => $second['number']]);
    verify(in_array($second['number'], array_column($issues->dependencies($owner, $repo, $number), 'number'), true), 'Issue dependency missing.');
    $issues->addTime($owner, $repo, $number, ['time' => 60]);
    verify(array_sum(array_column($issues->trackedTimes($owner, $repo, $number), 'time')) === 60, 'Tracked time mismatch.');

    $comments = $client->issueComments();
    $comment = $comments->create($owner, $repo, $number, ['body' => 'Local fixture comment']);
    $comments->addReaction($owner, $repo, $comment['id'], ['content' => '+1']);
    verify(array_column($comments->reactions($owner, $repo, $comment['id']), 'content') === ['+1'], 'Comment reaction missing.');
    $comments->update($owner, $repo, $comment['id'], ['body' => 'Updated local fixture']);
    verify($comments->show($owner, $repo, $comment['id'])['body'] === 'Updated local fixture', 'Comment update mismatch.');
    $attachments = $client->issueAttachments();
    $upload = $attachments->uploadForComment(
        $owner,
        $repo,
        $comment['id'],
        'fixture.txt',
        $client->getStreamFactory()->createStream("fixture\n"),
    );
    verify($attachments->showForComment($owner, $repo, $comment['id'], $upload['id'])['size'] === 8, 'Comment attachment size mismatch.');
    echo "Issue pagination, labels, milestone, assignee, dependency, time, comment, reaction and attachment passed.\n";

    $projects = $client->projects()->forRepository($owner, $repo);
    $project = $projects->create(['title' => 'SDK board', 'template_type' => 'none']);
    $column = $projects->createColumn($project['id'], ['title' => 'SDK column']);
    $projects->addIssue($project['id'], $column['id'], $first['id']);
    verify(array_column($projects->columnIssues($project['id'], $column['id']), 'id') === [$first['id']], 'Project card lookup failed.');
    $projects->removeIssue($project['id'], $column['id'], $first['id']);
    verify($projects->columnIssues($project['id'], $column['id']) === [], 'Project card removal failed.');
    $projects->delete($project['id']);
    $wiki = $client->wiki();
    $page = $wiki->create($owner, $repo, ['title' => 'SDK Guide', 'content_base64' => base64_encode("Guide\n")]);
    verify(base64_decode($wiki->show($owner, $repo, 'SDK Guide')['content_base64'], true) === "Guide\n", 'Wiki contents mismatch.');
    $revisions = $wiki->revisions($owner, $repo, 'SDK Guide');
    verify(count($revisions['commits']) > 0, 'Wiki revision missing.');
    echo "Project board, column, card and wiki page/revisions passed.\n";

    $git = $client->git();
    $git->createBranch($owner, $repo, ['new_branch_name' => 'feature/sdk', 'old_branch_name' => 'main']);
    $client->repositoryContents()->createFile($owner, $repo, 'sdk.txt', [
        'branch' => 'feature/sdk', 'content' => base64_encode("fixture\n"),
    ]);
    $pulls = $client->pullRequests();
    $pull = $pulls->create($owner, $repo, ['head' => 'feature/sdk', 'base' => 'main', 'title' => 'SDK pull request']);
    $pullNumber = $pull['number'];
    verify($pulls->byBaseAndHead($owner, $repo, 'main', 'feature/sdk')['number'] === $pullNumber, 'Pull request lookup by slash ref failed.');
    verify(!$pulls->isMerged($owner, $repo, $pullNumber), 'An open pull request reported as merged.');
    verify(str_contains($pulls->diff($owner, $repo, $pullNumber, 'diff')->getContents(), 'sdk.txt'), 'Pull request diff mismatch.');
    verify(count($pulls->commits($owner, $repo, $pullNumber)) === 1, 'Pull request commits mismatch.');
    verify(count($pulls->files($owner, $repo, $pullNumber)) === 1, 'Pull request files mismatch.');
    $pulls->merge($owner, $repo, $pullNumber, ['do' => 'merge']);
    verify($pulls->isMerged($owner, $repo, $pullNumber), 'The merged pull request reported as open.');
    echo "Pull request creation, branch lookup, diff, files, commits and merge status passed.\n";
} finally {
    $repositories->delete($owner, $repo);
}
