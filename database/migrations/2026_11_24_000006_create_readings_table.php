<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->char('client_uuid', 36)->unique();        // idempotency key from the phone
            $table->foreignId('subscriber_id')->constrained('subscribers')->restrictOnDelete();
            $table->foreignId('billing_period_id')->constrained('billing_periods')->restrictOnDelete();
            $table->foreignId('reader_id')->constrained('users')->restrictOnDelete();
            $table->decimal('previous_value', 10, 1);
            $table->decimal('current_value', 10, 1);
            $table->decimal('consumption_kwh', 10, 1);
            $table->boolean('is_flagged')->default(false);
            $table->string('note', 255)->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();

            $table->unique(['subscriber_id', 'billing_period_id']); // BR-02
            $table->index(['billing_period_id', 'reader_id']);
        });

        DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_prev CHECK (previous_value >= 0)');
        DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_curr CHECK (current_value >= 0 AND current_value <= 9999999.9)');
        DB::statement('ALTER TABLE readings ADD CONSTRAINT chk_readings_cons CHECK (consumption_kwh >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
