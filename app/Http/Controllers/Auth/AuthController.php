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
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // This part actually creates the session
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate(); // Very important for security

        return redirect()->intended('dashboard');
    }

    // If it fails, send them back with an error
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
}
}