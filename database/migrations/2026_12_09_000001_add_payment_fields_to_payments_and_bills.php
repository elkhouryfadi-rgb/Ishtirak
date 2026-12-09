<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * R4/R5 payments: how a payment was made, and a link code per bill for the subscriber pay page.
 * Amounts (base, arrears, fee...) are NOT copied here: the pages read them from the billing columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('receipt_no', 20)->nullable()->unique()->after('id');
            $table->enum('method', ['cash', 'whish', 'omt'])->default('cash')->after('amount');
            $table->string('reference', 50)->nullable()->after('method');      // Whish / OMT transaction id
            $table->enum('status', ['confirmed', 'pending', 'rejected'])->default('confirmed')->after('reference');
            $table->enum('source', ['field', 'office', 'subscriber'])->default('office')->after('status');
            $table->string('payer_phone', 20)->nullable()->after('source');
            $table->string('collected_by', 100)->nullable()->after('payer_phone');
            $table->timestamp('confirmed_at')->nullable()->after('collected_by');
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->string('public_code', 16)->nullable()->unique()->after('id');
        });

        // Bills that already exist get a link code too.
        DB::table('bills')->whereNull('public_code')->pluck('id')->each(function ($id) {
            DB::table('bills')->where('id', $id)->update(['public_code' => Str::lower(Str::random(10))]);
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropUnique(['public_code']);
            $table->dropColumn('public_code');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['receipt_no']);
            $table->dropColumn(['receipt_no', 'method', 'reference', 'status', 'source', 'payer_phone', 'collected_by', 'confirmed_at']);
        });
    }
};
