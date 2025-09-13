<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class PageController extends Controller
{
    public function home(){
        $productList = Product::all();
        $data = [
            "productList" => $productList,
        ];
        return view('page.home', $data);
    }
}
