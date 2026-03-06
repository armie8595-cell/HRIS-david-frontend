<?php

// File: database/seeders/RolesAndPermissionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // Dashboard
            'view dashboard',

            // Recruitment
            'view job postings', 'create job postings', 'edit job postings', 'delete job postings',
            'view applicants', 'create applicants', 'edit applicants', 'delete applicants',

            // Selection
            'view interviews', 'create interviews', 'edit interviews',
            'view offer letters', 'create offer letters', 'edit offer letters',

            // Hiring
            'view new hires', 'create new hires', 'manage onboarding',

            // Promotion
            'view performance reviews', 'create performance reviews',
            'view promotions', 'create promotions', 'approve promotions',

            // Organization
            'view departments', 'manage departments',
            'create departments', 'edit departments', 'delete departments',
            'view positions', 'manage positions',
            'create positions', 'edit positions', 'delete positions',

            // Users & Settings
            'view users', 'manage users',
            'create users', 'edit users', 'delete users',
            'manage settings',

            // Reports
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles with permissions
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $hrManager = Role::firstOrCreate(['name' => 'HR Manager']);
        $hrManager->givePermissionTo([
            'view dashboard',
            'view job postings', 'create job postings', 'edit job postings', 'delete job postings',
            'view applicants', 'create applicants', 'edit applicants', 'delete applicants',
            'view interviews', 'create interviews', 'edit interviews',
            'view offer letters', 'create offer letters', 'edit offer letters',
            'view new hires', 'create new hires', 'manage onboarding',
            'view performance reviews', 'create performance reviews',
            'view promotions', 'create promotions', 'approve promotions',
            'view departments', 'manage departments', 'create departments', 'edit departments', 'delete departments',
            'view positions', 'manage positions', 'create positions', 'edit positions', 'delete positions',
            'view users', 'manage users', 'create users', 'edit users', 'delete users',
            'view reports',
        ]);

        $hrStaff = Role::firstOrCreate(['name' => 'HR Staff']);
        $hrStaff->givePermissionTo([
            'view dashboard',
            'view job postings', 'create job postings', 'edit job postings',
            'view applicants', 'create applicants', 'edit applicants',
            'view interviews', 'create interviews',
            'view offer letters',
            'view new hires', 'manage onboarding',
            'view departments', 'create departments', 'edit departments',
            'view positions', 'create positions', 'edit positions',
        ]);

        $deptHead = Role::firstOrCreate(['name' => 'Department Head']);
        $deptHead->givePermissionTo([
            'view dashboard',
            'view applicants',
            'view interviews',
            'view performance reviews', 'create performance reviews',
            'view promotions', 'create promotions',
            'view departments', 'view positions',
        ]);

        $employee = Role::firstOrCreate(['name' => 'Employee']);
        $employee->givePermissionTo([
            'view dashboard',
        ]);
    }
}
