<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Inventory;
use App\Models\Machine;
use App\Models\KioskOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');

        $stats = [
            'daily_revenue' => Order::whereDate('created_at', $today)->sum('total_price') ?? 0,
            'today_orders' => Order::whereDate('created_at', $today)->count(),
            'in_progress' => Order::whereIn('status', ['washing', 'drying'])->count(),
            'ready_pickup' => Order::where('status', 'ready')->where('updated_at', '>=', now()->subDay())->count(),
            'overdue' => Order::where('status', 'pending')->where('created_at', '<=', now()->subHours(2))->count(),
        ];

        // Active queue - oldest first
        $activeQueue = Order::whereNotIn('status', ['completed', 'cancelled'])
                           ->orderBy('created_at')
                           ->limit(20)
                           ->get();

        // Pending Kiosk Orders - from self-service kiosk
        $pendingKioskOrders = KioskOrder::where('status', 'Pending Approval')
                           ->orderBy('created_at')
                           ->get();

        // In Progress Kiosk Orders
        $activeKioskOrders = KioskOrder::where('status', 'In Progress')
                           ->orderBy('created_at')
                           ->get();

        // Low inventory
        $lowInventory = Inventory::where('stock_quantity', '<', 10)->orderBy('stock_quantity')->get();

$machines = Machine::byUnit()->with('currentOrder:id,customer_name,status')->get();

        $machineUnits = $machines->whereNotNull('unit_id')->groupBy('unit_id');

        // Build machine status per unit dynamically.
        $machineUnitsObject = [];
        $unitIds = $machineUnits->keys()->sort()->values();

        foreach ($unitIds as $unitId) {
            $unitMachines = $machineUnits->get($unitId, collect());
            $washer = $unitMachines->first(fn ($machine) => str_contains(strtolower($machine->name), 'washer'));
            $dryer = $unitMachines->first(fn ($machine) => str_contains(strtolower($machine->name), 'dryer'));
            $machineUnitsObject[$unitId] = [
                'washer' => [
                    'status' => $washer?->status ?? 'Pending',
                    'current_order_id' => $washer?->current_order_id,
                ],
                'dryer' => [
                    'status' => $dryer?->status ?? 'Pending',
                    'current_order_id' => $dryer?->current_order_id,
                ],
            ];
        }

        $machineUnitsArray = $unitIds
            ->map(fn ($unitId) => ['unit_id' => $unitId])
            ->values()
            ->all();

        return view('staff.dashboard', compact('stats', 'activeQueue', 'lowInventory', 'machines', 'machineUnits', 'machineUnitsArray', 'machineUnitsObject', 'pendingKioskOrders', 'activeKioskOrders'));
    }

    /**
     * Staff Orders page - with initial kiosk orders data
     */
    public function orders()
    {
        // Get pending kiosk orders for initial load
        $pendingKioskOrders = KioskOrder::where('status', 'Pending Approval')
            ->orderBy('created_at')
            ->get();

        // Get active kiosk orders for initial load
        $activeKioskOrders = KioskOrder::where('status', 'In Progress')
            ->orderBy('created_at')
            ->get();

        return view('staff.orders', compact('pendingKioskOrders', 'activeKioskOrders'));
    }
}

