<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SparkleClean - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { background-color: #f0f8ff; }

        .sparkle-header {
            background: linear-gradient(135deg, #007bff 0%, #00c6ff 100%);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            color: white;
            padding: 10px 20px;
        }

        .header-title {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .use-case-list {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }
        .use-case-list li {
            background: white;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .use-case-list li:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.1);
            border-left: 5px solid #00c6ff;
        }

        .use-case-list a { text-decoration: none; color: #333; font-weight: 500; font-size: 17px; flex-grow: 1; }

        .logout-link { color: white; text-decoration: none; }
        .logout-link:hover { text-decoration: underline; }

        /* Table Styling */
        .order-table-card {
            border-radius: 20px;
            background: white;
            border: none;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <header class="sparkle-header sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="header-title">
                <i class="fas fa-soap"></i> SparkleClean Dashboard
            </div>
            <a href="{{ route('login') }}" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </header>

    <main class="container mt-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card p-4 shadow border-0" style="border-radius: 20px; background: rgba(255,255,255,0.9);">
            <h2 class="text-primary text-center mb-4">Management Options</h2>

<ul class="use-case-list">
                <li>
                    <i class="fas fa-cash-register fa-lg text-primary"></i>
                    <a href="{{ route('orders.create') }}">Record Laundry Orders</a>
                    <i class="fas fa-chevron-right text-muted"></i>
                </li>
                <li>
                    <i class="fas fa-warehouse fa-lg text-success"></i>
                   <a href="{{ route('inventory.index') }}">Manage Inventory</a>
                    <i class="fas fa-chevron-right text-muted"></i>
                </li>
                @if(auth()->user()->isAdmin())
                <li>
                    <i class="fas fa-users-cog fa-lg text-danger"></i>
                    <a href="{{ route('admin.users.index') }}">Manage Staff</a>
                    <i class="fas fa-chevron-right text-muted"></i>
                </li>
                @endif
                <a href="{{ route('reports.index') }}" style="text-decoration: none; color: inherit; display: block;">
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-radius: 8px; transition: background 0.3s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
        <div style="display: flex; align-items: center; gap: 15px;">
            <span style="color: #f59e0b;">📈</span> <span style="font-weight: 500;">Generate Reports</span>
        </div>
        <span style="color: #cbd5e1;">&gt;</span>
    </div>
</a>
            </ul>
        </div>

        <div class="card order-table-card p-4 shadow mb-5">
            <h4 class="text-secondary mb-3"><i class="fas fa-list me-2"></i> Recent Laundry Orders</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Weight</th>
                            <th>Pick-up</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->service_type }}</td>
                                <td>{{ $order->weight }} kg</td>
                                <td>{{ $order->pickup_date }}</td>
                                <td>
                                    <span class="badge {{ $order->payment_status == 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $order->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No orders found. Record one above!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
