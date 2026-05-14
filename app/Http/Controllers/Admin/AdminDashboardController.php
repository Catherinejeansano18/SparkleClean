<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'daily_revenue' => Order::whereDate('created_at', today())->sum('total_price') ?? 0,
            'active_orders' => Order::where('status', '!=', 'completed')->count(),
'low_stock' => \App\Models\Inventory::where('stock_quantity', '<', 10)->count(),
            'new_customers' => Order::whereDate('created_at', today())->distinct('customer_name')->count('customer_name'),
        ];

        // Weekly trends
        $weeklyData = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('COALESCE(SUM(total_price), 0) as revenue')
        )->where('created_at', '>=', now()->subWeek())
         ->groupBy('date')
         ->orderBy('date')
         ->get();

        // Service pie
        $serviceData = Order::selectRaw('service_type, COUNT(*) as count')
            ->whereNotNull('service_type')
            ->groupBy('service_type')
            ->pluck('count', 'service_type');

        // Activity feed
        $activity = Order::select('id', 'customer_name', 'status', 'updated_at', 'created_at')
                        ->latest()
                        ->limit(5)
                        ->get();

        return view('admin.dashboard', compact('stats', 'weeklyData', 'serviceData', 'activity'));
    }
}
