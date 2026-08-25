<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Permission naming convention: "module.action"
     * The module prefix (before the dot) is used to group checkboxes
     * on the role permission-assign page. Add new modules here as
     * new admin panel sections are built.
     */
    protected array $modules = [
        'dashboard' => ['view'],
        'roles' => ['manage'],       // create/edit role + assign permissions
        'users' => ['manage'],       // employee/admin user CRUD
        'rooms' => ['view', 'create', 'edit', 'delete'],
        'room_categories' => ['view', 'create', 'edit', 'delete'],
        'bookings' => ['view', 'create', 'edit', 'cancel'],
        'guests' => ['view', 'edit'],
        'cms' => ['view', 'edit'],       // pages, banners, menus
        'payments' => ['view', 'refund'],
        'offers' => ['view', 'create', 'edit', 'delete'],
        'reviews' => ['view', 'approve', 'delete'],
        'reports' => ['view', 'export'],
        'settings' => ['view', 'edit'],
    ];

    public function run(): void
    {
        $allPermissionNames = [];

        foreach ($this->modules as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$module}.{$action}";
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
                $allPermissionNames[] = $name;
            }
        }

        // Super Admin — full access
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($allPermissionNames);

        // Manager — operational modules
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'dashboard.view',
            'rooms.view', 'rooms.create', 'rooms.edit',
            'room_categories.view', 'room_categories.create', 'room_categories.edit',
            'bookings.view', 'bookings.create', 'bookings.edit',
            'guests.view', 'guests.edit',
            'reports.view',
        ]);

        // Receptionist — front-desk/booking only
        $receptionist = Role::firstOrCreate(['name' => 'receptionist', 'guard_name' => 'web']);
        $receptionist->syncPermissions([
            'dashboard.view',
            'bookings.view', 'bookings.create', 'bookings.edit',
            'guests.view',
        ]);

        // Default super-admin login (change password after first login)
        $superAdmin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@hotel.test'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'user_type' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['admin']);
    }
}
