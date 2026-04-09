<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;
use App\Exports\ProductsExport;
use App\Exports\CustomersExport;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Calculate the Business Statistics
        $stats = [
            // Sum all orders that aren't cancelled or failed
            'revenue' => \App\Models\Order::whereNotIn('status', ['cancelled', 'failed'])->sum('total_amount'),
            
            // Count completed/delivered orders
            'completed' => \App\Models\Order::whereIn('status', ['completed', 'delivered'])->count(),
            
            // Count pending orders
            'pending' => \App\Models\Order::where('status', 'pending')->count(),
            
            // Count total registered customers (excluding the super admin)
            'users' => \App\Models\User::where('email', '!=', 'seremalahodariadmin@gmail.com')->count(),
        ];

        // 2. Fetch the 5 most recent transactions for the table
        $recentOrders = \App\Models\Order::with('user')->latest()->take(5)->get();

        // 3. Send the data to the view
        return view('admin.reports.index', compact('stats', 'recentOrders'));
    }

    public function exportOrders()
    {
        return Excel::download(new OrdersExport, 'Seremala_Orders_Report_' . date('Y-m-d') . '.xlsx');
    }

    public function exportProducts()
    {
        return Excel::download(new ProductsExport, 'Seremala_Inventory_Report_' . date('Y-m-d') . '.xlsx');
    }

    public function exportCustomers()
    {
        return Excel::download(new CustomersExport, 'Seremala_Customers_Report_' . date('Y-m-d') . '.xlsx');
    }
}