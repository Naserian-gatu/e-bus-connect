<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('operators')) {
            return;   // table already exists in e_bus
        }

        Schema::create('operators', function (Blueprint $table) {
            $table->integer('OperatorID', true);
            $table->string('OperatorName', 100);
            $table->string('ContactEmail', 100)->nullable();
            $table->string('ContactPhone', 20)->nullable();
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
