<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkleClean - Order Confirmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sparkle-primary: #0d6efd;
            --sparkle-teal: #20c997;
        }
        body {
            background: linear-gradient(135deg, var(--sparkle-primary) 0%, #0a58ca 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-card {
            background: white;
            border-radius: 15px;
            padding: 50px;
            max-width: 600px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }
        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--sparkle-teal) 0%, #199d76 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        .success-icon i {
            font-size: 60px;
            color: white;
        }
        .order-id {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
        }
        .order-id h2 {
            margin: 0;
            color: #333;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 2px;
        }
        .order-details {
            text-align: left;
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
        }
        .order-details h5 {
            color: #666;
            margin-bottom: 15px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #666;
            font-size: 18px;
        }
        .detail-value {
            font-weight: 600;
            font-size: 18px;
            color: #333;
        }
        .status-badge {
            background: var(--sparkle-teal);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
        }
        .new-order-btn {
            background: linear-gradient(135deg, var(--sparkle-teal) 0%, #199d76 100%);
            color: white;
            border: none;
            padding: 20px 50px;
            font-size: 20px;
            font-weight: 600;
            border-radius: 15px;
            cursor: pointer;
            margin-top: 30px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .new-order-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(32, 201, 151, 0.4);
            color: white;
        }
    </style>
</head>
<body>

<div class="success-card">
    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <h1 style="color: #333; font-size: 32px; margin-bottom: 10px;">Order Submitted!</h1>
    <p style="color: #666; font-size: 18px;">Your order has been received and is pending approval.</p>

    <div class="order-id">
        <small style="color: #666; font-size: 14px; text-transform: uppercase; letter-spacing: 2px;">Your Order ID</small>
        <h2>{{ $order->unique_id }}</h2>
    </div>

    <div class="order-details">
        <h5>Order Details</h5>
        <div class="detail-row">
            <span class="detail-label"><i class="bi bi-person"></i> Name</span>
            <span class="detail-value">{{ $order->customer_name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label"><i class="bi bi-telephone"></i> Phone</span>
            <span class="detail-value">{{ $order->phone }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label"><i class="bi bi-droplet"></i> Service</span>
            <span class="detail-value">{{ $order->service_type }}</span>
        </div>
        @if($order->addons)
        <div class="detail-row">
            <span class="detail-label"><i class="bi bi-plus-lg"></i> Add-ons</span>
            <span class="detail-value">
                @foreach($order->addons as $addon => $qty)
                    {{ ucfirst($addon) }}: {{ $qty }}@if(!$loop->last), @endif
                @endforeach
            </span>
        </div>
        @endif
        <div class="detail-row">
            <span class="detail-label"><i class="bi bi-currency-peso"></i> Total Price</span>
            <span class="detail-value">₱{{ number_format($order->total_price, 2) }}</span>
        </div>
    </div>

    <div class="status-badge">
        <i class="bi bi-clock"></i> {{ $order->status }}
    </div>

    <br>
    <a href="{{ route('kiosk.dashboard', ['id' => $order->unique_id]) }}" class="new-order-btn" style="background: linear-gradient(135deg, var(--sparkle-primary) 0%, #0a58ca 100%); margin-right: 10px;">
        <i class="bi bi-speedometer2"></i> Track Order
    </a>
    <a href="{{ route('kiosk') }}" class="new-order-btn">
        <i class="bi bi-plus-lg"></i> New Order
    </a>
</div>

</body>
</html>
