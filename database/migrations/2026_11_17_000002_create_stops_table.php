<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stops')) {
            return;
        }

        Schema::create('stops', function (Blueprint $table) {
            $table->integer('StopID')->primary();
            $table->string('StopName', 100)->nullable();
            $table->string('Street', 100)->nullable();
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
