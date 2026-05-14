<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActiveOrdersController extends Controller
{
    private function releaseOrderMachines(Order $order): void
    {
        Machine::where('current_order_id', $order->id)->update([
            'status' => 'Available',
            'current_order_id' => null,
        ]);
    }

    private function isWashAndDryService(string $serviceType): bool
    {
        $normalized = strtolower($serviceType);

        return str_contains($normalized, 'wash') && str_contains($normalized, 'dry');
    }

    private function findPairMachine(Machine $machine): ?Machine
    {
        if (!$machine->unit_id) {
            return null;
        }

        $isWasher = str_contains(strtolower($machine->name), 'washer');
        $pairKeyword = $isWasher ? 'dryer' : 'washer';

        return Machine::where('unit_id', $machine->unit_id)
            ->where('id', '!=', $machine->id)
            ->where('name', 'like', '%' . $pairKeyword . '%')
            ->first();
    }

    public function index()
    {
        $activeOrders = Order::whereIn('status', ['pending', 'processing', 'ready'])
            ->orderBy('created_at', 'desc')
            ->get();

        $machines = Machine::select('id', 'name', 'status', 'unit_id')
            ->orderBy('unit_id')
            ->orderBy('name')
            ->get()
            ->map(function ($machine) {
                $statusText = $machine->status === 'Available' ? '🟢 Available' : '🔴 Busy';
                $class = $machine->status === 'Available' ? 'text-success' : 'text-danger';
                return [
                    'id' => $machine->id,
                    'name' => $machine->name . " ({$statusText})",
                    'class' => $class,
                    'disabled' => $machine->status !== 'Available'
                ];
            });

        // Machine Units for sidebar
        $machineUnitsArray = Machine::whereNotNull('unit_id')
            ->groupBy('unit_id')
            ->pluck('unit_id')
            ->map(fn($id) => ['unit_id' => $id])
            ->values()
            ->toArray();

        return view('staff.active-orders', compact('activeOrders', 'machines', 'machineUnitsArray'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'weight' => 'required|numeric|min:0.1',
            'service_type' => 'required|string|max:100',
            'machine_id' => 'required|exists:machines,id',
            'special_notes' => 'nullable|string'
        ]);

        $machine = Machine::findOrFail($validated['machine_id']);
        if ($machine->status !== 'Available') {
            return back()->withErrors(['machine_id' => 'Selected machine is not available.']);
        }

        $isWashDry = $this->isWashAndDryService($validated['service_type']);
        $pairMachine = $isWashDry ? $this->findPairMachine($machine) : null;

        if ($isWashDry && (!$pairMachine || $pairMachine->status !== 'Available')) {
            return back()->withErrors([
                'machine_id' => 'Wash & Dry service requires both washer and dryer in the same unit to be available.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $machine, $isWashDry, $pairMachine) {
            $order = Order::create([
                'customer_name' => $validated['customer_name'],
                'service_type' => $validated['service_type'],
                'total_price' => $validated['weight'] * 60,
                'notes' => $validated['phone_number'] ? "Phone: {$validated['phone_number']} | Notes: {$validated['special_notes']}" : ($validated['special_notes'] ?? null),
                'status' => 'pending',
                'machine_id' => $machine->id,
            ]);

            $machine->update([
                'status' => 'Ongoing',
                'current_order_id' => $order->id
            ]);

            if ($isWashDry && $pairMachine) {
                $pairMachine->update([
                    'status' => 'Ongoing',
                    'current_order_id' => $order->id,
                ]);
            }
        });

        $message = $isWashDry
            ? 'New order created and assigned to washer + dryer in the same unit.'
            : 'New order created and assigned!';

        return redirect()->route('active-orders.index')->with('success', $message);
    }

    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {
            $this->releaseOrderMachines($order);
            $order->delete();
        });

        return back()->with('success', 'Order cancelled and resources freed.');
    }

    public function moveToNext(Order $order)
    {
        $currentStatus = strtolower($order->status ?? 'pending');

        $nextStatus = match ($currentStatus) {
            'pending' => 'washing',
            'washing' => 'drying',
            'drying', 'processing' => 'ready',
            'ready' => 'paid',
            'paid' => 'picked_up',
            'picked_up' => 'completed',
            'completed' => 'completed',
            default => 'ready',
        };

        DB::transaction(function () use ($order, $nextStatus) {
            $order->update(['status' => $nextStatus]);

            if (in_array($nextStatus, ['ready', 'completed'], true)) {
                $this->releaseOrderMachines($order);
            }
        });

        return back()->with('success', "Order #{$order->id} moved to " . ucfirst($nextStatus) . '.');
    }

    public function markReady(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order->update(['status' => 'ready']);
            $this->releaseOrderMachines($order);
        });

        return back()->with('success', "Order #{$order->id} marked as Ready.");
    }

    public function markPaid(Order $order)
    {
        $order->update(['status' => 'paid']);

        return back()->with('success', "Order #{$order->id} marked as Paid.");
    }

    public function markPickedUp(Order $order)
    {
        $order->update(['status' => 'picked_up']);

        return back()->with('success', "Order #{$order->id} marked as Picked Up.");
    }

    public function markComplete(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order->update(['status' => 'completed']);
            $this->releaseOrderMachines($order);
        });

        return back()->with('success', "Order #{$order->id} marked as Completed.");
    }
}

