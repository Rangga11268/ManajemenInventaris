<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles (resetCachedRoles to prevent permission cache issues)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // Assign admin role to first user, staff to others
        $adminUser = User::where('email', 'admin@inventaris.com')->first();
        $staffUser = User::where('email', 'staff@inventaris.com')->first();

        if ($adminUser) {
            $adminUser->syncRoles(['admin']);
        }

        if ($staffUser) {
            $staffUser->syncRoles(['staff']);
        }

        // Any newly registered user who has no role → assign staff by default
        User::whereDoesntHave('roles')->get()->each(fn($u) => $u->assignRole('staff'));
    }
}
