<?php

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillingPeriod;
use App\Models\User;
use Database\Seeders\AcceptanceTestSeeder;
use Symfony\Component\Process\Process;

function startGenerate(string $period, int $userId, float $startAt): Process
{
    $db = config('database.connections.mysql');

    $process = new Process(
        [PHP_BINARY, 'artisan', 'billing:generate', $period, "--user={$userId}", "--at={$startAt}"],
        base_path(),
        [
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $db['host'],
            'DB_PORT' => $db['port'],
            'DB_DATABASE' => $db['database'],
            'DB_USERNAME' => $db['username'],
            'DB_PASSWORD' => $db['password'],
        ]
    );
    $process->setTimeout(180);
    $process->start();

    return $process;
}

function lastResult(Process $process): string
{
    preg_match_all('/^(OK \d+|ERR \w+)\s*$/m', $process->getOutput(), $matches);

    return end($matches[1]) ?: 'NO_RESULT: '.$process->getOutput().$process->getErrorOutput();
}

it('lets exactly one of two simultaneous Generate bills runs succeed (T-05)', function () {
    // Safety: this test truncates tables, so it must never run on the real database.
    expect(config('database.connections.mysql.database'))->toBe('ishtirak_test');

    (new AcceptanceTestSeeder)->run('0.4000');
    $owner = User::role('owner')->firstOrFail();

    // Both processes boot, then wait until the same instant before calling the service.
    $startAt = microtime(true) + 6;
    $first = startGenerate('2026-12', $owner->id, $startAt);
    $second = startGenerate('2026-12', $owner->id, $startAt);

    $first->wait();
    $second->wait();

    $results = [lastResult($first), lastResult($second)];
    sort($results);

    expect($results)->toBe(['ERR PERIOD_ALREADY_BILLED', 'OK 300']);

    expect(Bill::count())->toBe(300)                      // not 600
        ->and(BillingPeriod::first()->status)->toBe('billed')
        ->and(AuditLog::where('action', 'bills.generated')->count())->toBe(1);
});
