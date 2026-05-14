@extends('layouts.admin')
@section('title', 'Admin Dashboard - SparkleClean')

@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <!-- KPI Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-circle p-3">
                        <i class="fas fa-dollar-sign fa-2x text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-muted mb-1">Daily Revenue</h5>
<h2 class="kpi-number mb-0">₱ {{ number_format($stats['daily_revenue'], 2) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-circle p-3">
                        <i class="fas fa-box fa-2x text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-muted mb-1">Active Orders</h5>
                        <h2 class="kpi-number mb-0">{{ $stats['active_orders'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-gradient rounded-circle p-3">
                        <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-muted mb-1">Low Stock</h5>
                        <h2 class="kpi-number mb-0">{{ $stats['low_stock'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-gradient rounded-circle p-3">
                        <i class="fas fa-user-plus fa-2x text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-muted mb-1">New Customers</h5>
                        <h2 class="kpi-number mb-0">{{ $stats['new_customers'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <a href="{{ route('admin.sales-report.index') }}" class="card h-100 text-decoration-none text-dark hover-shadow">
            <div class="card-body text-center py-4">
                <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Sales & Reports</h5>
                <p class="text-muted small">View detailed sales analytics and reports</p>
                <small class="text-primary"><i class="fas fa-arrow-right"></i> View Reports</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.users.index') }}" class="card h-100 text-decoration-none text-dark hover-shadow">
            <div class="card-body text-center py-4">
                <i class="fas fa-users fa-3x text-info mb-3"></i>
                <h5 class="card-title">Staff Management</h5>
                <p class="text-muted small">Manage staff members and roles</p>
                <small class="text-info"><i class="fas fa-arrow-right"></i> View Staff</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.users.create') }}" class="card h-100 text-decoration-none text-dark hover-shadow">
            <div class="card-body text-center py-4">
                <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                <h5 class="card-title">Create Staff</h5>
                <p class="text-muted small">Add a new team member</p>
                <small class="text-success"><i class="fas fa-arrow-right"></i> Create New</small>
            </div>
        </a>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-area me-2"></i>Weekly Order Trends</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Service Type Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="serviceChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Activity Feed -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($recentOrders ?? [] as $order)
                    <div class="list-group-item px-0 border-0 py-3">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $order->customer_name }}</h6>
                            <small>{{ $order->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-2 text-muted">#{{ $order->id }} - {{ $order->service_type ?? 'General Laundry' }}</p>
                        <span class="badge bg-primary rounded-pill px-3 py-2">{{ $order->status ?? 'Pending' }}</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>No recent orders</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse($activity ?? [] as $item)
                    <div class="timeline-item mb-3">
                        <div class="timeline-dot bg-primary"></div>
                        <div class="timeline-content">
                            <small class="text-muted">{{ $item->updated_at->diffForHumans() }}</small>
                            <p class="mb-1">{{ $item->customer_name }} order status updated</p>
                            <span class="badge bg-success rounded-pill">{{ $item->status }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center py-4">No recent activity</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Weekly Trends Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: {{ $weeklyData->pluck('date')->toJson() }},
            datasets: [{
                label: 'Orders',
                data: {{ $weeklyData->pluck('count')->toJson() }},
                borderColor: '#2C7BE5',
                backgroundColor: 'rgba(44, 123, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Service Pie Chart
    const serviceCtx = document.getElementById('serviceChart').getContext('2d');
    new Chart(serviceCtx, {
        type: 'doughnut',
        data: {
            labels: {{ $serviceData->keys()->toJson() }},
            datasets: [{
                data: {{ $serviceData->values()->toJson() }},
                backgroundColor: ['#2C7BE5', '#28a745', '#ffc107', '#dc3545', '#6f42c1']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush

<style>
.timeline-dot {
    position: absolute;
    left: -25px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #2C7BE5;
}
.timeline-item {
    position: relative;
    padding-left: 30px;
    margin-left: 15px;
    border-left: 2px solid #e9ecef;
}
.hover-shadow {
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transform: translateY(-2px);
}
</style>

