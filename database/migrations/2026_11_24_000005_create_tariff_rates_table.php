<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tariff_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_period_id')->constrained('billing_periods')->cascadeOnDelete();
            $table->unsignedSmallInteger('amperage');
            $table->decimal('metered_fixed_fee', 12, 2);
            $table->decimal('fixed_flat_amount', 12, 2);
            $table->timestamps();

            $table->unique(['billing_period_id', 'amperage']);
        });

        DB::statement('ALTER TABLE tariff_rates ADD CONSTRAINT chk_tariff_fee CHECK (metered_fixed_fee >= 0)');
        DB::statement('ALTER TABLE tariff_rates ADD CONSTRAINT chk_tariff_flat CHECK (fixed_flat_amount >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('tariff_rates');
    }
};
