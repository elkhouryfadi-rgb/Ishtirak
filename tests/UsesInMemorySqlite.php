<?php

namespace Tests;

use Illuminate\Support\Facades\DB;

/**
 * For tests that build their own temporary tables (the R2 reader integration tests).
 * They run on a throw-away SQLite database in memory, while the rest of the suite
 * uses the MySQL test database from phpunit.xml.
 *
 * Laravel calls setUpUsesInMemorySqlite() automatically during parent::setUp().
 */
trait UsesInMemorySqlite
{
    protected function setUpUsesInMemorySqlite(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        DB::purge('sqlite');
    }
}
