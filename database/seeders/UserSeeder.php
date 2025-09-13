<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Hash;
use Illuminate\Support\Facades\DB; 
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            [
                "name" => "Lê Quốc Cường",
                "email" => "cuong@gmail.com",
                "password" => Hash::make('123'),
                "role"=> "user"
            ],
            [
                "name" => "Hoàng Kha",
                "email" => "khane@gmail.com",
                "password" => Hash::make('123'),
                "role" => "admin"
            ],
            [
                "name" => "Minh Cường",
                "email" => "minhne@gmail.com",
                "password" => Hash::make('123'),
                "role" => "user"
            ]
        ]);
    }
}
