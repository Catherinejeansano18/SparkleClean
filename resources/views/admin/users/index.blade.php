@extends('layouts.admin')

@section('page-title', 'Staff Management')

@section('content')
<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
    @if(session('toast'))
    <div class="toast align-items-center text-white bg-{{ session('toast.type') }} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('toast.message') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if(session('success'))
    <div class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

<!-- Add Staff Button -->
<div class="mb-4">
    <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm me-2">
        <i class="fas fa-user-plus me-2"></i>Create Staff Account
    </a>
    <button class="btn btn-primary rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
        <i class="fas fa-plus me-2"></i>Add New Staff
    </button>
</div>

<!-- Staff Table Card -->
<div class="card shadow-lg">
    <div class="card-header bg-white border-0 pb-0">
        <h5 class="mb-3"><i class="fas fa-users me-2 text-primary"></i>Staff Directory ({{ count($staffMembers) }})</h5>
    </div>
    <div class="card-body pt-0">
        @if($staffMembers->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th width="80"><i class="fas fa-user-circle"></i></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staffMembers as $user)
                        <tr>
                            <td>
                                <div class="avatar avatar-md bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-6">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                            </td>
                            <td>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $user->name }}</h6>
                                    <small class="text-muted">ID: #{{ $user->id }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="text-primary fw-medium">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Toggle {{ $user->name }} status?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-{{ $user->status === 'active' ? 'danger' : 'success' }} btn-sm rounded-pill px-3">
                                            <i class="fas fa-power-off"></i> {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <div class="avatar avatar-10x bg-light border rounded-circle d-inline-flex align-items-center justify-content-center mb-4 mx-auto">
                    <i class="fas fa-users fa-3x text-muted"></i>
                </div>
                <h4 class="text-muted mb-3">No staff accounts found</h4>
                <p class="text-muted mb-4">Get started by adding your first staff member.</p>
                <button class="btn btn-primary rounded-pill px-5 py-3 shadow-lg" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="fas fa-plus me-2"></i>Add First Staff
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addStaffModalLabel">
                    <i class="fas fa-user-plus me-2 text-primary"></i>Add New Staff Member
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body px-5 py-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control rounded-pill px-4" name="name" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control rounded-pill px-4" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password (leave blank for auto-generated)</label>
                        <div class="input-group rounded-pill overflow-hidden">
                            <input type="password" class="form-control rounded-0 px-4 border-end-0" name="password" id="createPasswordModal">
                            <button class="btn btn-outline-secondary border-start-0 rounded-0" type="button" id="toggleCreatePasswordModal">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Leave blank for auto-generated temp password</div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" class="form-control rounded-pill px-4" name="password_confirmation">
                        <div class="form-text">Required only if you typed a password above.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                        <i class="fas fa-check me-2"></i>Create Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto show toasts
    document.addEventListener('DOMContentLoaded', function () {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl);
        });
        toastList.forEach(function (toast) {
            toast.show();
        });

        // Toggle password visibility in modal
        const toggleCreatePasswordModalBtn = document.getElementById('toggleCreatePasswordModal');
        const createPasswordModalInput = document.getElementById('createPasswordModal');
        if (toggleCreatePasswordModalBtn && createPasswordModalInput) {
            toggleCreatePasswordModalBtn.addEventListener('click', function () {
                const type = createPasswordModalInput.getAttribute('type') === 'password' ? 'text' : 'password';
                createPasswordModalInput.setAttribute('type', type);
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }
    });
</script>
@endpush
