<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/abc', [HomeController::class, 'home']);

// Route::get('/', [UserController::class, 'index']);
// Route::get('home', function () {
//     return 'Chào nè';
// });
Route::get('/thongtin', function () {
    return "khoa hoa lap trinh php";
});
Route::get('laptrinh/{monhoc}/{thoigian}', function ($monhoc, $thoigian) {
    return "khoa hoa lap trinh: $monhoc luc $thoigian";
});
Route::get('monan/{monan}', function ($monan = 'ga ran') {
    return $monan;
});
Route::get('thongtin/{hoten}/{sodienthoai}', function ($hoten, $sodienthoai) {
    return "Thon tin cua ban la: $hoten co so dient hoa: $sodienthoai";

})->where(['hoten' => '[a-zA-Z]+', 'sodienthoai' => '[0-9]{1,10}']);
Route::get('call-view', function () {
    $hoten = 'kha dep trai';
    return view('index', compact('hoten'));
});
Route::get('text', [UserController::class, 'text']);

Route::group(['prefix' => 'thucdon'], function () {
    Route::get('bunmamtom', function () {
        echo "day la trang bun mam tom ne";
    });
    Route::get('bunbo', function () {
        echo "day la trang bun bo";
    });
});
Route::get('/', [PageController::class, 'home']);
Route::get('/detail/{slug}', [ProductController::class, 'detail']);
Route::get('/login', [UserController::class, 'login']);
Route::post('/login', [UserController::class, 'subLogin']);
Route::get('/register', [UserController::class, 'register']);
Route::post('/subRegister', [UserController::class, 'subRegister']);


Route::resource('cart', CartController::class);

// Route::delete('/cart{id}', [CartController::class, 'destroy']);
Route::get('/checkout', [CheckoutController::class, 'checkout']);
Route::post('/logout', [UserController::class, 'logout']);
Route::get('/user', [PageController::class, 'user']);