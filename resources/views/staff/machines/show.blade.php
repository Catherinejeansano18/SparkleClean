@extends('layouts.admin')

@section('page-title', 'Machine Unit {{ $id }} Status - SparkleClean')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="fw-bold" style="color: #0d6efd; font-size: 2rem;">Machine Unit {{ $id }}</h2>
        <button class="btn btn-outline-secondary btn-sm rounded">
            <i class="fas fa-sync"></i>
        </button>
    </div>
    <hr class="my-4">

    <div class="row g-4">
        <!-- Washer Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-header bg-light border-bottom p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-tint me-2 text-primary"></i>Washer
                        </h5>
                        <small class="badge bg-light text-dark">ID {{ $washer->id ?? 'N/A' }}</small>
                    </div>
                </div>
                <div class="card-body p-4 text-center">
                    @if($washer)
                        <!-- Status Badge -->
                        <div class="mb-4">
                            <span class="badge {{ $washer->status == 'Available' ? 'bg-success' : ($washer->status == 'Ongoing' ? 'bg-primary' : 'bg-warning') }} px-4 py-2 fs-5 fw-bold text-white">
                                {{ ucfirst($washer->status) }}
                            </span>
                        </div>

                        @if($washer->status == 'Ongoing' && $washer->currentOrder)
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 65%"></div>
                            </div>
                            <div class="bg-light p-3 rounded mb-4">
                                <small class="text-muted d-block mb-1">#{{ $washer->currentOrder->id }}</small>
                                <h6 class="mb-2">{{ $washer->currentOrder->customer_name }}</h6>
                                <span class="badge bg-info">{{ $washer->currentOrder->status }}</span>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        @if($washer->status == 'Available')
                            <form action="{{ route('staff.machines.start', $washer) }}" method="POST" class="d-grid mb-3">
                                @csrf
                                <input type="hidden" name="status" value="Ongoing">
                                <button type="submit" class="btn btn-primary rounded fw-semibold py-2">
                                    + Start New Load
                                </button>
                            </form>
                        @else
                            <div class="btn-group w-100 mb-3" role="group">
                                <form action="{{ route('staff.machines.start', $washer) }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <input type="hidden" name="status" value="Pending">
                                    <button type="submit" class="btn btn-warning py-2 fw-semibold">
                                        Pause
                                    </button>
                                </form>
                                <form action="{{ route('staff.machines.complete', $washer) }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <button type="submit" class="btn btn-success py-2 fw-semibold">
                                        Complete
                                    </button>
                                </form>
                            </div>
                        @endif

                        <small class="text-muted">Updated {{ $washer->updated_at->diffForHumans() }}</small>
                    @else
                        <div class="py-5">
                            <i class="fas fa-tint fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Washer not configured</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Dryer Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-white">
                <div class="card-header bg-light border-bottom p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-wind me-2 text-warning"></i>Dryer
                        </h5>
                        <small class="badge bg-light text-dark">ID {{ $dryer->id ?? 'N/A' }}</small>
                    </div>
                </div>
                <div class="card-body p-4 text-center">
                    @if($dryer)
                        <!-- Status Badge -->
                        <div class="mb-4">
                            <span class="badge {{ $dryer->status == 'Available' ? 'bg-success' : ($dryer->status == 'Ongoing' ? 'bg-primary' : 'bg-warning') }} px-4 py-2 fs-5 fw-bold text-white">
                                {{ ucfirst($dryer->status) }}
                            </span>
                        </div>

                        @if($dryer->status == 'Ongoing' && $dryer->currentOrder)
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>
                            <div class="bg-light p-3 rounded mb-4">
                                <small class="text-muted d-block mb-1">#{{ $dryer->currentOrder->id }}</small>
                                <h6 class="mb-2">{{ $dryer->currentOrder->customer_name }}</h6>
                                <span class="badge bg-info">{{ $dryer->currentOrder->status }}</span>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        @if($dryer->status == 'Available')
                            <form action="{{ route('staff.machines.start', $dryer) }}" method="POST" class="d-grid mb-3">
                                @csrf
                                <input type="hidden" name="status" value="Ongoing">
                                <button type="submit" class="btn btn-primary rounded fw-semibold py-2">
                                    + Start New Load
                                </button>
                            </form>
                        @else
                            <div class="btn-group w-100 mb-3" role="group">
                                <form action="{{ route('staff.machines.start', $dryer) }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <input type="hidden" name="status" value="Pending">
                                    <button type="submit" class="btn btn-warning py-2 fw-semibold">
                                        Pause
                                    </button>
                                </form>
                                <form action="{{ route('staff.machines.complete', $dryer) }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <button type="submit" class="btn btn-success py-2 fw-semibold">
                                        Complete
                                    </button>
                                </form>
                            </div>
                        @endif

                        <small class="text-muted">Updated {{ $dryer->updated_at->diffForHumans() }}</small>
                    @else
                        <div class="py-5">
                            <i class="fas fa-wind fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Dryer not configured</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
