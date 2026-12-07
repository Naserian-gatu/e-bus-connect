<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fares')) {
            return;
        }

        Schema::create('fares', function (Blueprint $table) {
            $table->integer('FareID')->primary();
            $table->integer('RouteID')->nullable()->index();
            $table->string('FareType', 20)->nullable();
            $table->string('PeakHours', 50)->nullable();
            $table->decimal('PeakFareAmount', 6, 2)->nullable();
            $table->string('OffPeakHours', 50)->nullable();
            $table->decimal('OffPeakFareAmount', 6, 2)->nullable();

            $table->foreign('RouteID')->references('RouteID')->on('routes');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
