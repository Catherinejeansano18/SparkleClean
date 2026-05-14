@extends('layouts.admin')

@section('page-title', 'Create Staff')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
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
                    <i class="fas fa-user-plus fa-4x text-primary mb-4"></i>
                    <h4 class="mb-1 fw-bold">Create New Staff Account</h4>
                    <p class="text-muted">Add a new team member to your laundry operation.</p>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-pill px-4 py-2" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control rounded-pill px-4 py-2" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Password <span class="text-muted">(leave blank for auto-generated)</span></label>
                            <div class="input-group rounded-pill overflow-hidden">
                                <input type="password" class="form-control rounded-0 px-4 py-2 border-end-0" name="password" id="createPassword">
                                <button class="btn btn-outline-secondary border-start-0 rounded-0 px-3 py-2" type="button" id="toggleCreatePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimum 8 characters or auto-generate secure temporary password.</div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-5 py-2 me-md-3 shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                            <i class="fas fa-user-plus me-2"></i>Create Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const toggleCreatePasswordBtn = document.getElementById('toggleCreatePassword');
    const createPasswordInput = document.getElementById('createPassword');

    toggleCreatePasswordBtn.addEventListener('click', function () {
        const type = createPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        createPasswordInput.setAttribute('type', type);
        const icon = this.querySelector('i');
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    });
</script>
@endpush
@endsection
