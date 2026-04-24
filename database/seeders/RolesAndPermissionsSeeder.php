<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view-all-appointments',
            'view-own-appointments',
            'create-appointment',
            'cancel-appointment',
            'update-appointment',
            'manage-barbers',
            'manage-roles',
            'manage-permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Superadmin Role - Full access
        $superadmin = Role::firstOrCreate(
            ['name' => 'superadmin', 'guard_name' => 'web']
        );
        $superadmin->syncPermissions(Permission::all());

        // Admin (Barber) Role - Barber access
        $admin = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );
        $admin->syncPermissions([
            'view-own-appointments',
            'update-appointment',
        ]);

        // Customer Role - Customer access
        $customer = Role::firstOrCreate(
            ['name' => 'customer', 'guard_name' => 'web']
        );
        $customer->syncPermissions([
            'view-own-appointments',
            'create-appointment',
            'cancel-appointment',
        ]);
    }
}
