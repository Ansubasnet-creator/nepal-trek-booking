<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Makes an existing account an admin: php artisan user:make-admin someone@example.com
Artisan::command('user:make-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("No account uses {$email}. Register it on the website first.");

        return 1;
    }

    $user->update(['role' => 'admin']);
    $this->info("{$user->name} is now an admin.");
})->purpose('Give an existing account the admin role');
