@extends('layouts.app')

@section('content')
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Orders Dashboard</h4>
                <a href="/orders/create" class="btn btn-primary shadow-sm">+ New Order</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tracking ID</th>
                            <th>Customer</th>
                            <th>Weight</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><span class="fw-bold text-primary">{{ $order->tracking_number }}</span></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->weight_kg }} kg</td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ strtoupper($order->status) }}</span>
                                </td>
                                <td>
                                    <form action="/orders/{{ $order->id }}/complete" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    🎉 All caught up! No active orders to display.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
