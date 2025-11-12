<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@yopmail.com'],
            [
                'name' => 'Platform Admin',
                'password' => Hash::make('#StrongPassword123#'),
                'phone' => '9999999999',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'country' => 'India',
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles([$adminRole]);
    }
}
