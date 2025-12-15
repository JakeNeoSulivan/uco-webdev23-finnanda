<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized. Admin access only.');
            }
            return $next($request);
        }]);
    }

    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        $recent_orders = Order::with('user', 'items')->latest()->take(5)->get();
        $low_stock = Product::where('stock', '<', 10)->orderBy('stock')->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'low_stock'));
    }

    public function orders()
    {
        $orders = Order::with('items.product', 'user')->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function products()
    {
        $products = Product::with('category')->paginate(15);
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }
}
