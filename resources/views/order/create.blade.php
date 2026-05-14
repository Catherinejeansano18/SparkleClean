<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkleClean - Record Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f8ff; }
        .sparkle-header { background: linear-gradient(135deg, #007bff 0%, #00c6ff 100%); color: white; padding: 10px 20px; }
        .form-card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .error-text { color: #dc3545; font-size: 0.85rem; margin-top: 5px; }
    </style>
</head>
<body>

    <header class="sparkle-header sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="fw-bold fs-4"><i class="fas fa-soap"></i> SparkleClean</div>
            <a href="@if(auth()->user()->isAdmin() ?? (auth()->user()->role ?? '') === 'admin')
            {{ route('admin.dashboard') }}
        @else
            {{ route('staff.dashboard') }}
        @endif" class="text-white text-decoration-none"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </header>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card form-card p-4 mb-5">
                    <h3 class="text-primary mb-4 text-center">Record New Laundry Order</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                  <form action="{{ route('orders.store') }}" method="POST">
    @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="e.g. Juan Dela Cruz">
                                @error('customer_name') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" placeholder="09123456789">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Service Type</label>
                                <select name="service_type" class="form-select @error('service_type') is-invalid @enderror">
                                    <option value="" selected disabled>Select Service</option>
                                    <option value="Wash/Dry/Fold" {{ old('service_type') == 'Wash/Dry/Fold' ? 'selected' : '' }}>Wash/Dry/Fold</option>
                                    <option value="Wash/Dry only" {{ old('service_type') == 'Wash/Dry only' ? 'selected' : '' }}>Wash/Dry only</option>
                                    <option value="Comforter/Blankets" {{ old('service_type') == 'Comforter/Blankets' ? 'selected' : '' }}>Comforter/Blankets</option>
                                    <option value="Dry Cleaning" {{ old('service_type') == 'Dry Cleaning' ? 'selected' : '' }}>Dry Cleaning</option>
                                </select>
                                @error('service_type') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Weight (kg)</label>
                                <input type="number" name="weight" step="0.1" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight') }}" placeholder="0.0">
                                @error('weight') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Pick-up Date</label>
                                <input type="date" name="pickup_date" class="form-control @error('pickup_date') is-invalid @enderror" value="{{ old('pickup_date') }}">
                                @error('pickup_date') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Payment Status</label>
                                <select name="payment_status" class="form-select @error('payment_status') is-invalid @enderror">
                                    <option value="Pending" {{ old('payment_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Paid" {{ old('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                                @error('payment_status') <div class="error-text">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Special Instructions</label>
                                <textarea name="instructions" class="form-control" rows="2" placeholder="e.g. Separate whites...">{{ old('instructions') }}</textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i> Save Order</button>
                        </div>
                    </form>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
