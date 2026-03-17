<?php

// File: database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure the role exists even if the full roles/permissions seeder wasn't run.
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $superAdminRole = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        if (Permission::query()->exists()) {
            $superAdminRole->syncPermissions(Permission::all());
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@i360hcm.com'],
            [
                'employee_id' => 'admin',
                'first_name'  => 'Super',
                'last_name'   => 'Admin',
                'password'    => Hash::make('admin'),
                'role'        => 'Super Admin',
                'status'      => 'active',
            ]
        );

        $admin->assignRole($superAdminRole);
    }
}
