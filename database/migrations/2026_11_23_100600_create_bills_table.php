<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TDD 4.7: one bill per subscriber per period.
     *   metered = round(consumption * kwh_price, 2) + metered_fixed_fee + carried_balance
     *   fixed   = fixed_flat_amount + carried_balance
     * Billing fields are snapshots, so later tariff or subscriber changes never rewrite old bills.
     */
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained('subscribers')->restrictOnDelete();
            $table->foreignId('billing_period_id')->constrained('billing_periods')->restrictOnDelete();
            $table->foreignId('reading_id')->nullable()->unique()->constrained('readings')->restrictOnDelete(); // null for fixed bills
            $table->enum('billing_type', ['metered', 'fixed']);   // snapshot at billing time
            $table->unsignedSmallInteger('amperage');             // snapshot at billing time
            $table->decimal('consumption_kwh', 10, 1)->nullable(); // snapshot (metered only)
            $table->decimal('kwh_price', 12, 4)->nullable();       // snapshot (metered only)
            $table->decimal('energy_charge', 12, 2);              // consumption x price, 0 if fixed
            $table->decimal('fixed_charge', 12, 2);               // fixed fee or flat amount
            $table->decimal('carried_balance', 12, 2)->default(0); // unpaid from the previous bill
            $table->decimal('total_due', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);     // sum of payments
            $table->enum('status', ['unpaid', 'partially_paid', 'paid', 'carried_over'])->default('unpaid');
            $table->foreignId('carried_into_bill_id')->nullable()->constrained('bills')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['subscriber_id', 'billing_period_id'], 'bills_subscriber_period_unique');
            $table->index(['billing_period_id', 'status'], 'bills_period_status_idx');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_energy CHECK (energy_charge >= 0)');
            DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_fixed CHECK (fixed_charge >= 0)');
            DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_total CHECK (total_due = energy_charge + fixed_charge + carried_balance)');
            DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_paid CHECK (amount_paid >= 0 AND amount_paid <= total_due)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
