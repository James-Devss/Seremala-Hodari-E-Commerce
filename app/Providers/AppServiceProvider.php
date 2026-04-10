<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL; // <-- 1. Added the URL tool here
use App\Models\Order;
use App\Models\Product;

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
        // 2. Force HTTPS links if we are NOT on our local computer (The Render Fix)
        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }

        // 3. YOUR EXISTING CODE: Share Admin Notifications globally across all views
        View::composer('*', function ($view) {
            if (Auth::check() && Auth::user()->email === 'admin@seremalahodari.com') {
                
                // Count orders that need processing
                $pendingOrders = Order::where('status', 'pending')->count();
                
                // Count products that are running low on stock (5 or less)
                $lowStock = Product::where('stock_quantity', '<=', 5)->count();

                // Calculate the total number to show on the red badge
                $totalNotifications = $pendingOrders + $lowStock;

                $view->with('adminNotifications', [
                    'total' => $totalNotifications,
                    'pending_orders' => $pendingOrders,
                    'low_stock' => $lowStock
                ]);
            }
        });
    }
}