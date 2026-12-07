<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ordered list of every stop on a route, origin and destination included.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_stops', function (Blueprint $table) {
            $table->increments('RouteStopID');
            $table->integer('RouteID');
            $table->integer('StopID');
            $table->unsignedSmallInteger('StopOrder');

            $table->unique(['RouteID', 'StopOrder']);
            $table->foreign('RouteID')->references('RouteID')->on('routes')->cascadeOnDelete();
            $table->foreign('StopID')->references('StopID')->on('stops')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_stops');
    }
};
