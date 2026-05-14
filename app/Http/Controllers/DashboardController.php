<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // This line is very important!

class DashboardController extends Controller
{
    public function index() {
    $orders = Order::all(); // The variable is called $orders
    return view('dashboard', compact('orders')); // This must also say 'orders'
}
}