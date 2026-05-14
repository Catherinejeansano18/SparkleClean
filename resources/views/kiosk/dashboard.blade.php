<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - SparkleClean</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --accent-teal: #20c997;
            --card-radius: 15px;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0a58ca 50%, var(--accent-teal) 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header-section {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .tracking-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-id-box {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-in-progress {
            background: #cfe2ff;
            color: #084298;
        }

        .status-ready {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-completed {
            background: #198754;
            color: white;
        }

        .customer-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.2rem;
        }

        .info-content h6 {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .info-content p {
            color: #212529;
            font-weight: 600;
            margin: 0;
        }

        .timeline {
            margin: 30px 0;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            margin-bottom: 30px;
            padding-left: 70px;
            position: relative;
        }

        .timeline-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 40px;
            height: 40px;
            background: white;
            border: 3px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .timeline-item.completed .timeline-marker {
            background: var(--accent-teal);
            border-color: var(--accent-teal);
            color: white;
        }

        .timeline-item.active .timeline-marker {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            50% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
        }

        .timeline-content h6 {
            color: #212529;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .timeline-content p {
            color: #6c757d;
            margin: 0;
            font-size: 0.95rem;
        }

        .timeline-item.completed .timeline-content h6 {
            color: var(--accent-teal);
        }

        .order-details-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
        }

        .order-details-section h5 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #212529;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #6c757d;
            font-weight: 500;
        }

        .detail-value {
            color: #212529;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-custom {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.3);
        }

        .btn-secondary-custom {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-secondary-custom:hover {
            background: var(--primary-blue);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
        }

        .empty-icon {
            font-size: 4rem;
            color: #e9ecef;
            margin-bottom: 20px;
        }

        .empty-text {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 1.8rem;
            }

            .customer-info {
                grid-template-columns: 1fr;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header-section">
            <h1><i class="bi bi-speedometer2 me-2"></i>Order Status</h1>
            <p>Track your laundry order in real-time</p>
        </div>

        @if(!$order)
            <div class="tracking-card">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <div class="empty-text">Order not found or tracking ID expired</div>
                    <a href="{{ route('kiosk') }}" class="btn btn-custom btn-primary-custom">
                        <i class="bi bi-plus-circle me-2"></i>Place New Order
                    </a>
                </div>
            </div>
        @else
            <div class="tracking-card">
                <!-- Order Header -->
                <div class="order-header">
                    <div class="order-id-box">
                        <i class="bi bi-hash me-2"></i>{{ $order->unique_id }}
                    </div>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $order->status)) }}">
                        <i class="bi bi-circle-fill me-2" style="font-size: 0.6rem;"></i>{{ $order->status }}
                    </span>
                </div>

                <!-- Customer Info -->
                <div class="customer-info">
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-person"></i></div>
                        <div class="info-content">
                            <h6>Customer Name</h6>
                            <p>{{ $order->customer_name }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-telephone"></i></div>
                        <div class="info-content">
                            <h6>Phone Number</h6>
                            <p>{{ $order->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="order-details-section">
                    <h5><i class="bi bi-receipt me-2"></i>Order Details</h5>
                    <div class="detail-row">
                        <span class="detail-label">Service Type</span>
                        <span class="detail-value">{{ $order->service_type }}</span>
                    </div>
                    @if($order->addons && count($order->addons) > 0)
                        <div class="detail-row">
                            <span class="detail-label">Add-ons</span>
                            <span class="detail-value">
                                @foreach($order->addons as $addon => $qty)
                                    <span class="badge bg-primary me-2">{{ ucfirst($addon) }} x{{ $qty }}</span>
                                @endforeach
                            </span>
                        </div>
                    @endif
                    @if($order->actual_weight)
                        <div class="detail-row">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value">{{ $order->actual_weight }} kg</span>
                        </div>
                    @endif
                    <div class="detail-row">
                        <span class="detail-label">Total Price</span>
                        <span class="detail-value" style="color: var(--accent-teal); font-size: 1.1rem;">
                            ₱{{ number_format($order->total_price, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="timeline">
                    <div class="timeline-item {{ $order->status !== 'Pending Approval' ? 'completed' : 'active' }}">
                        <div class="timeline-marker">1</div>
                        <div class="timeline-content">
                            <h6>Order Placed</h6>
                            <p>{{ $order->created_at->format('M d, Y • h:i A') }}</p>
                        </div>
                    </div>

                    <div class="timeline-item {{ in_array($order->status, ['In Progress', 'Ready for Pickup', 'Completed']) ? (in_array($order->status, ['In Progress', 'Ready for Pickup', 'Completed']) ? 'completed' : '') : '' }} {{ $order->status === 'In Progress' ? 'active' : '' }}">
                        <div class="timeline-marker">2</div>
                        <div class="timeline-content">
                            <h6>Processing Order</h6>
                            <p>{{ in_array($order->status, ['In Progress', 'Ready for Pickup', 'Completed']) ? 'Currently processing your laundry' : 'Awaiting approval' }}</p>
                        </div>
                    </div>

                    <div class="timeline-item {{ in_array($order->status, ['Ready for Pickup', 'Completed']) ? 'completed' : '' }} {{ $order->status === 'Ready for Pickup' ? 'active' : '' }}">
                        <div class="timeline-marker">3</div>
                        <div class="timeline-content">
                            <h6>Ready for Pickup</h6>
                            <p>{{ in_array($order->status, ['Ready for Pickup', 'Completed']) ? 'Your order is ready!' : 'Waiting to complete processing' }}</p>
                        </div>
                    </div>

                    <div class="timeline-item {{ $order->status === 'Completed' ? 'completed active' : '' }}">
                        <div class="timeline-marker"><i class="bi bi-check"></i></div>
                        <div class="timeline-content">
                            <h6>Completed</h6>
                            <p>{{ $order->status === 'Completed' ? 'Order picked up successfully' : 'Pending completion' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{ route('kiosk.track') }}" class="btn btn-custom btn-secondary-custom">
                        <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                    </a>
                    <a href="{{ route('kiosk') }}" class="btn btn-custom btn-primary-custom">
                        <i class="bi bi-plus-circle me-2"></i>Place New Order
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if($order)
    <script>
        // Auto-refresh every 5 seconds
        setInterval(() => {
            location.reload();
        }, 5000);
    </script>
    @endif
</body>
</html>
