<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schedules')) {
            return;
        }

        Schema::create('schedules', function (Blueprint $table) {
            $table->integer('ScheduleID')->primary();
            $table->integer('RouteID')->index();
            $table->integer('BusID')->index();
            $table->time('DepartureTime')->nullable();
            $table->time('ArrivalTime')->nullable();
            $table->string('DaysOfOperation', 50)->nullable();

            $table->foreign('RouteID')->references('RouteID')->on('routes');
            $table->foreign('BusID')->references('BusID')->on('buses');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
