<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('admin:create', function () {
    $details = [
        'name' => $this->ask('Name'),
        'email' => $this->ask('Email address'),
        'password' => $this->secret('Password (at least 12 characters)'),
        'password_confirmation' => $this->secret('Repeat password'),
    ];

    $validator = Validator::make($details, [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:254', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $user = new User($validator->safe()->only(['name', 'email', 'password']));
    $user->is_admin = true;
    $user->save();

    $this->info('Administrator created. You can now sign in on the Admin page.');

    return 0;
})->purpose('Create an administrator account');
