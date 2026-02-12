<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'assign_roles',
            'edit_roles',

            'time_in',
            'time_out',
            'view_attendance',
            'approve_attendance',
            'view_payroll',
            'manage_payroll',
            'manage_users',
            'view_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $employee = Role::firstOrCreate(['name' => 'employee']);
        $station = Role::firstOrCreate(['name' => 'station']);

        $superAdmin->givePermissionto(Permission::all());

        $admin->givePermissionTo([
            'manage_users',
            'view_attendance',
            'manage_payroll',
            'view_reports',
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'edit_roles'
        ]);

        $manager->givePermissionTo([
            'view_attendance',
            'approve_attendance',
            'view_payroll',
            'view_users',
        ]);

        $employee->givePermissionTo([
            'time_in',
            'time_out',
            'view_attendance',
            'view_payroll',
        ]);

        $station->syncPermissions([
            'time_in',
            'time_out',
        ]);
    }
}
