<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:make-admin {email}', function (string $email) {
    $user = \App\Models\User::where('Email', strtolower($email))->first();

    if (! $user) {
        $this->error("No user found with email {$email}. Register the account first.");
        return 1;
    }

    $user->update(['Role' => \App\Models\User::ROLE_ADMIN]);
    $this->info("{$user->FullName} is now an administrator.");
})->purpose('Give an existing user the Admin role');
