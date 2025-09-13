<?php

namespace App\Http\Controllers;

use App\Models\ProductVariants;
use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function detail($slug){
        $product = Product::where('slug', $slug)->first();
        $productVar =  ProductVariants::where('product_id', $product->id)->get();
        $data = [
            "product" => $product,
            "productvar" => $productVar
        ];
        return view('product.detail', $data);
    }
}
