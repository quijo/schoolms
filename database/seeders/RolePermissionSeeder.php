<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',

            // ✅ Enrollment FIX
            'view enrollments',
            'create enrollments',
            'edit enrollments',
            'delete enrollments',
            
            'manage users',
            'manage roles',
            'manage students',
            'manage teachers',
            'manage subjects',
            'view enrollments',
            'manage fees',
            'manage grades',
            'view grades',
            'view own student info', // for parents
            'submit enrollment', // for students/parents
            'approve enrollment cashier', // for cashier
            'approve enrollment registrar', // for registrar
            'approve enrollment principal', // for principal
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
// Assign all permissions to admin
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());
        // Create Roles and assign permissions
        $roles = [
            'admin' => Permission::all(),
            'principal' => ['manage students', 'manage teachers', 'manage subjects', 'manage enrollments', 'approve enrollment principal'],
            'registrar' => ['manage students', 'manage enrollments', 'manage subjects', 'approve enrollment registrar'],
            'hr' => ['manage teachers', 'manage users'], //to manage teacher info and assign them to subjects
            'teacher' => ['manage subjects', 'manage students', 'view grades', 'manage grades'], //if is_adviser false manage grades else view grades only
            'adviser' => ['manage students', 'view grades'],
            'cashier' => ['manage fees', 'approve enrollment cashier'], //to approve student for enrollment base on balance
            'student' => ['submit enrollment', 'view own student info'],
            'parent' => ['submit enrollment', 'view own student info'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($perms);
        }

        $this->command->info('Roles & Permissions seeded successfully!');
    }
}

