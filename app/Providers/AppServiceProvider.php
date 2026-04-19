<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache; // <-- Added Cache tool
use Illuminate\Support\Facades\Schema; // <-- Added Schema tool
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting; // <-- Added your Setting model

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 1. Force HTTPS links on production
        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }

        // 2. BROADCAST SYSTEM CURRENCY GLOBALLY
        // We use a try/catch here so your site doesn't crash if you ever rebuild the database
        try {
            if (Schema::hasTable('settings')) {
                // Memorize the currency for 24 hours to make the website lightning fast
                $systemCurrency = Cache::remember('system_currency', 86400, function () {
                    $setting = Setting::where('key', 'currency')->first();
                    return $setting ? $setting->value : 'Ksh'; // Default to Ksh
                });
                
                // Share it with every single view on the website
                View::share('systemCurrency', $systemCurrency);
            } else {
                View::share('systemCurrency', 'Ksh');
            }
        } catch (\Exception $e) {
            View::share('systemCurrency', 'Ksh');
        }

        // 3. Admin Notifications (Your existing code)
        View::composer('*', function ($view) {
            if (Auth::check() && Auth::user()->email === 'seremalahodariadmin@gmail.com') {
                
                $pendingOrders = Order::where('status', 'pending')->count();
                $lowStock = Product::where('stock_quantity', '<=', 5)->count();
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