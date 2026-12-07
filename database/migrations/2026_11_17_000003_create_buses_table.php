<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('buses')) {
            return;
        }

        Schema::create('buses', function (Blueprint $table) {
            $table->integer('BusID')->primary();
            $table->integer('OperatorID')->nullable()->index();
            $table->string('PlateNumber', 20)->nullable()->unique();
            $table->integer('Capacity')->nullable();
            $table->string('Status', 20)->nullable();

            $table->foreign('OperatorID')->references('OperatorID')->on('operators');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
