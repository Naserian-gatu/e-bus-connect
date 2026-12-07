<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('routes')) {
            return;
        }

        Schema::create('routes', function (Blueprint $table) {
            $table->integer('RouteID')->primary();
            $table->integer('OperatorID')->index();
            $table->string('RouteName', 100)->nullable();
            $table->integer('StartStopID')->index();
            $table->integer('EndStopID')->index();
            $table->string('Status', 20)->nullable();

            $table->foreign('OperatorID')->references('OperatorID')->on('operators');
            $table->foreign('StartStopID')->references('StopID')->on('stops');
            $table->foreign('EndStopID')->references('StopID')->on('stops');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE routes ADD CONSTRAINT routes_status_check
                CHECK (Status IN ('Operating','Delayed','Maintenance','Not Operating'))");
        }
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
