<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) env('ADMIN_EMAIL')));
        $password = (string) env('ADMIN_PASSWORD');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Set ADMIN_EMAIL in the server environment before provisioning the admin.');
        }

        if (strlen($password) < 16 || strlen($password) > 72) {
            throw new RuntimeException('Set ADMIN_PASSWORD to a unique password between 16 and 72 bytes.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME') ?: 'Invitation Administrator',
                'password' => Hash::make($password),
            ],
        );
    }
}
