<?php

namespace App\Providers;

use App\Models\ProductVariants;
use Illuminate\Support\ServiceProvider;
use App\Models\Product;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $products = ProductVariants::where('quantity', '>', 0)->get();
        $totalQuantity = $products->sum('quantity');
        View::share('totalQuantity', $totalQuantity);
        View::share('products', $products);
    }
}
