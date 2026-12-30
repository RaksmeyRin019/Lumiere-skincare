<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Lumiere Admin', 'email' => 'admin@lumiere.test'],
            ['name' => 'Dara Customer', 'email' => 'customer@lumiere.test'],
            ['name' => 'Sokha Customer', 'email' => 'sokha@lumiere.test'],
            ['name' => 'Malis Customer', 'email' => 'malis@lumiere.test'],
            ['name' => 'Rina Customer', 'email' => 'rina@lumiere.test'],
        ];

        foreach ($users as $user) {
            $exists = DB::table('users')->where('email', $user['email'])->exists();

            if (!$exists) {
                DB::table('users')->insert([
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
