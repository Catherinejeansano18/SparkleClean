@extends('layouts.admin')

@section('page-title', 'Orders - SparkleClean')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center">
                <i class="fas fa-inbox fa-2x text-primary me-3"></i>
                <div>
                    <h1 class="h3 mb-1 fw-bold">Orders Management</h1>
                    <p class="text-muted mb-0">{{ $pendingKioskOrders->count() + $activeKioskOrders->count() }} orders</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pending Orders -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-warning bg-opacity-10 border-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-hourglass-start text-warning me-2"></i>
                        <h6 class="mb-0 fw-semibold">Pending Orders ({{ $pendingKioskOrders->count() }})</h6>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($pendingKioskOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer Name</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingKioskOrders as $order)
                                    <tr>
                                        <td><span class="badge bg-warning text-dark">#{{ $order->id }}</span></td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->service_type ?? 'Standard' }}</td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-check-circle fa-3x mb-3 opacity-50"></i>
                            <p>No pending orders</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-success bg-opacity-10 border-0">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-spinner text-success me-2"></i>
                        <h6 class="mb-0 fw-semibold">In Progress ({{ $activeKioskOrders->count() }})</h6>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($activeKioskOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer Name</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeKioskOrders as $order)
                                    <tr>
                                        <td><span class="badge bg-success">#{{ $order->id }}</span></td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->service_type ?? 'Standard' }}</td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                            <p>No active orders</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
