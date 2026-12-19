<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bill_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_id')->constrained('bills')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 12, 2);                 // negative = credit
            $table->string('reason', 255);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE bill_adjustments ADD CONSTRAINT chk_adjustments_amount CHECK (amount <> 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('bill_adjustments');
    }
};
