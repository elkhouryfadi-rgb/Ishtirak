<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TDD 4.4 (BR-04): a billed period is read-only.
     * "At most one open period" is enforced in BillingService, not here.
     */
    public function up(): void
    {
        Schema::create('billing_periods', function (Blueprint $table) {
            $table->id();
            $table->char('period', 7)->unique();            // YYYY-MM, e.g. 2026-12
            $table->decimal('kwh_price', 12, 4);
            $table->char('currency', 3)->default('USD');    // USD or LBP (open question in the TDD)
            $table->enum('status', ['open', 'billed'])->default('open');
            $table->timestamp('billed_at')->nullable();
            $table->foreignId('billed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE billing_periods ADD CONSTRAINT chk_periods_price CHECK (kwh_price > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_periods');
    }
};
