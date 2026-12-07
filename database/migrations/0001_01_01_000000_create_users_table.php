<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Matches the e_bus users table (UserID, FullName, Email, Phone, PasswordHash, Role, CreatedAt).
        if (! Schema::hasTable('users')) Schema::create('users', function (Blueprint $table) {
            $table->integer('UserID', true);
            $table->string('FullName', 100);
            $table->string('Email', 100)->unique();
            $table->string('Phone', 20)->nullable();
            $table->string('PasswordHash', 255);
            $table->string('Role', 20);
            $table->dateTime('CreatedAt')->nullable()->useCurrent();
            $table->rememberToken();
        });

        if (! Schema::hasTable('password_reset_tokens')) Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        if (! Schema::hasTable('sessions')) Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 'users' pre-dates Laravel's migrations and is not dropped on rollback.
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
