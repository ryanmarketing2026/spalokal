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
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before creating an administrator.');
        }

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->name = config('admin.name');
        $admin->password = Hash::make($password);
        $admin->is_admin = true;
        $admin->save();
    }
}
