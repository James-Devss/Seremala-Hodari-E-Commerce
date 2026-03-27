<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);
        
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') {
            abort(403, 'Unauthorized action.');
        }

        // Fetch the user and their orders (newest first)
        $user = User::with(['orders' => function($query) {
            $query->latest();
        }])->findOrFail($id);

        // Calculate total spend (excluding cancelled or failed orders)
        $totalSpend = $user->orders->whereNotIn('status', ['cancelled', 'failed'])->sum('total_amount');
        
        // Count total successful orders
        $totalOrders = $user->orders->whereNotIn('status', ['cancelled', 'failed'])->count();

        return view('admin.users.show', compact('user', 'totalSpend', 'totalOrders'));
    }

    public function destroy($id)
    {
        if (Auth::user()->email !== 'admin@seremalahodari.com') abort(403);

        $user = User::findOrFail($id);

        // Security check: Don't allow deleting the admin account!
        if ($user->email === 'admin@seremalahodari.com') {
            return back()->with('error', 'Action denied: Cannot delete the primary admin account.');
        }

        $user->delete();

        return back()->with('success', 'User account removed.');
    }
}