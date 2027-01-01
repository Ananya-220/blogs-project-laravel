<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [

            // Posts
            'view all posts',
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',

            // Categories
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Users
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Roles
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',

            // Comments
            'view comments',
            'create comments',
            'edit comments',
            'delete comments',

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }

        // Create Roles
        $roles = ['Admin', 'Author', 'User'];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
            ]);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin']);

        $admin->givePermissionTo(Permission::all());

        $author = Role::firstOrCreate(['name' => 'Author']);

        $author->givePermissionTo(['view posts', 'create posts', 'edit posts', 'delete posts', 'view categories', 'view comments', 'create comments', 'edit comments', 'delete comments']);

        $user = Role::firstOrCreate(['name' => 'User']);

        $user->givePermissionTo(['view posts', 'view categories', 'create comments']);
    }
}
