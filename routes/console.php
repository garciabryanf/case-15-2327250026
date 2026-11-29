<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cafe:create-admin {email}', function (): int {
    $validator = Validator::make([
        'email' => Str::of($this->argument('email'))->trim()->lower()->toString(),
        'password' => $this->secret('Kata sandi admin (minimal 8 karakter)'),
    ], [
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'max:72'],
    ], [
        'email.unique' => 'Email ini sudah terdaftar. Gunakan email lain untuk akun admin.',
        'password.min' => 'Kata sandi minimal 8 karakter.',
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $admin = new User(['name' => 'Admin Kafe', ...$validator->validated()]);
    $admin->forceFill(['role' => 'admin', 'approval_status' => 'approved'])->save();

    $this->info('Akun admin siap digunakan.');

    return 0;
})->purpose('Membuat akun administrator kafe');
