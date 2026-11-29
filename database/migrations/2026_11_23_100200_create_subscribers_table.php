<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TDD 4.3 (BR-07, BR-08).
     *   metered => meter_number and initial_reading are required
     *   fixed   => both must be NULL
     * Subscribers are soft-deleted when a subscription ends, so history stays.
     */
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained('reading_routes')->restrictOnDelete();
            $table->string('full_name', 120);
            $table->string('building', 120);
            $table->string('unit', 30)->nullable();
            $table->string('phone', 20)->nullable();        // BR-07: never sent to readers
            $table->enum('billing_type', ['metered', 'fixed']);
            $table->unsignedSmallInteger('amperage');
            $table->string('meter_number', 30)->nullable()->unique();
            $table->decimal('initial_reading', 10, 1)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['route_id', 'billing_type'], 'subscribers_route_billing_idx');
        });

        // CHECK constraints: MySQL 8.0.16+ and MariaDB 10.2+ enforce them.
        // SQLite (used by the test suite) cannot ADD CONSTRAINT after creation,
        // so there the same rules are enforced by the form validation only.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE subscribers ADD CONSTRAINT chk_subscribers_amperage CHECK (amperage > 0)');
            DB::statement('ALTER TABLE subscribers ADD CONSTRAINT chk_subscribers_initial CHECK (initial_reading IS NULL OR initial_reading >= 0)');
            DB::statement("ALTER TABLE subscribers ADD CONSTRAINT chk_subscribers_type CHECK (
                (billing_type = 'metered' AND meter_number IS NOT NULL AND initial_reading IS NOT NULL)
                OR (billing_type = 'fixed' AND meter_number IS NULL AND initial_reading IS NULL)
            )");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
