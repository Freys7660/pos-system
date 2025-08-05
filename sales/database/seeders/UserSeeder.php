<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('users')->insert([
//admin

        [
            'name'=>'admin',
            'username'=>'admin',
            'email'=>'admin@gmail.com',
            'password'=>Hash::make('111'),
            'role'=>'admin',
            'status'=>'active',
        ],
//customer
        [
            'name'=>'counselor',
            'username'=>'counselor',
            'email'=>'counselor@gmail.com',
            'password'=>Hash::make('111'),
            'role'=>'counselor',
            'status'=>'active',
        ],
  ]);
    }
}
