<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');

        $recentOrders = Order::with('buyer')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $users = User::where('role', '!=', 'admin')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.index', compact(
            'totalUsers', 'totalProducts', 'totalOrders', 'totalRevenue',
            'recentOrders', 'users'
        ));
    }

    public function toggleUser(int $id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->route('admin')->with('success', 'User status updated.');
    }
}
