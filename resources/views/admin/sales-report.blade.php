@extends('layouts.admin')
@section('title', 'Sales & Reports - SparkleClean Admin')

@section('page-title', 'Sales & Reports')

@section('content')
<div class="container-fluid">
    <!-- Date Range Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.sales-report.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date"
                           value="{{ $startDate }}" required>
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date"
                           value="{{ $endDate }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row g-4 mb-4">
        <!-- Kiosk Stats -->
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-gradient rounded-circle p-3">
                            <i class="fas fa-kiosk-solid fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-muted mb-1">Service Kiosk Orders</h5>
                            <h3 class="mb-0">{{ $kioskStats['count'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-gradient rounded-circle p-3">
                            <i class="fas fa-coins fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-muted mb-1">Kiosk Revenue</h5>
                            <h3 class="mb-0">₱ {{ number_format($kioskStats['total_revenue'], 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manual Stats -->
        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-gradient rounded-circle p-3">
                            <i class="fas fa-hand-holding fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-muted mb-1">Manual Orders</h5>
                            <h3 class="mb-0">{{ $manualStats['count'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-gradient rounded-circle p-3">
                            <i class="fas fa-money-bills fa-2x text-white"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="text-muted mb-1">Manual Revenue</h5>
                            <h3 class="mb-0">₱ {{ number_format($manualStats['total_revenue'], 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kiosk Orders Table -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-kiosk-solid"></i> Service Kiosk Orders
                <span class="badge bg-light text-dark float-end">{{ $kioskStats['count'] }} orders</span>
            </h5>
        </div>
        <div class="card-body">
            @if($kioskOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>Service Type</th>
                                <th>Weight</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kioskOrders as $order)
                                <tr>
                                    <td>
                                        <span class="badge bg-info">{{ $order->unique_id ?? 'N/A' }}</span>
                                    </td>
                                    <td>{{ $order->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $order->phone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($order->service_type ?? 'N/A') }}
                                        </span>
                                    </td>
                                    <td>{{ $order->actual_weight ?? '-' }} kg</td>
                                    <td class="fw-bold">₱ {{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                                @break
                                            @case('processing')
                                                <span class="badge bg-info">Processing</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Completed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <small>{{ $order->created_at->format('M d, Y H:i') }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle"></i> No kiosk orders found for the selected date range.
                </div>
            @endif
        </div>
    </div>

    <!-- Manual Orders Table -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-hand-holding"></i> Manual Orders
                <span class="badge bg-light text-dark float-end">{{ $manualStats['count'] }} orders</span>
            </h5>
        </div>
        <div class="card-body">
            @if($manualOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>Service Type</th>
                                <th>Weight</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Machine</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($manualOrders as $order)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">#{{ $order->id }}</span>
                                    </td>
                                    <td>{{ $order->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $order->phone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($order->service_type ?? 'N/A') }}
                                        </span>
                                    </td>
                                    <td>{{ $order->weight ?? '-' }} kg</td>
                                    <td class="fw-bold">₱ {{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                                @break
                                            @case('processing')
                                                <span class="badge bg-info">Processing</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Completed</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($order->machine)
                                            <span class="badge bg-light text-dark">{{ $order->machine->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $order->created_at->format('M d, Y H:i') }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle"></i> No manual orders found for the selected date range.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left: 4px solid #007bff;
    }
    .border-left-success {
        border-left: 4px solid #28a745;
    }
    .border-left-info {
        border-left: 4px solid #17a2b8;
    }
    .border-left-warning {
        border-left: 4px solid #ffc107;
    }
</style>
@endsection
