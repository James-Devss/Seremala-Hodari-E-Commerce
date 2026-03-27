<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        // Calculate real-time business statistics
        $stats = [
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'completed' => Order::where('status', 'completed')->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'users' => User::count(),
            'products' => Product::count(),
        ];

        // Fetch recent activity
        $recentOrders = Order::with('user')->latest()->take(10)->get();

        return view('admin.reports.index', compact('stats', 'recentOrders'));
    }
}