@extends('layouts.admin')
@section('title', 'My Profile - SparkleClean')

@section('page-title', 'My Profile')

@section('content')

<!-- Account Info Header -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-15 bg-gradient" style="background: linear-gradient(135deg, #0d6efd 0%, #20c997 100%);">
            <div class="card-body text-white p-5">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div class="avatar d-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle" style="width: 70px; height: 70px;">
                            <i class="bi bi-person fs-2"></i>
                        </div>
                    </div>
                    <div class="col">
                        <h3 class="mb-1 fw-bold">{{ $user->name }}</h3>
                        <p class="mb-2">
                            <span class="badge bg-white bg-opacity-25">{{ ucfirst($user->role) }}</span>
                        </p>
                        <small>{{ $user->email }} • Member since {{ $user->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Information -->
    <div class="col-lg-8">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person-circle me-2 text-primary"></i>Profile Information
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-warning mt-3 mb-0" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Email Not Verified!</strong>
                                Your email address is unverified.
                                <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0">Click here to verify.</button>
                                </form>

                                @if (session('status') === 'verification-link-sent')
                                    <div class="alert alert-success mt-2 mb-0">
                                        <i class="bi bi-check-circle me-2"></i>A new verification link has been sent to your email.
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Save Changes
                        </button>
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success mb-0 d-flex align-items-center">
                                <i class="bi bi-check-circle me-2"></i>Profile updated successfully!
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Info Sidebar -->
    <div class="col-lg-4">
        <div class="card border-0 rounded-15 mb-4">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Account Status</h6>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <small class="text-muted d-block">Role</small>
                        <strong>{{ ucfirst($user->role) }}</strong>
                    </li>
                    <li class="mb-3">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge bg-success">{{ ucfirst($user->status ?? 'Active') }}</span>
                    </li>
                    <li>
                        <small class="text-muted d-block">Member Since</small>
                        <strong>{{ $user->created_at->format('M d, Y') }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Password Update -->
<div class="row g-4 mb-4 mt-2">
    <div class="col-lg-8">
        <div class="card border-0 rounded-15">
            <div class="card-header bg-white border-0 pb-0">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-lock-fill me-2 text-warning"></i>Update Password
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Ensure your account is using a long, random password to stay secure.</p>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-4">
                        <label for="current_password" class="form-label fw-semibold">Current Password</label>
                        <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password" placeholder="••••••••">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">New Password</label>
                        <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="password" name="password" autocomplete="new-password" placeholder="••••••••">
                        <small class="text-muted d-block mt-2">
                            💡 Use at least 8 characters with a mix of uppercase, lowercase, numbers, and symbols.
                        </small>
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="••••••••">
                        @error('password_confirmation', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Update Password
                        </button>
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success mb-0 d-flex align-items-center">
                                <i class="bi bi-check-circle me-2"></i>Password updated successfully!
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Danger Zone -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 rounded-15 border-danger">
            <div class="card-header bg-danger-light border-0 pb-0">
                <h5 class="mb-0 fw-semibold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Danger Zone
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-danger mb-4">
                    <strong>⚠️ Warning: This action cannot be undone!</strong>
                    <p class="mb-0 mt-2">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                </div>

                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                    <i class="bi bi-trash me-2"></i>Delete My Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-15">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Delete Account?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger mb-4">
                    <strong>This action is irreversible!</strong>
                    <p class="mb-0 mt-2">All your data will be permanently deleted.</p>
                </div>

                <h6 class="fw-semibold mb-3">What will be deleted:</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-danger me-2"></i>Your account and profile
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-danger me-2"></i>All orders and history
                    </li>
                    <li>
                        <i class="bi bi-check-circle text-danger me-2"></i>All associated records
                    </li>
                </ul>

                <form method="post" action="{{ route('profile.destroy') }}" class="mt-4">
                    @csrf
                    @method('delete')

                    <div class="mb-4">
                        <label for="delete_password" class="form-label fw-semibold">Enter your password to confirm</label>
                        <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" id="delete_password" name="password" placeholder="••••••••" required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Yes, Delete My Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-danger-light {
        background-color: rgba(220, 53, 69, 0.1);
    }
    .bg-gradient {
        background-size: 400% 400%;
    }
</style>

@endsection
