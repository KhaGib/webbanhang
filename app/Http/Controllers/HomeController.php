<?php

namespace App\Http\Controllers;

use App\Contracts\DemoServiceInterface;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(DemoServiceInterface $demoService){
        echo $demoService->getName();
        return;
    }
}
