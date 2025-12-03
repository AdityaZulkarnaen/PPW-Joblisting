<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateUserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update user dengan email rizkiganteng@gmail.com menjadi admin
        $user = User::where('email', 'rizkiganteng@gmail.com')->first();
        
        if ($user) {
            $user->role = 'admin';
            $user->password = Hash::make('password123'); // Reset password juga
            $user->save();
            
            echo "User {$user->email} updated to admin role.\n";
        } else {
            echo "User not found. Creating new admin user...\n";
            
            // Jika user tidak ditemukan, buat user baru
            User::create([
                'name' => 'Admin Rizki',
                'email' => 'rizkiganteng@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]);
            
            echo "Admin user created successfully.\n";
        }
    }
}
