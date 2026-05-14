<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display the customer dashboard/tracking page.
     */
    public function index(Request $request)
    {
        // Get the order_id from the URL (e.g., ?order_id=1)
        $search = $request->query('order_id');
        $order = null;

        if ($search) {
            // Find the order in the database
            $order = DB::table('orders')->where('id', $search)->first();
        }

        // Return the view and pass the data
        return view('customer.dashboard', compact('order', 'search'));
    }
}