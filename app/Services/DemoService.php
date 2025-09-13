<?php
namespace App\Services;

use App\Contracts\DemoServiceInterface;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class DemoService implements DemoServiceInterface
{
    public function getName(){
        return "DemoService ong Kha";
    }
}
