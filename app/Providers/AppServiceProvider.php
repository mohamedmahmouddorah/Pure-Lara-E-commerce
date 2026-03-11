<?php

namespace App\Providers;

use App\Helpers\CartHelper;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share cart count with all views
        View::composer('*', function ($view) {
            $view->with('cartCount', CartHelper::getCartCount());
        });
    }
}
