<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
                [
                    'name' => 'Ardi',
                    'email' => 'Ricoh@gmail.com',
                    'password' => Hash::make('Ricoh@gmail.com'),
                ],
            ];

            foreach ($users as $user) {
                User::updateOrCreate(
                    ['email' => $user['email']],
                    [
                        'name' => $user['name'],
                        'password' => $user['password'],
                    ]
                );
            }
    }
}