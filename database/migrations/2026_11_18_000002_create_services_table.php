<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Passenger services shown on the public Services page and managed by admins.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->increments('ServiceID');
            $table->string('Title', 100);
            $table->string('Icon', 30)->default('bus');
            $table->string('Description', 255);
            $table->unsignedSmallInteger('SortOrder')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
