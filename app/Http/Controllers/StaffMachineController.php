<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StaffMachineController extends Controller
{
    private function isWashAndDryService(?string $serviceType): bool
    {
        if (!$serviceType) {
            return false;
        }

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

    public function showMachine($id)
    {
        $machines = Machine::byUnit()->with('currentOrder:id,customer_name,status,total_price')->get();
        $unitMachines = $machines->where('unit_id', $id);
        if($unitMachines->isEmpty()) {
            return view('staff.machines.show', compact('unitMachines', 'id', 'washer', 'dryer', 'availableMachines'));
        }
        $washer = $unitMachines->firstWhere(fn ($m) => str_contains(strtolower($m->name), 'washer'));
        $dryer = $unitMachines->firstWhere(fn ($m) => str_contains(strtolower($m->name), 'dryer'));
        $machineUnitsArray = [
            ['unit_id' => 1],
            ['unit_id' => 2],
            ['unit_id' => 3],
        ];
        $availableMachines = Machine::whereNull('unit_id')->get();
        return view('staff.machines.show', compact('unitMachines', 'id', 'washer', 'dryer', 'machineUnitsArray', 'availableMachines'));
    }

    public function assignMachine($unitId)
    {
        $availableMachines = Machine::whereNull('unit_id')->get();
        if($availableMachines->isEmpty()) {
            return redirect()->back()->with('error', 'No unassigned machines available.');
        }
        return view('staff.machines.assign', compact('availableMachines', 'unitId'));
    }

    public function storeAssignMachine(Request $request, $unitId)
    {
        $request->validate([
            'machine_id' => 'required|exists:machines,id|unique:machines,unit_id,NULL,id,unit_id,' . $unitId,
        ]);

        Machine::find($request->machine_id)->update(['unit_id' => $unitId]);

        return redirect()->route('staff.machines.show', $unitId)->with('success', 'Machine assigned to unit ' . $unitId . '!');
    }

    public function startMachine(Request $request, Machine $machine)
    {
        $request->validate([
            'status' => 'required|in:Ongoing,Pending',
        ]);

        if ($machine->status !== 'Available') {
            return back()->with('error', 'Machine must be available to start.');
        }

        $machine->update(['status' => $request->status]);
        return back()->with('success', $machine->name . ' started as ' . $request->status);
    }

    public function completeMachine(Request $request, Machine $machine)
    {
        $machine->update(['status' => 'Available', 'current_order_id' => null]);
        return back()->with('success', $machine->name . ' marked complete and available.');
    }

    public function assign(Request $request, Order $order, Machine $machine)
    {
        $request->validate([
            'action' => 'required|in:assign,dry',
        ]);

        if ($machine->status !== 'Available') {
            return back()->with('error', 'Machine must be available.');
        }

        $nextStatus = $request->action === 'dry' ? 'Drying' : 'Washing';
        $isWashDry = $this->isWashAndDryService($order->service_type);
        $pairMachine = $isWashDry ? $this->findPairMachine($machine) : null;

        if ($isWashDry && (!$pairMachine || $pairMachine->status !== 'Available')) {
            return back()->with('error', 'Wash & Dry service requires both washer and dryer in the same unit to be available.');
        }

        DB::transaction(function () use ($order, $machine, $nextStatus, $isWashDry, $pairMachine) {
            $machine->update([
                'status' => 'Ongoing',
                'current_order_id' => $order->id,
            ]);

            if ($isWashDry && $pairMachine) {
                $pairMachine->update([
                    'status' => 'Ongoing',
                    'current_order_id' => $order->id,
                ]);
            }

            $order->update([
                'status' => $nextStatus,
                'machine_id' => $machine->id,
            ]);
        });

        $message = $isWashDry
            ? 'Order #' . $order->id . ' assigned to paired washer + dryer in Unit ' . ($machine->unit_id ?? '-') . '.'
            : 'Order #' . $order->id . ' assigned to ' . $machine->name . ' (' . $nextStatus . ')';

        return back()->with('success', $message);
    }
}

