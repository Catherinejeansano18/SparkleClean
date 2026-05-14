@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- KPI Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-currency-peso fs-4"></i>
                </div>
                <h3 class="fw-bold text-success mb-1">₱{{ number_format($stats['daily_revenue'] ?? 0, 2) }}</h3>
                <p class="text-muted mb-0">Daily Revenue</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-basket fs-4"></i>
                </div>
                <h3 class="fw-bold text-primary mb-1">{{ $stats['today_orders'] }}</h3>
                <p class="text-muted mb-0">Today's Orders</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-arrow-repeat fs-4"></i>
                </div>
                <h3 class="fw-bold text-warning mb-1">{{ $stats['in_progress'] }}</h3>
                <p class="text-muted mb-0">In Progress</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <h3 class="fw-bold text-success mb-1">{{ $stats['ready_pickup'] }}</h3>
                <p class="text-muted mb-0">Ready for Pickup</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
<!-- Kiosk Orders Section -->
    @if($pendingKioskOrders->count() > 0 || $activeKioskOrders->count() > 0)
    <div class="col-12" id="kioskOrdersSection">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-shop me-2 text-success"></i>Kiosk Orders (Self-Service)</h5>
            </div>
            <div class="card-body pt-3">
                @if($pendingKioskOrders->count() > 0)
                <h6 class="text-warning mb-3"><i class="bi bi-hourglass-split me-1"></i>Pending Approval ({{ $pendingKioskOrders->count() }})</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Add-ons</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingKioskOrders as $order)
                            <tr>
                                <td><span class="badge bg-success">#{{ $order->unique_id }}</span></td>
                                <td>
                                    <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td><span class="badge bg-primary rounded-pill">{{ $order->service_type }}</span></td>
                                <td>
                                    @if($order->addons)
                                        @foreach($order->addons as $addon => $qty)
                                            @if($qty > 0)
                                                <span class="badge bg-info-subtle text-info">{{ ucfirst($addon) }} x{{ $qty }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                <td><span class="badge bg-warning text-dark">Pending</span></td>
                                <td>
                                    <form action="{{ route('kiosk.orders.process', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="actual_weight" value="1">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check me-1"></i>Process
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                @if($activeKioskOrders->count() > 0)
                <h6 class="text-primary mb-3"><i class="bi bi-gear-wide-connected me-1"></i>In Progress ({{ $activeKioskOrders->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Add-ons</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeKioskOrders as $order)
                            <tr>
                                <td><span class="badge bg-success">#{{ $order->unique_id }}</span></td>
                                <td>
                                    <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td><span class="badge bg-primary rounded-pill">{{ $order->service_type }}</span></td>
                                <td>
                                    @if($order->addons)
                                        @foreach($order->addons as $addon => $qty)
                                            @if($qty > 0)
                                                <span class="badge bg-info-subtle text-info">{{ ucfirst($addon) }} x{{ $qty }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                <td><span class="badge bg-primary">In Progress</span></td>
                                <td>
                                    <form action="{{ route('kiosk.orders.complete', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="bi bi-check-all me-1"></i>Complete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

@if($pendingKioskOrders->count() == 0 && $activeKioskOrders->count() == 0)
                <div class="text-center py-4" id="kioskEmptyState">
                    <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                    <p class="text-muted mt-2">No kiosk orders</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

<script>
    const csrfToken = '{{ csrf_token() }}';

    // Auto-refresh Kiosk Orders section
    let knownPendingIds = [];
    let knownActiveIds = [];

    async function fetchKioskOrders() {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 5000);

        try {
            const [pendingRes, activeRes] = await Promise.all([
                fetch('/kiosk/orders/pending', { signal: controller.signal, credentials: 'include' }),
                fetch('/kiosk/orders/active', { signal: controller.signal, credentials: 'include' })
            ]);
            clearTimeout(timeoutId);

            const [pendingData, activeData] = await Promise.all([pendingRes.json(), activeRes.json()]);

            // Update section if orders exist
            const hasPending = pendingData.success && pendingData.orders.length > 0;
            const hasActive = activeData.success && activeData.orders.length > 0;

            if (hasPending || hasActive) {
                const kioskSection = document.getElementById('kioskOrdersSection');
                if (kioskSection) {
                    let html = '';

                    if (hasPending) {
                        html += '<h6 class="text-warning mb-3"><i class="bi bi-hourglass-split me-1"></i>Pending Approval (' + pendingData.orders.length + ')</h6>';
                        html += '<div class="table-responsive mb-4"><table class="table table-hover align-middle mb-0"><thead><tr><th>Order ID</th><th>Customer</th><th>Service</th><th>Total</th><th>Actions</th></tr></thead><tbody>';
                        pendingData.orders.forEach(order => {
                            html += '<tr><td><span class="badge bg-success">#' + order.unique_id + '</span></td>';
                            html += '<td><h6 class="mb-0 fw-semibold">' + order.customer_name + '</h6><small class="text-muted">' + order.phone + '</small></td>';
                            html += '<td><span class="badge bg-primary rounded-pill">' + order.service_type + '</span></td>';
                            html += '<td><strong>₱' + order.total_price + '</strong></td>';
                            html += '<td><button class="btn btn-success btn-sm" onclick="processKioskOrder(' + order.id + ')"><i class="bi bi-check me-1"></i>Process</button></td></tr>';
                        });
                        html += '</tbody></table></div>';
                    }

                    if (hasActive) {
                        html += '<h6 class="text-primary mb-3"><i class="bi bi-gear-wide-connected me-1"></i>In Progress (' + activeData.orders.length + ')</h6>';
                        html += '<div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Order ID</th><th>Customer</th><th>Service</th><th>Total</th><th>Actions</th></tr></thead><tbody>';
                        activeData.orders.forEach(order => {
                            html += '<tr><td><span class="badge bg-primary">#' + order.unique_id + '</span></td>';
                            html += '<td><h6 class="mb-0 fw-semibold">' + order.customer_name + '</h6><small class="text-muted">' + order.phone + '</small></td>';
                            html += '<td><span class="badge bg-primary rounded-pill">' + order.service_type + '</span></td>';
                            html += '<td><strong>₱' + order.total_price + '</strong></td>';
                            html += '<td><button class="btn btn-warning btn-sm" onclick="completeKioskOrder(' + order.id + ')"><i class="bi bi-check-all me-1"></i>Complete</button></td></tr>';
                        });
                        html += '</tbody></table></div>';
                    }

                    kioskSection.querySelector('.card-body').innerHTML = html;
                }
            } else {
                const emptyState = document.getElementById('kioskEmptyState');
                if (emptyState) {
                    emptyState.innerHTML = '<i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i><p class="text-muted mt-2">No new kiosk orders</p>';
                }
            }
        } catch (error) {
            console.log('Auto-refresh error:', error.name);
        }
    }

    async function processKioskOrder(orderId) {
        try {
            const response = await fetch('/kiosk/orders/' + orderId + '/process', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ actual_weight: 1 })
            });
            const data = await response.json();
            if (data.success) {
                fetchKioskOrders();
            } else {
                alert('Error processing order');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error processing order');
        }
    }

    async function completeKioskOrder(orderId) {
        try {
            const response = await fetch('/kiosk/orders/' + orderId + '/complete', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });
            const data = await response.json();
            if (data.success) {
                fetchKioskOrders();
            } else {
                alert('Error completing order');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error completing order');
        }
    }

    // Poll for new orders every 3 seconds
    setInterval(fetchKioskOrders, 3000);
    </script>

    <div class="col-md-8">
        <!-- Active Queue -->
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-list-task me-2 text-primary"></i>Active Queue</h5>
            </div>
            <div class="card-body pt-3">
                @if($activeQueue->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeQueue as $order)
                            <tr>
                                <td><span class="badge bg-light text-dark">#{{ $order->id }}</span></td>
                                <td>
                                    <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                    <small class="text-muted">{{ $order->phone ?? 'No phone' }}</small>
                                </td>
                                <td><span class="badge bg-primary rounded-pill">{{ $order->service_type }}</span></td>
                                <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                <td>
                                    @php
                                        $status = strtolower($order->status);
                                        $statusClass = match($status) {
                                            'pending' => 'bg-warning text-dark',
                                            'washing', 'drying', 'processing' => 'bg-info',
                                            'ready' => 'bg-primary',
                                            'paid' => 'bg-success',
                                            'picked_up' => 'bg-secondary',
                                            'completed' => 'bg-dark',
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill">
                                        {{ str_replace('_', ' ', ucfirst($order->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="bi bi-gear"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <form action="{{ route('active-orders.next', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-arrow-right me-2"></i>Move to Next
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('active-orders.ready', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-check me-2"></i>Mark Ready
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('active-orders.paid', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-cash me-2"></i>Mark Paid
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('active-orders.picked-up', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-person-check me-2"></i>Mark Picked Up
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('active-orders.complete', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-check2-circle me-2"></i>Mark Complete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <h5 class="text-muted mt-3">No Active Orders</h5>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Machine Units -->
        <div class="card border-0 rounded-15 mb-4">
            <div class="card-header bg-white border-bottom pb-2">
                <h6 class="mb-0 fw-semibold text-primary"><i class="bi bi-gear me-2"></i>Machine Units</h6>
            </div>
            <div class="card-body pt-3">
                @if(!empty($machineUnitsArray))
                    @foreach($machineUnitsArray as $unit)
                        @php
                            $unitId = $unit['unit_id'];
                            $unitData = $machineUnitsObject[$unitId] ?? null;
                            $washerStatus = strtolower($unitData['washer']['status'] ?? 'pending');
                            $dryerStatus = strtolower($unitData['dryer']['status'] ?? 'pending');
                            $busy = in_array($washerStatus, ['ongoing', 'washing', 'drying'], true) || in_array($dryerStatus, ['ongoing', 'washing', 'drying'], true);
                        @endphp
                        <a href="{{ route('staff.machines.show', $unitId) }}" class="text-decoration-none">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <h6 class="mb-0 text-dark">Unit {{ $unitId }}</h6>
                                    <small class="text-muted">Washer: {{ ucfirst($unitData['washer']['status'] ?? 'Pending') }} | Dryer: {{ ucfirst($unitData['dryer']['status'] ?? 'Pending') }}</small>
                                </div>
                                <span class="badge {{ $busy ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $busy ? 'Busy' : 'Ready' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-gear text-muted fs-4"></i>
                        <p class="text-muted mb-0 mt-2">No machines configured</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card border-0 rounded-15 mb-4">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 mx-auto" style="width: 70px; height: 70px;">
                    <i class="bi bi-plus-lg fs-4"></i>
                </div>
                <h5 class="fw-semibold mb-2">New Order</h5>
                <p class="text-muted mb-3">Create a new laundry order</p>
                <a href="{{ route('active-orders.index') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i>New Order
                </a>
            </div>
        </div>

        <!-- Low Inventory Alert -->
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-bottom pb-2">
                <h6 class="mb-0 fw-semibold text-warning"><i class="bi bi-exclamation-triangle me-2"></i>Low Inventory</h6>
            </div>
            <div class="card-body pt-3">
                @if($lowInventory->count() > 0)
                    @foreach($lowInventory as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <h6 class="mb-0">{{ $item->item_name }}</h6>
                            <small class="text-muted">{{ $item->stock_quantity }} {{ $item->unit }} left</small>
                        </div>
                        <span class="badge bg-warning text-dark">Low</span>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-check-circle text-success fs-4"></i>
                        <p class="text-success mb-0 mt-2">Stock levels good</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
