@extends('layouts.admin')

@section('page-title', 'Edit Staff')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="avatar avatar-xl bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mx-auto">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                    <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2 mt-2">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>

                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control rounded-pill px-4 py-2" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control rounded-pill px-4 py-2" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">New Password (leave blank to keep current)</label>
                            <div class="input-group rounded-pill overflow-hidden">
                                <input type="password" class="form-control rounded-0 px-4 py-2 border-end-0" name="password" id="editPassword">
                                <button class="btn btn-outline-secondary border-start-0 rounded-0 px-3" type="button" id="toggleEditPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimum 8 characters. Leave blank to keep current password.</div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-5 py-2 me-md-3 shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                            <i class="fas fa-save me-2"></i>Update Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const toggleEditPasswordBtn = document.getElementById('toggleEditPassword');
    const editPasswordInput = document.getElementById('editPassword');
    toggleEditPasswordBtn.addEventListener('click', function () {
        const type = editPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        editPasswordInput.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>
@endpush
