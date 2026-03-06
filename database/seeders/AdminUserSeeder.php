<?php

// File: database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@i360hcm.com'],
            [
                'employee_id' => 'EMP-0001',
                'first_name'  => 'Super',
                'last_name'   => 'Admin',
                'password'    => Hash::make('Admin@12345'),
                'role'        => 'Super Admin',
                'status'      => 'active',
            ]
        );

        $admin->assignRole('Super Admin');
    }
}
