<?php

namespace App\Models;

use Database\Seeders\ProductSeeder;
use Database\Seeders\ProductVariant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category(){
        //sản phẩm này thuộc về danh mục nào
        return $this->belongsTo(Category::class);
    }
    public function variants(){
        return $this->hasMany(ProductVariants::class);
    }

}
