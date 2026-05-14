<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KioskOrder;

class KioskController extends Controller
{
    /**
     * Display the kiosk interface (Step 1, 2, 3 all in one page)
     */
public function index()
    {
        return view('kiosk.index');
    }

    /**
     * Display the tracking page view
     */
    public function trackView()
    {
        return view('kiosk.track');
    }

    /**
     * Search/display order tracking (for traditional form submission)
     */
    public function trackSearch(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = null;

        if ($orderId) {
            $order = KioskOrder::where('unique_id', $orderId)->first();
        }

        return view('kiosk.track', compact('order'));
    }

    /**
     * Handle the kiosk order submission
     */
    public function submit(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'service_type' => 'required|in:Wash,Dry,Wash & Dry',
            'fabcon' => 'integer|min:0|max:10',
            'detergent' => 'integer|min:0|max:10',
            'bleach' => 'integer|min:0|max:10',
        ]);

        // Prepare addons array
        $addons = [];
        if ($request->fabcon > 0) {
            $addons['fabcon'] = $request->fabcon;
        }
        if ($request->detergent > 0) {
            $addons['detergent'] = $request->detergent;
        }
        if ($request->bleach > 0) {
            $addons['bleach'] = $request->bleach;
        }

        // Generate unique ID
        $uniqueId = KioskOrder::generateUniqueId();

        // Calculate total price
        $totalPrice = KioskOrder::calculatePrice($request->service_type, $addons);

        // Create the order
        $order = KioskOrder::create([
            'unique_id' => $uniqueId,
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'service_type' => $request->service_type,
            'addons' => $addons,
            'total_price' => $totalPrice,
            'status' => 'Pending Approval',
        ]);

// Return success with the order ID
        return view('kiosk.success', compact('order'));
    }

    /**
     * Get pending kiosk orders for real-time dashboard updates
     */
    public function getPendingOrders()
    {
        $orders = KioskOrder::where('status', 'Pending Approval')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'unique_id' => $order->unique_id,
                    'customer_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'service_type' => $order->service_type,
                    'addons' => $order->addons,
                    'total_price' => $order->total_price,
                    'created_at' => $order->created_at->toIso8601String(),
                ];
            }),
        ]);
    }

    /**
     * Process a kiosk order (move from Pending to In Progress)
     */
    public function processOrder(Request $request, $orderId)
    {
        $order = KioskOrder::findOrFail($orderId);

        $request->validate([
            'actual_weight' => 'required|numeric|min:0.1',
        ]);

        // Update order status and add actual weight
        $order->update([
            'status' => 'In Progress',
            'actual_weight' => $request->actual_weight,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order processed successfully',
                'order' => [
                    'id' => $order->id,
                    'unique_id' => $order->unique_id,
                    'status' => $order->status,
                ],
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Order approved and moved to In Progress.');
    }

    /**
     * Get active kiosk orders (In Progress)
     */
    public function getActiveOrders()
    {
        $orders = KioskOrder::where('status', 'In Progress')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'unique_id' => $order->unique_id,
                    'customer_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'service_type' => $order->service_type,
                    'addons' => $order->addons,
                    'total_price' => $order->total_price,
                    'actual_weight' => $order->actual_weight,
                    'status' => $order->status,
                    'created_at' => $order->created_at->toIso8601String(),
                ];
            }),
        ]);
    }

    /**
     * Mark order as complete (Ready for Pickup)
     */
    public function completeOrder(Request $request, $orderId)
    {
        $order = KioskOrder::findOrFail($orderId);

        $order->update([
            'status' => 'Ready for Pickup',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order marked as ready',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Order marked as ready for pickup.');
    }

    /**
     * Track order by unique ID (public)
     */
    public function track(Request $request)
    {
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return response()->json([
                'success' => false,
                'message' => 'Order ID required'
            ]);
        }

        $order = KioskOrder::where('unique_id', $orderId)->first();

        if ($order) {
            return response()->json([
                'success' => true,
                'order' => [
                    'id' => $order->id,
                    'unique_id' => $order->unique_id,
                    'customer_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'service_type' => $order->service_type,
                    'addons' => $order->addons,
                    'total_price' => $order->total_price,
                    'status' => $order->status,
                    'created_at' => $order->created_at->toIso8601String(),
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Order not found'
        ]);
    }

    /**
     * Display customer kiosk dashboard
     */
    public function dashboard(Request $request)
    {
        $orderId = $request->query('id');
        $order = null;

        if ($orderId) {
            $order = KioskOrder::where('unique_id', $orderId)->first();
        }

        return view('kiosk.dashboard', compact('order'));
    }

    /**
     * Display staff kiosk monitoring dashboard
     */
    public function staffMonitor()
    {
        // Get all kiosk orders grouped by status
        $allOrders = KioskOrder::orderBy('created_at', 'desc')->get();
        $pendingOrders = KioskOrder::where('status', 'Pending Approval')->orderBy('created_at', 'asc')->get();
        $processingOrders = KioskOrder::where('status', 'In Progress')->orderBy('created_at', 'asc')->get();
        $readyOrders = KioskOrder::where('status', 'Ready for Pickup')->orderBy('created_at', 'asc')->get();

        // Calculate statistics
        $stats = [
            'pending' => $pendingOrders->count(),
            'in_progress' => $processingOrders->count(),
            'ready' => $readyOrders->count(),
            'completed' => KioskOrder::where('status', 'Completed')->whereDate('created_at', today())->count(),
        ];

        return view('kiosk.staff-monitor', compact(
            'allOrders',
            'pendingOrders',
            'processingOrders',
            'readyOrders',
            'stats'
        ));
    }

    /**
     * Update order status to Ready for Pickup
     */
    public function markOrderReady(Request $request, $orderId)
    {
        $order = KioskOrder::findOrFail($orderId);

        $order->update([
            'status' => 'Ready for Pickup',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order marked as ready for pickup',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Order marked as ready for pickup.');
    }

    /**
     * Update order status to Completed
     */
    public function markOrderComplete(Request $request, $orderId)
    {
        $order = KioskOrder::findOrFail($orderId);

        $order->update([
            'status' => 'Completed',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order marked as completed',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Order marked as completed.');
    }
}
