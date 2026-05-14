<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SparkleClean Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sparkle-primary: #0d6efd;
            --sparkle-teal: #20c997;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            box-shadow: 2px 0 15px rgba(0,0,0,0.08);
            z-index: 1040;
            width: 260px;
        }
        .sidebar.collapsed { transform: translateX(-100%); }
        @media (min-width: 992px) {
            .sidebar {
                position: fixed !important;
                height: 100vh;
            }
        }
        main { min-height: calc(100vh - 70px); }
        .navbar-brand { font-weight: 700; color: var(--sparkle-primary) !important; }
        .sidebar-link {
            color: #6c757d;
            padding: 12px 20px;
            border-radius: 15px;
            margin: 5px 10px;
            transition: all 0.3s;
            text-decoration: none !important;
            font-weight: 500;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(135deg, var(--sparkle-primary), var(--sparkle-teal));
            color: white !important;
            transform: translateX(5px);
            text-decoration: none !important;
        }
        .card {
            box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;
            border: none !important;
            border-radius: 15px !important;
        }
        .kpi-number { font-size: 2.5rem; font-weight: 700; }
        .brand-icon {
            background: linear-gradient(135deg, var(--sparkle-primary), var(--sparkle-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar vh-100 position-fixed d-flex flex-column">
            <div class="p-4 border-bottom">
                <a class="navbar-brand d-flex align-items-center text-decoration-none" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('staff.dashboard') }}">
                    <i class="bi bi-droplet-fill brand-icon me-2"></i>
                    <span class="fw-bold">SparkleClean</span>
                </a>
            </div>
            <nav class="p-3 flex-grow-1">
                {{-- Staff Menu --}}
                @if(auth()->user()->role === 'staff')
                    <a class="sidebar-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('staff.dashboard') }}">
                        <i class="bi bi-speedometer2 me-3"></i> Dashboard
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('kiosk.monitor') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('kiosk.monitor') }}">
                        <i class="bi bi-shop me-3"></i> Kiosk Monitor
                    </a>
                    <a class="sidebar-link d-flex align-items-center mb-2" href="{{ route('staff.orders') }}">
                        <i class="bi bi-cart-check me-3"></i> Kiosk Orders
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('active-orders.*') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('active-orders.index') }}">
                        <i class="bi bi-list-check me-3"></i> Manual Orders
                    </a>
                    <a class="sidebar-link d-flex align-items-center mb-2" href="{{ route('machines.index') }}">
                        <i class="bi bi-gear me-3"></i> Machines
                    </a>
                    <a class="sidebar-link d-flex align-items-center mb-2" href="{{ route('inventory.index') }}">
                        <i class="bi bi-box-seam me-3"></i> Inventory
                    </a>
                @endif

                {{-- Admin Menu --}}
                @if(auth()->user()->isAdmin())
                    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-3"></i> Dashboard
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people me-3"></i> Staff Management
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('admin.sales-report.*') ? 'active' : '' }} d-flex align-items-center mb-2" href="{{ route('admin.sales-report.index') }}">
                        <i class="bi bi-bar-chart me-3"></i> Sales & Reports
                    </a>
                @endif
            </nav>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-grow-1" style="margin-left: 260px;">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" style="border-bottom: 1px solid #e9ecef;">
                <div class="container-fluid px-4">
                    <h4 class="navbar-brand mb-0">@yield('page-title', 'Dashboard')</h4>
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=0d6efd&color=fff&size=32&rounded=true&bold=true" class="rounded-circle me-2" width="32">
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
