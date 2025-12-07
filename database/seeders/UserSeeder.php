<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Prince',
            'prenom' => 'Juan',
            'role' => 'admin',
            'addresse' => 'Ouagadougou',
            'telephone' => 67501316,
            'photo' => null,
            'email' => 'prince@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('princeboss'),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
