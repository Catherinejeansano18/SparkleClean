<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Inventory::orderBy('stock_quantity')->get();
        $consumables = $items->filter(fn($item) => !str_contains(strtolower($item->item_name), 'washer') && !str_contains(strtolower($item->item_name), 'dryer'));
        $hardware = $items->filter(fn($item) => str_contains(strtolower($item->item_name), 'washer') || str_contains(strtolower($item->item_name), 'dryer'));
        return view('inventory.index', compact('items', 'consumables', 'hardware'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'stock_quantity' => 'required|integer|min:0',
            'unit' => 'required|string',
        ]);

        Inventory::create([
            'item_name' => $request->item_name,
            'stock_quantity' => $request->stock_quantity,
            'unit' => $request->unit,
        ]);

        return redirect()->back()->with('success', 'Item added!');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return back()->with('success', 'Item deleted.');
    }
}

