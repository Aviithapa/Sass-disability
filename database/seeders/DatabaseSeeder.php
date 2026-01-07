<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = [
            'roles' => [
                'view_roles',
                'add_roles',
                'edit_roles',
                'delete_roles',
            ],
            'users' => [
                'view_users',
                'add_users',
                'edit_users',
                'delete_users',
                'show_users',
                'suspend_users',
            ],
            'customers' => [
                'view_customers',
                'add_customers',
                'edit_customers',
                'delete_customers',
                'suspend_customers',
            ],
            'applicants' => [
                'view_disable_applicants',
                'add_disable_applicants',
                'edit_disable_applicants',
                'delete_disable_applicants',
                'print_disable_applicants',
                'approve_disable_applicants',
            ],
            'type' => [
                'view_disable_type',
                'add_disable_type',
                'edit_disable_type',
                'delete_disable_type',
            ],
            'group' => [
                'view_disable_group',
                'add_disable_group',
                'edit_disable_group',
                'delete_disable_group',
            ],
            'provinces' => [
                'view_provinces',
                'add_provinces',
                'edit_provinces',
                'delete_provinces',
            ],
            'districts' => [
                'view_districts',
                'add_districts',
                'edit_districts',
                'delete_districts',
            ],
            'municipalities' => [
                'view_municipalities',
                'add_municipalities',
                'edit_municipalities',
                'delete_municipalities',
            ],
            'wards' => [
                'view_wards',
                'add_wards',
                'edit_wards',
                'delete_wards',
            ]
        ];

        $permissions = Arr::collapse($permissions);

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $roles = [
            'Super Admin',
            'Admin',
            'User',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role, 'guard_name' => 'web'],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $admin = User::firstOrCreate(
            ['email' => 'super-admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'status' => 'active'
            ]
        );

        if (! $admin->hasRole('Super Admin')) {
            $admin->assignRole('Super Admin');
        }

        $this->call(NepalAdminSeeder::class);
    }
}
