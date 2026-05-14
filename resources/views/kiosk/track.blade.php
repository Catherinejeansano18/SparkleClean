<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkleClean - Track Your Order</title>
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
        }
.track-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        .search-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: var(--sparkle-primary);
            font-size: 36px;
            font-weight: 700;
        }
.search-input {
            padding: 18px 25px;
            font-size: 20px;
            border-radius: 15px;
            border: 3px solid #e0e0e0;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-align: center;
            font-family: 'Poppins', sans-serif;
        }
        .search-input:focus {
            border-color: var(--sparkle-primary);
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
        }
        .search-btn {
            background: linear-gradient(135deg, var(--sparkle-teal) 0%, #199d76 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 15px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }
        .search-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(32, 201, 151, 0.4);
        }
        .result-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            display: none;
        }
        .order-header {
            text-align: center;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .order-id {
            font-size: 28px;
            font-weight: 700;
            color: var(--sparkle-primary);
            letter-spacing: 2px;
        }
        .order-status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
        }
        .stepper {
            position: relative;
            padding-left: 40px;
        }
        .stepper::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #e0e0e0;
        }
        .step {
            position: relative;
            padding-bottom: 30px;
        }
        .step:last-child {
            padding-bottom: 0;
        }
        .step-icon {
            position: absolute;
            left: -40px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            z-index: 1;
        }
.step.completed .step-icon {
            background: var(--sparkle-teal);
        }
        .step.active .step-icon {
            background: var(--sparkle-primary);
            animation: pulse 2s infinite;
        }
        .step.pending .step-icon {
            background: #e0e0e0;
            color: #999;
        }
        .step-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .step.active .step-title {
            color: var(--sparkle-primary);
        }
        .step.pending .step-title {
            color: #999;
        }
        .step-description {
            font-size: 14px;
            color: #666;
        }
        .step.pending .step-description {
            color: #bbb;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(79, 172, 254, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(79, 172, 254, 0); }
            100% { box-shadow: 0 0 0 0 rgba(79, 172, 254, 0); }
        }
        .not-found {
            text-align: center;
            padding: 40px;
            display: none;
        }
        .not-found i {
            font-size: 60px;
            color: #ff6b6b;
            margin-bottom: 20px;
        }
        .customer-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .customer-info h5 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .customer-info p {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
.service-badge {
            display: inline-block;
            background: var(--sparkle-primary);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="track-container">
    <div class="search-card">
        <div class="logo">
            <h1><i class="bi bi-stars"></i> SparkleClean</h1>
            <p class="text-muted">Track Your Laundry Order</p>
        </div>

        <form id="trackForm">
            <div class="mb-4">
                <input type="text" name="order_id" class="form-control search-input" placeholder="Enter Order ID (e.g., SPK-20240422-001)" required>
            </div>
            <button type="submit" class="search-btn">
                <i class="bi bi-search me-2"></i>Track Order
            </button>
        </form>
    </div>

    <!-- Not Found Message -->
    <div class="result-card not-found" id="notFound">
        <div class="text-center">
            <i class="bi bi-x-circle"></i>
            <h4 class="text-danger mt-3">Order Not Found</h4>
            <p class="text-muted">Please check your order ID and try again.</p>
        </div>
    </div>

    <!-- Order Result -->
    <div class="result-card" id="orderResult">
        <div class="order-header">
            <div class="order-id" id="displayOrderId"></div>
            <span class="badge order-status-badge" id="statusBadge"></span>
        </div>

        <div class="customer-info" id="customerInfo">
            <h5>Customer Name</h5>
            <p id="customerName"></p>
        </div>

        <div class="mb-4">
            <span class="service-badge" id="serviceType"></span>
        </div>

<div class="stepper" id="stepper">
            <div class="step" data-step="1">
                <div class="step-icon"><i class="bi bi-check"></i></div>
                <div class="step-title">Order Received</div>
                <div class="step-description">We have received your laundry</div>
            </div>
            <div class="step" data-step="2">
                <div class="step-icon"><i class="bi bi-droplet"></i></div>
                <div class="step-title">Washing</div>
                <div class="step-description">Your clothes are being washed</div>
            </div>
            <div class="step" data-step="3">
                <div class="step-icon"><i class="bi bi-wind"></i></div>
                <div class="step-title">Drying</div>
                <div class="step-description">Your clothes are being dried</div>
            </div>
            <div class="step" data-step="4">
                <div class="step-icon"><i class="bi bi-check-circle"></i></div>
                <div class="step-title">Quality Check</div>
                <div class="step-description">Ensuring the best quality</div>
            </div>
            <div class="step" data-step="5">
                <div class="step-icon"><i class="bi bi-bag-check"></i></div>
                <div class="step-title">Ready for Pickup</div>
                <div class="step-description">Your laundry is ready!</div>
            </div>
        </div>
    </div>
</div>

<script>
const statusMap = {
    'Pending Approval': 1,
    'In Progress': 2,
    'Washing': 2,
    'Drying': 3,
    'Quality Check': 4,
    'Ready for Pickup': 5,
    'Completed': 5
};

const statusClasses = {
    'Pending Approval': 'bg-warning',
    'In Progress': 'bg-info',
    'Washing': 'bg-info',
    'Drying': 'bg-primary',
    'Quality Check': 'bg-warning',
    'Ready for Pickup': 'bg-success',
    'Completed': 'bg-success'
};

document.getElementById('trackForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const orderId = formData.get('order_id').trim();

    try {
        const response = await fetch('{{ route("kiosk.track") }}?order_id=' + encodeURIComponent(orderId));
        const data = await response.json();

        if (data.success && data.order) {
            showOrderResult(data.order);
        } else {
            showNotFound();
        }
    } catch (error) {
        showNotFound();
    }
});

function showOrderResult(order) {
    document.getElementById('notFound').style.display = 'none';
    document.getElementById('orderResult').style.display = 'block';
    document.getElementById('displayOrderId').textContent = order.unique_id;
    document.getElementById('customerName').textContent = order.customer_name;
    document.getElementById('serviceType').textContent = order.service_type;

    const statusBadge = document.getElementById('statusBadge');
    statusBadge.textContent = order.status;
    statusBadge.className = 'badge order-status-badge ' + (statusClasses[order.status] || 'bg-secondary');

    const currentStep = statusMap[order.status] || 1;
    const steps = document.querySelectorAll('.step');

    steps.forEach((step, index) => {
        step.classList.remove('completed', 'active', 'pending');
        const stepNum = index + 1;

        if (stepNum < currentStep) {
            step.classList.add('completed');
step.querySelector('.step-icon').innerHTML = '<i class="bi bi-check"></i>';
        } else if (stepNum === currentStep) {
            step.classList.add('active');
step.querySelector('.step-icon').innerHTML = '<i class="bi bi-arrow-repeat"></i>';
        } else {
            step.classList.add('pending');
            step.querySelector('.step-icon').innerHTML = stepNum;
        }
    });
}

function showNotFound() {
    document.getElementById('orderResult').style.display = 'none';
    document.getElementById('notFound').style.display = 'block';
}
</script>

</body>
</html>
