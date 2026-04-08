<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // KEEP THIS: This handles the list view
    public function index()
{
    // This only gets orders where status is NOT 'completed'
    $orders = Order::where('status', '!=', 'completed')->get();

    return view('orders.index', compact('orders'));
}

    // KEEP THIS: This handles saving the data
    public function store(Request $request)
    {
        $order = new Order();
        $order->customer_name = $request->customer_name;
        $order->tracking_number = 'SLC-' . rand(1000, 9999);
        $order->weight_kg = $request->weight_kg;
        $order->total_price = $request->weight_kg * 50; 
        $order->status = 'pending';
        $order->payment_status = 'unpaid';
        $order->save();

        // Let's change this return to redirect back to the list!
        return redirect('/orders')->with('success', 'Order Saved!');
    }
    public function complete($id)
{
    // Find the order by its ID
    $order = Order::find($id);
    
    // Change the status
    $order->status = 'completed';
    $order->save();

    // Go back to the dashboard
    return redirect('/orders')->with('success', 'Order marked as completed!');
}

}
