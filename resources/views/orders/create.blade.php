<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SparkleClean - Record Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f8ff; }
        .sparkle-header { background: linear-gradient(135deg, #007bff 0%, #00c6ff 100%); color: white; padding: 15px 20px; }
        .form-card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background: white; }
        .btn-primary { background: #007bff; border: none; padding: 10px 30px; }
    </style>
</head>
<body>

    <header class="sparkle-header mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 class="m-0"><i class="fas fa-soap"></i> SparkleClean Orders</h4>
            <a href="@if(auth()->user()->isAdmin() ?? (auth()->user()->role ?? '') === 'admin')
            {{ route('admin.dashboard') }}
        @else
            {{ route('staff.dashboard') }}
        @endif" class="btn btn-sm btn-outline-light">Back to Dashboard</a>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 card form-card p-4">
                <h3 class="text-primary mb-4"><i class="fas fa-plus-circle"></i> New Laundry Order</h3>

                <form action="#" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Customer Name</label>
                            <input type="text" class="form-control" placeholder="Enter name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Contact Number</label>
                            <input type="text" class="form-control" placeholder="09xxxxxxxxx">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Service Type</label>
                            <select class="form-select">
                                <option>Wash/Dry/Fold</option>
                                <option>Wash/Dry Only</option>
                                <option>Comforter/Blanket</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Weight (kg)</label>
                            <input type="number" step="0.1" class="form-control" placeholder="0.0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pick-up Date</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Payment Status</label>
                            <select class="form-select">
                                <option>Unpaid</option>
                                <option>Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="reset" class="btn btn-secondary me-2">Clear</button>
                        <button type="submit" class="btn btn-primary">Save Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
