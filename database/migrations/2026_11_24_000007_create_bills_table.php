<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained('subscribers')->restrictOnDelete();
            $table->foreignId('billing_period_id')->constrained('billing_periods')->restrictOnDelete();
            $table->foreignId('reading_id')->nullable()->unique()->constrained('readings')->restrictOnDelete();
            $table->enum('billing_type', ['metered', 'fixed']);   // snapshot at billing time
            $table->unsignedSmallInteger('amperage');             // snapshot
            $table->decimal('consumption_kwh', 10, 1)->nullable();
            $table->decimal('kwh_price', 12, 4)->nullable();
            $table->decimal('energy_charge', 12, 2);
            $table->decimal('fixed_charge', 12, 2);
            $table->decimal('carried_balance', 12, 2)->default(0);
            $table->decimal('total_due', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->enum('status', ['unpaid', 'partially_paid', 'paid', 'carried_over'])->default('unpaid');
            $table->foreignId('carried_into_bill_id')->nullable()->constrained('bills')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['subscriber_id', 'billing_period_id']);
            $table->index(['billing_period_id', 'status']);
        });

        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_energy CHECK (energy_charge >= 0)');
        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_fixed CHECK (fixed_charge >= 0)');
        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_total CHECK (total_due = energy_charge + fixed_charge + carried_balance)');
        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_paid CHECK (amount_paid >= 0 AND amount_paid <= total_due)');
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
