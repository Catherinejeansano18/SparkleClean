<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        $search = $request->query('order_id');

        if ($search) {
            $order = DB::table('orders')->where('id', $search)->first();
        }

        return view('customer.dashboard', compact('order', 'search'));
    }
}