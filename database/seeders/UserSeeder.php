<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create the user and assign the role
        $user = User::create([
            'first_name' => 'Chitimbwa',
            'last_name' => 'Banda',
            'other_name' => 'Timothy',
            'email' => 'chitimbwa7@gmail.com',
            'registration_number' => '596995/10/1',
            'phone' => '0764334231',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }
}
