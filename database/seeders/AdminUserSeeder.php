<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the first admin from ADMIN_EMAIL and ADMIN_PASSWORD in .env.
     * Without a password there, a random one is created and shown once.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL') ?: 'admin@example.com';
        $password = env('ADMIN_PASSWORD') ?: Str::random(16);

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->command?->info("Admin login: {$email}");
        if (!env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin password (shown only once): {$password}");
        }
    }
}
