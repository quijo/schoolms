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
            'manage users',
            'manage roles',
            'manage students',
            'manage teachers',
            'manage subjects',
            'manage enrollments',
            'manage fees',
            'manage grades',
            'view grades',
            'view own student info', // for parents
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and assign permissions
        $roles = [
            'admin' => Permission::all(),
            'principal' => ['manage students', 'manage teachers', 'manage subjects', 'manage enrollments'], //accepts qualifide student base on requirements
            'registrar' => ['manage students', 'manage enrollments', 'manage subjects'], //to collect student info and enroll them to subjects
            'hr' => ['manage teachers', 'manage users'], //to manage teacher info and assign them to subjects
            'teacher' => ['manage subjects', 'manage students', 'view grades', 'manage grades'], //if is_adviser false manage grades else view grades only
            'adviser' => ['manage students', 'view grades'],
            'cashier' => ['manage fees'], //to approve student for enrollment base on balance
            'student' => ['view grades'],
            'parent' => ['view own student info'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($perms);
        }

        $this->command->info('Roles & Permissions seeded successfully!');
    }
    }

