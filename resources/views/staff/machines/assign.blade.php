@extends('layouts.admin')

@section('page-title', 'Assign Machine to Unit - SparkleClean')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white py-4 rounded-top-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-cogs fa-2x me-3"></i>
                        <h4 class="mb-0 fw-bold">Assign Machine to Unit {{ $unitId }}</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('staff.machines.assign-unit', ['unit' => $unitId]) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold">Select Machine to Assign</label>
                            <select name="machine_id" class="form-select" required>
                                <option value="">Choose an unassigned machine...</option>
                                @foreach($availableMachines as $machine)
                                    <option value="{{ $machine->id }}" data-name="{{ $machine->name }}">
                                        {{ $machine->name }}
                                        @if($machine->description)<small class="text-muted d-block">{{ $machine->description }}</small>@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('machine_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Assign to Unit {{ $unitId }}
                            </button>
                            <a href="/staff/machines/{{ $unitId }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
