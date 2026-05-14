@extends('layouts.admin')

@section('page-title', 'Machines')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="text-muted mb-1">Total Machines</h6>
                <h3 class="mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="text-muted mb-1">Available</h6>
                <h3 class="mb-0 text-success">{{ $stats['available'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="text-muted mb-1">Ongoing</h6>
                <h3 class="mb-0 text-primary">{{ $stats['ongoing'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <h6 class="text-muted mb-1">Pending</h6>
                <h3 class="mb-0 text-warning">{{ $stats['pending'] }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Machine Units</h5>
    </div>
    <div class="card-body">
        @php
            $units = $machines->pluck('unit_id')->filter()->unique()->sort()->values();
        @endphp

        @if($units->isEmpty())
            <p class="text-muted mb-0">No machine units found.</p>
        @else
            <div class="row g-3">
                @foreach($units as $unitId)
                    <div class="col-md-4">
                        <a href="{{ route('staff.machines.show', $unitId) }}" class="text-decoration-none">
                            <div class="border rounded p-3 h-100">
                                <h6 class="mb-1 text-dark">Unit {{ $unitId }}</h6>
                                <small class="text-muted">
                                    {{ $machines->where('unit_id', $unitId)->count() }} machine(s)
                                </small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
