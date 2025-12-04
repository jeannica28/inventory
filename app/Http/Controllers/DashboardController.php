<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereRaw('quantity <= min_stock')->count();
        $totalValue = Product::sum(\DB::raw('quantity * price'));
        $recentOrders = Order::with('items.product')->latest()->take(5)->get();
        $recentMovements = StockMovement::with(['product', 'user'])->latest()->take(10)->get();
        
        return view('dashboard', compact(
            'totalProducts',
            'lowStockProducts',
            'totalValue',
            'recentOrders',
            'recentMovements'
        ));
    }
}