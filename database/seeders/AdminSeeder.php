<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.admin_seed_email');

        if (! $email) {
            throw new RuntimeException('Set ADMIN_SEED_EMAIL to seed the admin account.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->fill([
            'name' => 'Super Admin',
            'role' => 'super_admin',
            'phone' => '9999999999',
        ]);

        if (! $admin->exists) {
            $password = config('app.admin_seed_password');

            if (! $password) {
                throw new RuntimeException('Set ADMIN_SEED_PASSWORD to create the initial admin account.');
            }

            $admin->password = Hash::make($password);
        }

        $admin->save();
    }
}
