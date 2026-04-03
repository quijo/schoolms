<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        $admin = User::firstOrCreate([
            'email' => 'admin@schoolms.test',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Principal
        $principal = User::firstOrCreate([
            'email' => 'principal@schoolms.test',
        ], [
            'name' => 'Principal User',
            'password' => Hash::make('password'),
        ]);
        $principal->assignRole('principal');

        // Registrar
        $registrar = User::firstOrCreate([
            'email' => 'registrar@schoolms.test',
        ], [
            'name' => 'Registrar User',
            'password' => Hash::make('password'),
        ]);
        $registrar->assignRole('registrar');

        // HR
        $hr = User::firstOrCreate([
            'email' => 'hr@schoolms.test',
        ], [
            'name' => 'HR User',
            'password' => Hash::make('password'),
        ]);
        $hr->assignRole('hr');

        // Teacher
        $teacher = User::firstOrCreate([
            'email' => 'teacher@schoolms.test',
        ], [
            'name' => 'Teacher User',
            'password' => Hash::make('password'),
            'is_adviser' => false, // default, can be adviser later
        ]);
        $teacher->assignRole('teacher');

        // Adviser
        $adviser = User::firstOrCreate([
            'email' => 'adviser@schoolms.test',
        ], [
            'name' => 'Adviser User',
            'password' => Hash::make('password'),
            'is_adviser' => true,
        ]);
        $adviser->assignRole('teacher'); // still teacher role, but flagged as adviser

        // Cashier
        $cashier = User::firstOrCreate([
            'email' => 'cashier@schoolms.test',
        ], [
            'name' => 'Cashier User',
            'password' => Hash::make('password'),
        ]);
        $cashier->assignRole('cashier');

        // Student
        $student = User::firstOrCreate([
            'email' => 'student@schoolms.test',
        ], [
            'name' => 'Student User',
            'password' => Hash::make('password'),
        ]);
        $student->assignRole('student');

        // Parent
        $parent = User::firstOrCreate([
            'email' => 'parent@schoolms.test',
        ], [
            'name' => 'Parent User',
            'password' => Hash::make('password'),
        ]);
        $parent->assignRole('parent');

        $this->command->info('Users seeded successfully!');
    }
}
