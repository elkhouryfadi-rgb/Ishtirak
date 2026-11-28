<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets users log in with their phone number as well as their email.
 * Saved in one standard form (e.g. +9613123456) so "03 123 456" and "+961 3 123 456" match.
 *
 * Run ONLY this file:
 *   php artisan migrate --path=database/migrations/2026_11_28_000002_add_phone_to_users.php
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email')
                ->comment('login phone, stored as +<country><number>');
            $table->unique('phone', 'users_phone_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_phone_unique');
            $table->dropColumn('phone');
        });
    }
};
