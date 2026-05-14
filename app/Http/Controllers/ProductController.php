<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        // Pull data from the products table
        $products = DB::table('products')->get();
        
        // Return your premium inventory view
        return view('inventory.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.create');
    }
}