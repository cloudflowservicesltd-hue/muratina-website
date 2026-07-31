<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create or update admin user in the database
        User::firstOrCreate(
            ['email' => 'admin@muratina.com'],
            [
                'name' => 'Site Admin',
                'password' => Hash::make('Admin@Muratina123!'),
                'is_admin' => true,
            ]
        );

        // Optionally create a second non-admin user for testing
        if (User::where('email', 'user@muratina.com')->count() === 0) {
            User::create([
                'name' => 'Test User',
                'email' => 'user@muratina.com',
                'password' => Hash::make('User@Muratina123!'),
                'is_admin' => false,
            ]);
        }
    }
}