@extends('layouts.admin')

@section('page-title', 'Manage Inventory - SparkleClean')

@section('content')
<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold text-primary">
            <i class="fas fa-boxes me-2"></i>Manage Inventory
        </h1>
        <p class="text-muted mb-0">{{ $items->count() }} items in stock</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
            <i class="fas fa-filter me-1"></i>Filter
        </button>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addInventoryModal">
            <i class="fas fa-plus me-1"></i>Add New Item
        </button>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="inventoryTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="consumables-tab" data-bs-toggle="tab" data-bs-target="#consumables" type="button" role="tab">
            <i class="fas fa-flask me-1"></i>Consumables
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="hardware-tab" data-bs-toggle="tab" data-bs-target="#hardware" type="button" role="tab">
            <i class="fas fa-cogs me-1"></i>Hardware
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="inventoryTabContent">
    <!-- Consumables Tab -->
    <div class="tab-pane fade show active" id="consumables" role="tabpanel">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Stock</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($consumables ?? [] as $item)
                            <tr>
                                <td>
                                    <div>
                                        <h6 class="mb-1">{{ $item->item_name }}</h6>
                                        <small class="text-muted">{{ $item->description ?? '' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold {{ $item->stock_quantity < 10 ? 'text-danger' : 'text-success' }}">
                                        {{ $item->stock_quantity }}
                                    </span>
                                </td>
                                <td><span class="badge bg-light text-dark px-2 py-1">{{ $item->unit }}</span></td>
                                <td>
                                    <span class="badge {{ $item->stock_quantity < 10 ? 'bg-warning text-dark' : 'bg-success' }} fs-6 px-3 py-2">
                                        {{ $item->stock_quantity < 10 ? 'Low Stock' : 'In Stock' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle p-1" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                            <li>
                                                <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No consumables added</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Hardware Tab -->
    <div class="tab-pane fade" id="hardware" role="tabpanel">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Machine</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Condition</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hardware ?? [] as $item)
                            <tr>
                                <td>
                                    <div>
                                        <h6 class="mb-1">{{ $item->item_name }}</h6>
                                        <small class="text-muted">{{ $item->brand ?? '' }}</small>
                                    </div>
                                </td>
                                <td><span class="badge bg-info text-dark px-2 py-1">Unit {{ $item->assigned_unit ?? 'Unassigned' }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $item->status == 'Working' ? 'success' : 'danger' }} px-3 py-2">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark px-2 py-1">
                                        {{ $item->condition ?? 'Good' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle p-1" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Maintenance</a></li>
                                            <li>
                                                <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this hardware?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-trash me-2"></i>Remove
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-cogs fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No hardware added</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Inventory Modal -->
<div class="modal fade" id="addInventoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 shadow-xl">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus me-2 text-primary"></i>Add New Inventory Item
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Item Name *</label>
                            <input type="text" name="item_name" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Quantity *</label>
                            <input type="number" name="stock_quantity" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Unit</label>
                            <select name="unit" class="form-select rounded-pill px-4">
                                <option>Liters</option>
                                <option>Kg</option>
                                <option>Pieces</option>
                                <option>Gallons</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="2" class="form-control rounded-3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5">
                        <i class="fas fa-save me-2"></i>Add Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
