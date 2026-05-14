<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Displays the initial tracking page or search results.
     */
    public function index(Request $request)
    {
        $order = null;
        $searchQuery = $request->input('order_id');

        // If the user provided an ID, try to find the order
        if ($searchQuery) {
            $order = Order::where('id', $searchQuery)->first();
        }

        return view('track-order', compact('order'));
    }

    /**
     * Shows the "Create New Order" form.
     */
    public function create()
    {
        return view('orders.create');
    }

    /**
     * Saves the order data to the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'contact_number' => 'required|string',
            'service_type' => 'required',
            'weight' => 'required|numeric',
        ]);

        Order::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Order created successfully!');
    }

    /**
     * Shows a specific order (Alternative detail view).
     */
    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('orders.show', compact('order'));
    }
}