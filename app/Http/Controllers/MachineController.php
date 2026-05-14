<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    /**
     * Create a default machine set when table is empty.
     */
    private function ensureDefaultMachines(): void
    {
        if (Machine::count() > 0) {
            return;
        }

        for ($unit = 1; $unit <= 5; $unit++) {
            Machine::create([
                'name' => "Washer {$unit}",
                'status' => 'Available',
                'unit_id' => $unit,
            ]);

            Machine::create([
                'name' => "Dryer {$unit}",
                'status' => 'Available',
                'unit_id' => $unit,
            ]);
        }
    }

    /**
     * Display a listing of all machines.
     */
    public function index()
    {
        $this->ensureDefaultMachines();

        $machines = Machine::all();
        $stats = [
            'total' => $machines->count(),
            'available' => $machines->where('status', 'Available')->count(),
            'ongoing' => $machines->where('status', 'Ongoing')->count(),
            'pending' => $machines->where('status', 'Pending')->count(),
        ];

        return view('machines.index', compact('machines', 'stats'));
    }

    /**
     * Display a specific machine.
     */
    public function show(Machine $machine)
    {
        return view('machines.show', compact('machine'));
    }
}
