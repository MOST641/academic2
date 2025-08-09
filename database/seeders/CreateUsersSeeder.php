<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CreateUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         
        
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@email.com',
                'type' => 1,
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Traner',
                'email' => 'traner@email.com',
                'type' => 2,
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'User',
                'email' => 'user@email.com',
                'type' => 0,
                'password' => Hash::make('12345678'),
            ],
        ];

        foreach ($users as $key => $user) {
            User::create($user);
        }
    }
}
