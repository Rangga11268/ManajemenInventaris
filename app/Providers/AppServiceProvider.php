<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share low stock count with sidebar
        View::composer('layouts.sidebar', function ($view) {
            $lowStockCount = 0;
            if (auth()->check()) {
                try {
                    $lowStockCount = Product::whereColumn('quantity', '<=', 'min_stock')->count();
                } catch (\Exception $e) {
                    // Table may not exist yet during migrations
                }
            }
            $view->with('sidebarLowStockCount', $lowStockCount);
        });
    }
}
