<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * TDD 4.2: a route is a walking order of subscribers assigned to one reader.
     */
    public function up(): void
    {
        Schema::create('reading_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();          // e.g. "Route A - Abou Samra"
            $table->foreignId('reader_id')                  // null until a reader is assigned
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_routes');
    }
};
