<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            [
                "name"=>"Áo thun tay dài",
                "image"=>"cat_1.jpg",
                "parent_id"=> null,
            ],
             [
                "name"=>"Giày nike ",
                "image"=>"cat_2.jpg",
                "parent_id"=> 1,
            ],
             [
                "name"=>"Quần jean",
                "image"=>"cat_3.jpg",
                "parent_id"=> 1,
            ],
             [
                "name"=>"Áo thun tay ngắn",
                "image"=>"cat_1.jpg",
                "parent_id"=> 3,
            ],
        ]);
    }
}
