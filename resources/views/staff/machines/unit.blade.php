@extends('layouts.admin')

@section('page-title', 'Machine Unit {{ $unit }} - SparkleClean')

@section('content')
<div class="bg-light p-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-2 mb-4">
            <li class="breadcrumb-item"><a href="/staff/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/staff/machines">Machines</a></li>
            <li class="breadcrumb-item active" aria-current="page">Unit {{ $unit }}</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-4" style="color: #0d6efd;">Machine Unit {{ $unit }}</h2>
    <hr class="my-4">

    <div class="card border-0 shadow-sm bg-white">
        <div class="row g-4 p-4">
</xai:function_call >

<xai:function_call name="edit_file">
<parameter name="path">c:/laragon/www/sparkleclean/resources/views/staff/machines/unit.blade.php
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom pb-3 py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-tint me-2 text-primary"></i>Washer {{ $unit }}
                </h5>
            </div>
            @foreach($unitMachines as $machine)
                @if(str_contains($machine->name, 'Washer'))
                    <div class="card-body py-4 px-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 py-3">
                            <h6 class="mb-0 fw-semibold">{{ $machine->name }}</h6>
                            <span class="badge bg-{{ $machine->status == 'Available' ? 'success' : ($machine->status == 'Ongoing' ? 'primary' : 'warning') }} text-white px-4 py-3 rounded-3 fs-5 fw-bold">
                                {{ $machine->status }}
                            </span>
                        </div>
                        @if($machine->currentOrder)
                            <div class="alert alert-info border-0 shadow-sm rounded-3 p-3">
                                <small class="text-muted">
                                    <i class="fas fa-shopping-basket me-2"></i>Order #{{ $machine->currentOrder->id }}<br>
                                    {{ $machine->currentOrder->customer_name }} - {{ $machine->currentOrder->weight }}kg
                                </small>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-4x text-success mb-3 opacity-75"></i>
                                <p class="text-muted fs-5 fw-semibold">Ready for assignment</p>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom pb-3 py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-wind me-2 text-warning"></i>Dryer {{ $unit }}
                </h5>
            </div>
            @foreach($unitMachines as $machine)
                @if(str_contains($machine->name, 'Dryer'))
                    <div class="card-body py-4 px-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 py-3">
                            <h6 class="mb-0 fw-semibold">{{ $machine->name }}</h6>
                            <span class="badge bg-{{ $machine->status == 'Available' ? 'success' : ($machine->status == 'Ongoing' ? 'primary' : 'warning') }} text-white px-4 py-3 rounded-3 fs-5 fw-bold">
                                {{ $machine->status }}
                            </span>
                        </div>
                        @if($machine->currentOrder)
                            <div class="alert alert-info border-0 shadow-sm rounded-3 p-3">
                                <small class="text-muted">
                                    <i class="fas fa-shopping-basket me-2"></i>Order #{{ $machine->currentOrder->id }}<br>
                                    {{ $machine->currentOrder->customer_name }} - {{ $machine->currentOrder->weight }}kg
                                </small>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-4x text-success mb-3 opacity-75"></i>
                                <p class="text-muted fs-5 fw-semibold">Ready for assignment</p>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="fas fa-tasks me-2 text-primary"></i>Pending Orders Ready for Assignment</h6>
            </div>
            <div class="card-body p-0">
                @php $pendingOrders = App\Models\Order::where('status', 'pending')->take(5)->get(); @endphp
                @forelse($pendingOrders as $order)
                    <table class="table table-hover mb-0">
                        <tbody>
                            <tr class="py-4 align-middle">
                                <td class="py-4">
                                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill">#{{ $order->id }}</span>
                                </td>
                                <td class="py-4">
                                    <h6 class="mb-1 fw-semibold">{{ $order->customer_name }}</h6>
                                    <small class="text-muted">{{ $order->service_type ?? 'Standard Laundry' }} - {{ $order->weight ?? 0 }}kg</small>
                                </td>
                                <td class="py-4">
                                    <div class="dropdown">
                                        <button class="btn btn-primary rounded-pill px-4 py-2 dropdown-toggle btn-sm fw-semibold" data-bs-toggle="dropdown">
                                            <i class="fas fa-plus me-1"></i>Assign
                                        </button>
                                        <ul class="dropdown-menu">
                                            @foreach($unitMachines as $machine)
                                                @if($machine->status == 'Available')
                                                    <li>
                                                        <form action="{{ route('staff.machines.assign', [$order, $machine]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" name="action" value="assign" class="dropdown-item fw-semibold px-3 py-2">
                                                                <i class="fas fa-microchip me-2 text-success"></i>{{ $machine->name }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @empty
                    <div class="text-center py-5 bg-light rounded-3">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <p class="text-muted fs-5 fw-semibold">No pending orders</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    </div>
</div>
    </div>
</div>
@endsection
