@extends('layouts.admin')
@section('title', 'Kiosk Monitor - SparkleClean')

@section('page-title', 'Kiosk Activity Monitor')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-15" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-15" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-warning text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
                <h3 class="fw-bold text-warning mb-1">{{ $stats['pending'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Pending Approval</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-arrow-repeat fs-4"></i>
                </div>
                <h3 class="fw-bold text-primary mb-1">{{ $stats['in_progress'] ?? 0 }}</h3>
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
                <h3 class="fw-bold text-success mb-1">{{ $stats['ready'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Ready for Pickup</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 rounded-15 h-100">
            <div class="card-body text-center p-4">
                <div class="avatar d-flex align-items-center justify-content-center bg-info text-white rounded-circle mb-3 mx-auto" style="width: 60px; height: 60px;">
                    <i class="bi bi-bag-check fs-4"></i>
                </div>
                <h3 class="fw-bold text-info mb-1">{{ $stats['completed'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Completed Today</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-15">
            <div class="card-body">
                <ul class="nav nav-pills gap-2" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="#all-orders" class="nav-link active rounded-pill" id="all-tab" data-bs-toggle="tab" role="tab" aria-controls="all-orders" aria-selected="true">
                            <i class="bi bi-list me-2"></i>All Orders
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#pending-orders" class="nav-link rounded-pill" id="pending-tab" data-bs-toggle="tab" role="tab" aria-controls="pending-orders" aria-selected="false">
                            <i class="bi bi-hourglass-split me-2"></i>Pending
                            <span class="badge bg-warning ms-2">{{ $stats['pending'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#processing-orders" class="nav-link rounded-pill" id="processing-tab" data-bs-toggle="tab" role="tab" aria-controls="processing-orders" aria-selected="false">
                            <i class="bi bi-arrow-repeat me-2"></i>Processing
                            <span class="badge bg-primary ms-2">{{ $stats['in_progress'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#ready-orders" class="nav-link rounded-pill" id="ready-tab" data-bs-toggle="tab" role="tab" aria-controls="ready-orders" aria-selected="false">
                            <i class="bi bi-check-circle me-2"></i>Ready
                            <span class="badge bg-success ms-2">{{ $stats['ready'] ?? 0 }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Tab Content -->
<div class="tab-content">
    <!-- All Orders -->
    <div class="tab-pane fade show active" id="all-orders" role="tabpanel">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-list me-2 text-primary"></i>All Kiosk Orders
                </h5>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Add-ons</th>
                                <th>Weight</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allOrders as $order)
                            <tr>
                                <td>
                                    <span class="badge bg-primary rounded-pill">{{ $order->unique_id }}</span>
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                    <small class="text-muted">{{ $order->phone }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">{{ $order->service_type }}</span>
                                </td>
                                <td>
                                    @if($order->addons && count($order->addons) > 0)
                                        <div class="small">
                                            @foreach($order->addons as $addon => $qty)
                                                <span class="badge bg-light text-dark me-1">{{ ucfirst($addon) }} x{{ $qty }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->actual_weight)
                                        <strong>{{ $order->actual_weight }} kg</strong>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <strong class="text-success">₱{{ number_format($order->total_price, 2) }}</strong>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($order->status) {
                                            'Pending Approval' => 'warning',
                                            'In Progress' => 'primary',
                                            'Ready for Pickup' => 'success',
                                            'Completed' => 'info',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ $order->status }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                        <i class="bi bi-eye me-1"></i>View
                                    </button>
                                </td>
                            </tr>

                            <!-- Order Detail Modal -->
                            <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 rounded-15">
                                        <div class="modal-header bg-light border-0">
                                            <h5 class="modal-title fw-bold">
                                                Order #{{ $order->unique_id }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <h6 class="fw-semibold text-muted mb-2">Customer Information</h6>
                                                    <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                                                    <p class="mb-0"><strong>Phone:</strong> {{ $order->phone }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="fw-semibold text-muted mb-2">Order Status</h6>
                                                    <span class="badge bg-{{ $statusClass }} fs-6">{{ $order->status }}</span>
                                                    <p class="mt-2 mb-0"><small class="text-muted">{{ $order->created_at->format('M d, Y • h:i A') }}</small></p>
                                                </div>
                                            </div>

                                            <hr>

                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <h6 class="fw-semibold text-muted mb-2">Service Details</h6>
                                                    <p class="mb-1"><strong>Service:</strong> {{ $order->service_type }}</p>
                                                    <p class="mb-1"><strong>Weight:</strong> {{ $order->actual_weight ?? '—' }} kg</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="fw-semibold text-muted mb-2">Pricing</h6>
                                                    <p class="mb-0"><strong class="text-success fs-5">₱{{ number_format($order->total_price, 2) }}</strong></p>
                                                </div>
                                            </div>

                                            @if($order->addons && count($order->addons) > 0)
                                                <hr>
                                                <h6 class="fw-semibold text-muted mb-2">Add-ons</h6>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    @foreach($order->addons as $addon => $qty)
                                                        <span class="badge bg-primary">{{ ucfirst($addon) }} x{{ $qty }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">No kiosk orders yet</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="tab-pane fade" id="pending-orders" role="tabpanel">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-hourglass-split me-2 text-warning"></i>Pending Approval
                </h5>
            </div>
            <div class="card-body pt-0">
                @if($pendingOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Total</th>
                                    <th>Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingOrders as $order)
                                <tr>
                                    <td><span class="badge bg-warning">{{ $order->unique_id }}</span></td>
                                    <td>
                                        <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                        <small class="text-muted">{{ $order->phone }}</small>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info">{{ $order->service_type }}</span></td>
                                    <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                    <td><small class="text-muted">{{ $order->created_at->format('h:i A') }}</small></td>
                                    <td>
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $order->id }}">
                                            <i class="bi bi-check-circle me-1"></i>Approve
                                        </button>
                                    </td>
                                </tr>

                                <!-- Approve Modal -->
                                <div class="modal fade" id="approveModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 rounded-15">
                                            <div class="modal-header bg-success text-white border-0">
                                                <h5 class="modal-title fw-bold">Approve Order</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('kiosk.orders.process', $order->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <p class="text-muted mb-3">Enter the actual weight of the laundry to process this order.</p>
                                                    <div class="mb-3">
                                                        <label for="weight{{ $order->id }}" class="form-label fw-semibold">Weight (kg)</label>
                                                        <input type="number" step="0.1" min="0.1" class="form-control rounded-10" id="weight{{ $order->id }}" name="actual_weight" placeholder="e.g., 2.5" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success rounded-pill">
                                                        <i class="bi bi-check-circle me-2"></i>Approve & Process
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                        <span class="text-muted">No pending orders</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Processing Orders -->
    <div class="tab-pane fade" id="processing-orders" role="tabpanel">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-arrow-repeat me-2 text-primary"></i>Currently Processing
                </h5>
            </div>
            <div class="card-body pt-0">
                @if($processingOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Weight</th>
                                    <th>Total</th>
                                    <th>Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($processingOrders as $order)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $order->unique_id }}</span></td>
                                    <td>
                                        <h6 class="mb-0 fw-semibold">{{ $order->customer_name }}</h6>
                                    </td>
                                    <td><strong>{{ $order->actual_weight }} kg</strong></td>
                                    <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                    <td><small class="text-muted">{{ $order->created_at->format('h:i A') }}</small></td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#readyModal{{ $order->id }}">
                                            <i class="bi bi-check-circle me-1"></i>Mark Ready
                                        </button>
                                    </td>
                                </tr>

                                <!-- Mark Ready Modal -->
                                <div class="modal fade" id="readyModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 rounded-15">
                                            <div class="modal-header bg-info text-white border-0">
                                                <h5 class="modal-title fw-bold">Mark Ready for Pickup</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted">Are you sure you want to mark this order as ready for pickup?</p>
                                                <div class="bg-light p-3 rounded-10">
                                                    <p class="mb-1"><strong>Order ID:</strong> {{ $order->unique_id }}</p>
                                                    <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }}</p>
                                                    <p class="mb-0"><strong>Weight:</strong> {{ $order->actual_weight }} kg</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{ route('kiosk.orders.ready', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-info text-white rounded-pill">
                                                        <i class="bi bi-check-circle me-2"></i>Mark Ready
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                        <span class="text-muted">No orders currently processing</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Ready Orders -->
    <div class="tab-pane fade" id="ready-orders" role="tabpanel">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-check-circle me-2 text-success"></i>Ready for Pickup
                </h5>
            </div>
            <div class="card-body pt-0">
                @if($readyOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Total</th>
                                    <th>Ready Since</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($readyOrders as $order)
                                <tr>
                                    <td><span class="badge bg-success">{{ $order->unique_id }}</span></td>
                                    <td><strong>{{ $order->customer_name }}</strong></td>
                                    <td>{{ $order->phone }}</td>
                                    <td><strong>₱{{ number_format($order->total_price, 2) }}</strong></td>
                                    <td><small class="text-muted">{{ $order->updated_at->format('h:i A') }}</small></td>
                                    <td>
                                        <form action="{{ route('kiosk.orders.mark-complete', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Mark this order as picked up / completed?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-bag-check me-1"></i>Mark Picked
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                        <span class="text-muted">No orders ready for pickup</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh every 30 seconds (keeps list fresh without interrupting modals too often)
setInterval(() => {
    location.reload();
}, 30000);
</script>

@endsection
