<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_periods', function (Blueprint $table) {
            $table->id();
            $table->char('period', 7)->unique();              // "2026-12"
            $table->decimal('kwh_price', 12, 4);
            $table->char('currency', 3)->default('USD');
            $table->decimal('lbp_rate', 12, 2)->nullable();   // display-only USD to LBP rate
            $table->enum('status', ['open', 'billed'])->default('open');
            $table->timestamp('billed_at')->nullable();
            $table->foreignId('billed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE billing_periods ADD CONSTRAINT chk_periods_price CHECK (kwh_price > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_periods');
    }
};
