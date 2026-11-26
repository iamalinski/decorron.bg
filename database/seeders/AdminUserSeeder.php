<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Seeds one admin user from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     */
    public function run(): void
    {
        $email = config('decorron.admin.email');
        $password = config('decorron.admin.password') ?: Str::password(20);

        User::query()->updateOrCreate(
            ['email' => $email],
            ['name' => 'Вероника Алинска', 'password' => Hash::make($password), 'email_verified_at' => now()],
        );

        if (! config('decorron.admin.password')) {
            $this->command?->warn("ADMIN_PASSWORD is empty. Generated password for {$email}: {$password}");
        }
    }
}
