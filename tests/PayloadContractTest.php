<?php

declare(strict_types=1);

namespace Gitea\Tests;

use Gitea\Client;
use Gitea\Tests\Support\PayloadContract;
use PHPUnit\Framework\TestCase;

final class PayloadContractTest extends TestCase
{
    public function testCheckerRejectsWrongNestedTypesAndMissingRequiredOptions(): void
    {
        $client = new Client();
        $contract = new PayloadContract();

        self::assertSame(
            'response.jobs[0].id expects int, got string',
            $contract->response($client->actions(), 'jobs', ['jobs' => [['id' => '17']]]),
        );
        self::assertSame(
            'response.workflow_runs is required',
            $contract->response($client->actions(), 'runs', ['total_count' => 0]),
        );
        self::assertSame(
            'argument options.ref is required',
            $contract->arguments($client->actionAutomation(), 'dispatchWorkflow', ['studio', 'weather-station', 'deploy.yml', []]),
        );
    }
}
