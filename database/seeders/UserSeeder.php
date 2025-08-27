<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username'     => 'Admin 1',
            'email'    => 'admin1@dapuroncake.com',
            'password' => Hash::make('password123'), // password terenkripsi
            'role'     => 'admin',
            'alamat'=>'ok',
        ]);

        User::create([
            'username'     => 'Admin 2',
            'email'    => 'admin2@dapuroncake.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
                        'alamat'=>'ok',

        ]);

        User::create([
            'username'     => 'Admin 3',
            'email'    => 'admin3@dapuroncake.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
                        'alamat'=>'ok',

        ]);
         User::create([
            'username'     => 'Costumer',
            'email'    => 'costumer@dapuroncake.com',
            'password' => Hash::make('password123'),
            'role'     => 'costumer',
                        'alamat'=>'ok',

        ]);
    }
}
