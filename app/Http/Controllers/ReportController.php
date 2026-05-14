<?php

namespace App\Http\Controllers;

use App\Models\Product;
// If you don't have an Order model yet, we will use DB queries to avoid errors
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Calculate Total Revenue from the orders table
        // We use ?? 0 to make sure it doesn't crash if the table is empty
        $totalRevenue = DB::table('orders')->sum('total_price') ?? 0;

        // 2. Count Total Orders
        $totalOrders = DB::table('orders')->count();

        // 3. Count Low Stock Items (less than 5) from your Product model
$lowStockCount = \App\Models\Inventory::where('stock_quantity', '<', 10)->count();

        // 4. Get the 10 most recent orders to show in the table
        $recentOrders = DB::table('orders')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('reports.index', compact(
            'totalRevenue',
            'totalOrders',
            'lowStockCount',
            'recentOrders'
        ));
    }
}
