<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * M1B-20 regression: every migration is rollback-safe. A full fresh migrate,
 * rollback (all down() methods), and re-migrate all succeed, proving the schema
 * can be built and torn down cleanly across all modules.
 */
class MigrationIntegrityTest extends TestCase
{
    public function test_all_migrations_are_rollback_safe(): void
    {
        $this->artisan('migrate:fresh')->assertSuccessful();
        $this->artisan('migrate:rollback')->assertSuccessful();
        $this->artisan('migrate')->assertSuccessful();
    }
}
