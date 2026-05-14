@extends('layouts.admin')

@section('page-title', 'Active Orders Management - SparkleClean')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center">
                <i class="fas fa-tasks fa-2x text-primary me-3"></i>
                <div>
                    <h1 class="h3 mb-1 fw-bold">Active Orders Management</h1>
                    <p class="text-muted mb-0">{{ $activeOrders->count() }} active orders</p>
                </div>
            </div>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#newIntakeModal">
                <i class="fas fa-plus me-2"></i>+ New Intake
            </button>
        </div>
    </div>

    <!-- Active Orders Table -->
    @if($activeOrders->count() > 0)
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-semibold">All Active Orders</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Weight</th>
                            <th>Service</th>
                            <th>Machine</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeOrders as $order)
                        <tr>
                            <td><span class="badge bg-light text-dark px-3 py-2">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <h6 class="mb-1 fw-semibold">{{ $order->customer_name }}</h6>
                                <small class="text-muted">{{ $order->notes ?? 'No notes' }}</small>
                            </td>
                            <td><span class="fw-bold text-primary">{{ $order->total_price / 60 }} kg</span></td>
                            <td>
                                <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">
                                    {{ $order->service_type }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $assignedMachine = \App\Models\Machine::where('current_order_id', $order->id)->first();
                                @endphp
                                @if($assignedMachine)
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                        {{ $assignedMachine->name }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted px-2 py-1">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $order->status == 'pending' ? 'bg-warning text-dark' : ($order->status == 'processing' ? 'bg-primary' : 'bg-success') }} px-3 py-2 rounded-pill">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td><strong>₱{{ number_format($order->total_price ?? $order->weight * 60, 2) }}</strong></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-forward me-2"></i>Next Stage</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Cancel</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-8">
        <i class="fas fa-clipboard-list-check fa-5x text-muted mb-4"></i>
        <h3 class="text-muted">No Active Orders</h3>
        <p class="text-muted lead">All orders completed!</p>
        <a href="#" class="btn btn-primary rounded-pill px-5 py-3" data-bs-toggle="modal" data-bs-target="#newIntakeModal">Create First Order</a>
    </div>
    @endif
</div>

{{-- New Intake Modal --}}
<div class="modal fade" id="newIntakeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 shadow-xl border-0">
            <div class="modal-header border-0 bg-primary text-white rounded-top-4">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>New Order Intake</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('active-orders.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Weight (kg) *</label>
                            <input type="number" step="0.1" min="0.1" name="weight" id="weight" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight') }}" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Service Type *</label>
                            <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                                <option value="">Select service</option>
                                <option value="Wash-Dry-Fold" {{ old('service_type') == 'Wash-Dry-Fold' ? 'selected' : '' }}>Wash-Dry-Fold</option>
                                <option value="Wash-Dry-Press" {{ old('service_type') == 'Wash-Dry-Press' ? 'selected' : '' }}>Wash-Dry-Press</option>
                                <option value="Dry Clean" {{ old('service_type') == 'Dry Clean' ? 'selected' : '' }}>Dry Clean</option>
                                <option value="Wash Only" {{ old('service_type') == 'Wash Only' ? 'selected' : '' }}>Wash Only</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Machine Assignment *</label>
                            <select name="machine_id" id="machine_id" class="form-select @error('machine_id') is-invalid @enderror" required>
                                <option value="">Select available machine</option>
                                @foreach($machines as $machine)
                                    <option value="{{ $machine['id'] }}" class="{{ $machine['class'] }}" {{ $machine['disabled'] ? 'disabled' : '' }}>
                                        {{ $machine['name'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('machine_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Special Notes</label>
                            <textarea name="special_notes" rows="2" class="form-control" placeholder="Any special instructions...">{{ old('special_notes') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-success">Total Price: $<span id="total_price">0.00</span></label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                        <i class="fas fa-save me-2"></i>Create Order
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function calculateTotal() {
    const weight = parseFloat(document.getElementById('weight').value) || 0;
    const total = weight * 60;
    document.getElementById('total_price').textContent = total.toFixed(2);
}
</script>

@endsection

