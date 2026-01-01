<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        // Get today's sales
        $today = Carbon::today();
        $todaysOrders = Order::with(['user', 'items.product'])
            ->whereDate('created_at', $today)
            ->get();

        $todayRevenue = $todaysOrders->sum('total');
        $todayOrderCount = $todaysOrders->count();

        // Get low stock products (stock <= 10)
        $lowStockProducts = Product::where('stock_quantity', '<=', 10)
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->get();

        // Get out of stock products
        $outOfStockProducts = Product::where('stock_quantity', 0)->get();

        return Inertia::render('Dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayOrderCount' => $todayOrderCount,
            'todaysOrders' => $todaysOrders,
            'lowStockProducts' => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
        ]);
    }
}
