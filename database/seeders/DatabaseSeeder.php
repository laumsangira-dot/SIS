<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::create(['name' => 'Admin']);
        $lecturerRole = Role::create(['name' => 'Lecturer']);
        $studentRole = Role::create(['name' => 'Student']);

        User::create([
            'name' => 'System Admin',
            'email' => 'admin@atc.edu',
            'password' => bcrypt('password'),
            'role_id' => $adminRole->id,
            'first_name' => 'System',
            'last_name' => 'Admin',
        ]);

        User::create([
            'name' => 'Lecturer User',
            'email' => 'lecturer@atc.edu',
            'password' => bcrypt('password'),
            'role_id' => $lecturerRole->id,
            'first_name' => 'Lecturer',
            'last_name' => 'User',
        ]);

        User::create([
            'name' => 'Student User',
            'email' => 'student@atc.edu',
            'password' => bcrypt('password'),
            'role_id' => $studentRole->id,
            'first_name' => 'Student',
            'last_name' => 'User',
        ]);
    }
}
