<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trips')) {
            return;
        }

        Schema::create('trips', function (Blueprint $table) {
            $table->integer('TripID', true);
            $table->integer('UserID')->nullable()->index();
            $table->integer('RouteID')->nullable()->index();
            $table->integer('BusID')->nullable()->index();
            $table->integer('FareID')->nullable()->index();
            $table->dateTime('TripDate')->nullable();
            $table->string('Status', 20)->nullable();

            $table->foreign('UserID')->references('UserID')->on('users');
            $table->foreign('RouteID')->references('RouteID')->on('routes');
            $table->foreign('BusID')->references('BusID')->on('buses');
            $table->foreign('FareID')->references('FareID')->on('fares');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
