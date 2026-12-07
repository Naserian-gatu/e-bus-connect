<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wallets')) {
            return;
        }

        Schema::create('wallets', function (Blueprint $table) {
            $table->integer('WalletID')->primary();
            $table->integer('UserID')->nullable()->unique();
            $table->decimal('Balance', 8, 2)->nullable();

            $table->foreign('UserID')->references('UserID')->on('users');
        });
    }

    public function down(): void
    {
        // Not dropped: this table holds data that pre-dates the migration files.
    }
};
