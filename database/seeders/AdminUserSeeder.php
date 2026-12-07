<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Development administrator account. Change the password before any real deployment.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['Email' => 'admin@ebusconnect.co.ke'],
            [
                'FullName' => 'System Administrator',
                'Phone' => '0700000000',
                'PasswordHash' => Hash::make('Admin12345'),
                'Role' => User::ROLE_ADMIN,
            ]
        );
    }
}
