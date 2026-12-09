<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.seed_email');
        $password = config('admin.seed_password');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password) || mb_strlen($password) < 12) {
            throw new LogicException('Set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD (at least 12 characters) before running AdminSeeder.');
        }

        $admin = User::firstOrCreate(
            ['email' => mb_strtolower($email)],
            [
                'name' => config('admin.seed_name', 'Administrator'),
                'password' => $password,
                'role' => 'admin',
            ],
        );

        if (! $admin->isAdmin()) {
            throw new LogicException('ADMIN_SEED_EMAIL is already assigned to a non-admin account.');
        }
    }
}
