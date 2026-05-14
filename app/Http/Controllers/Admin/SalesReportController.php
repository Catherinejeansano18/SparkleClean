<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\KioskOrder;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        // Date range filters (default to current month)
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Kiosk Orders (Service Kiosk)
        $kioskOrders = KioskOrder::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Manual Orders
        $manualOrders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Summary Statistics
        $kioskStats = [
            'count' => $kioskOrders->count(),
            'total_revenue' => $kioskOrders->sum('total_price'),
            'by_status' => $kioskOrders->groupBy('status')->map->count(),
        ];

        $manualStats = [
            'count' => $manualOrders->count(),
            'total_revenue' => $manualOrders->sum('total_price'),
            'by_status' => $manualOrders->groupBy('status')->map->count(),
        ];

        return view('admin.sales-report', [
            'kioskOrders' => $kioskOrders,
            'manualOrders' => $manualOrders,
            'kioskStats' => $kioskStats,
            'manualStats' => $manualStats,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
