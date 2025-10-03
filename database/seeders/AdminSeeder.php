<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::firstOrCreate([
            'email' => 'superadmin@gmail.com',
        ], [
            'name' => 'Super Admin',
            'role' => 'super_admin',
            'password' => Hash::make('123456789'),
        ]);
        $superAdmin->assignRole('super_admin'); // Assign role

        // Create Admin
        $admin = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Admin',
            'role' => 'admin',
            'password' => Hash::make('123456789'),
        ]);
        $admin->assignRole('admin'); // Assign role

        // Create Normal User (Optional)
        $user = User::firstOrCreate([
            'email' => 'user@gmail.com',
        ], [
            'name' => 'User',
            'role' => 'user',
            'password' => Hash::make('123456789'),

        ]);
        $user->assignRole('user'); // Assign role (if you create a user role later)
    }
}
