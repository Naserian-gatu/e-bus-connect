<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('serviceupdates')) {
            return;
        }

        Schema::create('serviceupdates', function (Blueprint $table) {
            $table->integer('UpdateID', true);
            $table->integer('RouteID')->nullable()->index();
            $table->integer('BusID')->nullable()->index();
            $table->integer('OperatorID')->nullable()->index();
            $table->integer('PostedBy')->nullable()->index();
            $table->string('Message', 255)->nullable();
            $table->dateTime('DatePosted')->nullable();

            $table->foreign('RouteID')->references('RouteID')->on('routes');
            $table->foreign('BusID')->references('BusID')->on('buses');
            $table->foreign('OperatorID')->references('OperatorID')->on('operators');
            $table->foreign('PostedBy')->references('UserID')->on('users');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
