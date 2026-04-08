@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-primary">Create Account</h3>
                        <p class="text-muted">Join the SparkleClean Network</p>
                    </div>

                    <form action="/register" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control border-start-0 bg-light"
                                    placeholder="Juan Dela Cruz" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">I am registering as a...</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-shield-lock"></i></span>
                                <select name="role" class="form-select border-start-0 bg-light" required>
                                    <option value="" disabled selected>Select your role</option>
                                    <option value="customer">Customer</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light"
                                    placeholder="ramz@gmail.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 bg-light"
                                    placeholder="••••••••••••" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <a href="/orders" class="btn btn-primary btn-lg shadow-sm fw-bold">Register Account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
