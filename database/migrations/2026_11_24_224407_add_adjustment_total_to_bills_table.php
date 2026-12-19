<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->decimal('adjustment_total', 12, 2)->default(0)->after('carried_balance');
        });

        DB::statement('ALTER TABLE bills DROP CONSTRAINT chk_bills_total'); // works on MySQL 8 and MariaDB
        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_total CHECK (total_due = energy_charge + fixed_charge + carried_balance + adjustment_total)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE bills DROP CONSTRAINT chk_bills_total'); // works on MySQL 8 and MariaDB

        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn('adjustment_total');
        });

        DB::statement('ALTER TABLE bills ADD CONSTRAINT chk_bills_total CHECK (total_due = energy_charge + fixed_charge + carried_balance)');
    }
};