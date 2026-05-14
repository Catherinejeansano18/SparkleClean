<?php

namespace App\Http\Controllers; // This must be at the very top

use Illuminate\Http\Request;
use App\Models\Order;

class AuthController extends Controller // This name must match the filename
{
    // 1. Show the Login Page
    public function showLogin() {
        return view('auth.login');
    }

    // 2. Show the Register Page
    public function showRegister() {
        return view('auth.register');
    }

    // 3. UPDATED: Show the Dashboard with Data
    public function showDashboard() {
        // This pulls all orders from the database, newest first
        $orders = Order::latest()->get(); 
        
        // This sends the $orders variable to your dashboard.blade.php
        return view('dashboard', compact('orders'));
    }

    // 4. The "Save Order" Logic
    public function storeOrder(Request $request) {
        $request->validate([
            'customer_name' => 'required',
            'service_type' => 'required',
            'weight' => 'required|numeric',
            'pickup_date' => 'required|date',
            'payment_status' => 'required'
        ]);

        Order::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Laundry Order Saved Successfully!');
    }
}