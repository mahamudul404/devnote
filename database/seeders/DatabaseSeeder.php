<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $authorRole = Role::firstOrCreate(['name' => 'Author']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123')
            ]
        );

        // Assign Admin Role
        $admin->assignRole($adminRole);

        // Optional: Create Sample Author
        $author = User::firstOrCreate(
            ['email' => 'author@gmail.com'],
            [
                'name' => 'Sample Author',
                'password' => Hash::make('password123')
            ]
        );

        $author->assignRole($authorRole);
    }
}
