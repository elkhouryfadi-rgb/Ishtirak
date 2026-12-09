<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Whish / OMT transfers a subscriber reports from their pay page.
 * The owner or office confirms (creates the real payment) or rejects them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_id')->constrained('bills')->restrictOnDelete();
            $table->enum('method', ['whish', 'omt']);
            $table->string('transaction_id', 50);
            $table->decimal('amount', 12, 2);
            $table->string('screenshot', 255)->nullable();
            $table->enum('payment_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('reject_reason', 255)->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['method', 'transaction_id']); // the same transfer can't be reported twice
            $table->index(['payment_status', 'bill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_submissions');
    }
};
