<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TDD 4.6 (BR-02, BR-04, BR-05).
     * client_uuid unique      = offline idempotency (a retried upload cannot duplicate)
     * (subscriber, period)    = one reading per subscriber per period
     */
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->char('client_uuid', 36)->unique();      // generated on the phone
            $table->foreignId('subscriber_id')->constrained('subscribers')->restrictOnDelete();
            $table->foreignId('billing_period_id')->constrained('billing_periods')->restrictOnDelete();
            $table->foreignId('reader_id')->constrained('users')->restrictOnDelete();
            $table->decimal('previous_value', 10, 1);       // snapshot: last value or initial_reading
            $table->decimal('current_value', 10, 1);
            $table->decimal('consumption_kwh', 10, 1);      // max(current - previous, 0)
            $table->boolean('is_flagged')->default(false);  // lower than previous, or unusually high
            $table->string('note', 255)->nullable();        // required when current < previous
            $table->timestamp('recorded_at')->useCurrent(); // time on the phone
            $table->timestamps();

            $table->unique(['subscriber_id', 'billing_period_id'], 'readings_subscriber_period_unique');
            $table->index(['billing_period_id', 'reader_id'], 'readings_period_reader_idx');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_prev CHECK (previous_value >= 0)');
            DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_curr CHECK (current_value >= 0 AND current_value <= 9999999.9)');
            DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_cons CHECK (consumption_kwh >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
