<?php

namespace Modules\Acl\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Modules\Menu\Models\Menu;

class AclDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = ['manage users', 'manage roles', 'manage permissions', 'manage menus'];
        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'User', 'guard_name' => 'web']);

        // Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($superAdmin);

        // Menus
        $dashboard = Menu::firstOrCreate(['url' => '/admin'], [
            'title' => 'Dashboard',
            'icon' => 'fas fa-home', // Adjust icon class as needed
            'order' => 0,
            'is_active' => true
        ]);

        $acl = Menu::firstOrCreate(['title' => 'Access Control'], [
            'icon' => 'fas fa-users-cog',
            'order' => 10,
            'is_active' => true
        ]);

        Menu::firstOrCreate(['url' => '/admin/users'], [
            'title' => 'Users',
            'parent_id' => $acl->id,
            'permission_name' => 'manage users',
            'order' => 1,
            'is_active' => true
        ]);

        Menu::firstOrCreate(['url' => '/admin/roles'], [
            'title' => 'Roles',
            'parent_id' => $acl->id,
            'permission_name' => 'manage roles',
            'order' => 2,
            'is_active' => true
        ]);

        Menu::firstOrCreate(['url' => '/admin/permissions'], [
            'title' => 'Permissions',
            'parent_id' => $acl->id,
            'permission_name' => 'manage permissions',
            'order' => 3,
            'is_active' => true
        ]);

        Menu::firstOrCreate(['url' => '/admin/menus'], [
            'title' => 'Menu Management',
            'icon' => 'fas fa-list',
            'permission_name' => 'manage menus',
            'order' => 20,
            'is_active' => true
        ]);
    }
}
