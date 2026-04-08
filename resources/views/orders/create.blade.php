<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SparkleClean - New Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Light grey background */
        .card {
            border: none;
            border-radius: 15px;
        }

        /* Rounded corners */
        .card-header {
            background-color: #0d6efd;
            color: white;
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">✨ SparkleClean Laundry System</span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4 class="mb-0">Record New Laundry</h4>
                    </div>
                    <div class="card-body p-4">

                        <form action="/orders/store" method="POST">
                            @csrf <div class="mb-3">
                                <label for="customer_name" class="form-label font-weight-bold">Customer Name</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name"
                                    placeholder="Enter name" required>
                                <div class="form-text text-muted">Use Case 1: Define System Actor</div>
                            </div>

                            <div class="mb-4">
                                <label for="weight_kg" class="form-label font-weight-bold">Weight (kg)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" class="form-control" id="weight_kg"
                                        name="weight_kg" placeholder="0.0" required>
                                    <span class="input-group-text">kg</span>
                                </div>
                                <div class="form-text text-muted">Used to calculate price (e.g., Php 50/kg)</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save2"></i> Save Order
                                </button>
                            </div>
                        </form>

                    </div>
                    <div class="card-footer text-center bg-white border-top-0">
                        <a href="/orders" class="text-decoration-none text-muted">View all orders</a>
                    </div>
                </div>

                <div class="alert alert-info mt-4 text-center">
                    This form connects the **Staff Actor** to the **Orders Database**.
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</body>

</html>
