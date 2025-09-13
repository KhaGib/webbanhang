<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
   public function run()
{
    DB::table('products')->insert([
        [
            'category_id' => 1,
            'image' => 'product-1.jpg',
            'name' => 'Áo thun trơn nam',
            'price' => 150000,
            'sale_price' => null,
            'slug' => 'ao-thun-tron-nam'
        ],
        [
            'category_id' => 1,
            'image' => 'product-2.jpg',
            'name' => 'Áo sơ mi trắng tay dài',
            'price' => 220000,
            'sale_price' => 199000,
            'slug' => 'ao-so-mi-trang-tay-dai'
        ],
        [
            'category_id' => 2,
            'image' => 'product-3.jpg',
            'name' => 'Quần jean nam xanh đậm',
            'price' => 350000,
            'sale_price' => 320000,
            'slug' => 'quan-jean-nam-xanh-dam'
        ],
        [
            'category_id' => 2,
            'image' => 'product-4.jpg',
            'name' => 'Quần kaki nâu ống đứng',
            'price' => 290000,
            'sale_price' => null,
            'slug' => 'quan-kaki-nau-ong-dung'
        ]
    ]);
}

}
