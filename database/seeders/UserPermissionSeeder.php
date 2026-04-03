<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions for user management
        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }


        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Assign all user management permissions to admin role
        $adminRole->givePermissionTo($permissions);

        echo "✓ User permissions and roles seeded successfully!\n";
    }
}
