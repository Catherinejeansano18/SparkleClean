<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkleClean - Self-Service Kiosk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font-bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --accent-teal: #20c997;
            --card-radius: 15px;
            --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0a58ca 50%, var(--accent-teal) 100%);
            min-height: 100vh;
        }

        .kiosk-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .service-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.3);
            border-color: var(--primary-blue);
        }

        .service-card.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border-color: white;
        }

        .service-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .service-price {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .cart-sidebar {
            position: fixed;
            right: 20px;
            top: 20px;
            width: 350px;
            background: white;
            border-radius: var(--card-radius);
            box-shadow: var(--shadow-sm);
            padding: 25px;
            z-index: 1000;
        }

        .qty-pill {
            background: var(--accent-teal);
            color: white;
            border-radius: 50px;
            width: 50px;
            height: 50px;
            border: none;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .qty-pill:hover {
            background: #1ab692;
            transform: scale(1.1);
        }

        .customer-input {
            border-radius: var(--card-radius);
            border: 2px solid #dee2e6;
            padding: 15px 20px;
            font-size: 1.1rem;
        }

        .customer-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--accent-teal), #1ab692);
            border: none;
            border-radius: var(--card-radius);
            padding: 20px 40px;
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            width: 100%;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .total-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        @media (max-width: 768px) {
            .cart-sidebar {
                position: relative;
                right: auto;
                top: auto;
                width: 100%;
                margin-top: 20px;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="kiosk-container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h1 class="text-white mb-2" style="font-size: 3rem; font-weight: 700;">
                        <i class="bi bi-droplet-fill me-3"></i>SparkleClean
                    </h1>
                    <p class="text-white-50 mb-0" style="font-size: 1.3rem;">Self-Service Kiosk</p>
                </div>

                <!-- Service Selection -->
                <div class="card shadow" style="border-radius: var(--card-radius);">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">
                            <i class="bi bi-gear-fill me-2 text-primary"></i>Select Service
                        </h3>
                        <div class="service-grid">
                            <div class="service-card" onclick="selectService('Wash', this, 150)">
                                <div class="service-icon text-primary">
                                    <i class="bi bi-water"></i>
                                </div>
                                <h4>Wash</h4>
                                <div class="service-price">₱150</div>
                            </div>
                            <div class="service-card" onclick="selectService('Dry', this, 100)">
                                <div class="service-icon text-info">
                                    <i class="bi bi-fan"></i>
                                </div>
                                <h4>Dry</h4>
                                <div class="service-price">₱100</div>
                            </div>
                            <div class="service-card" onclick="selectService('Wash & Dry', this, 220)">
                                <div class="service-icon text-success">
                                    <i class="bi bi-droplet-half"></i>
                                </div>
                                <h4>Wash & Dry</h4>
                                <div class="service-price">₱220</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add-ons -->
                <div class="card shadow mt-4" style="border-radius: var(--card-radius);">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">
                            <i class="bi bi-plus-circle-fill me-2 text-success"></i>Add-ons
                        </h3>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 border rounded" style="border-radius: var(--card-radius);">
                                    <i class="bi bi-spray-can text-primary me-3" style="font-size: 1.5rem;"></i>
                                    <div class="flex-grow-1">
                                        <h6>Fabcon</h6>
                                        <small>Softener - ₱30</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="qty-pill me-2" onclick="updateQty('fabcon', -1)">−</button>
                                        <span id="fabcon-qty" class="mx-2 fw-bold">0</span>
                                        <button type="button" class="qty-pill ms-2" onclick="updateQty('fabcon', 1)">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 border rounded" style="border-radius: var(--card-radius);">
                                    <i class="bi bi-bucket text-info me-3" style="font-size: 1.5rem;"></i>
                                    <div class="flex-grow-1">
                                        <h6>Detergent</h6>
                                        <small>Laundry soap - ₱25</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="qty-pill me-2" onclick="updateQty('detergent', -1)">−</button>
                                        <span id="detergent-qty" class="mx-2 fw-bold">0</span>
                                        <button type="button" class="qty-pill ms-2" onclick="updateQty('detergent', 1)">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center p-3 border rounded" style="border-radius: var(--card-radius);">
                                    <i class="bi bi-lightning-charge text-warning me-3" style="font-size: 1.5rem;"></i>
                                    <div class="flex-grow-1">
                                        <h6>Bleach</h6>
                                        <small>Whitener - ₱20</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="qty-pill me-2" onclick="updateQty('bleach', -1)">−</button>
                                        <span id="bleach-qty" class="mx-2 fw-bold">0</span>
                                        <button type="button" class="qty-pill ms-2" onclick="updateQty('bleach', 1)">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="card shadow mt-4" style="border-radius: var(--card-radius);">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">
                            <i class="bi bi-person-fill me-2 text-info"></i>Customer Information
                        </h3>
                        <form id="kioskForm" method="POST" action="{{ route('kiosk.submit') }}">
                            @csrf
                            <input type="hidden" name="service_type" id="serviceType" value="">
                            <input type="hidden" name="fabcon" id="fabcon" value="0">
                            <input type="hidden" name="detergent" id="detergent" value="0">
                            <input type="hidden" name="bleach" id="bleach" value="0">
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">Name</label>
                                <input type="text" name="customer_name" class="form-control customer-input" placeholder="Enter your full name" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">Phone Number</label>
                                <input type="tel" name="phone" class="form-control customer-input" placeholder="09xxxxxxxxx" required>
                            </div>
                            <button type="submit" class="submit-btn mb-3" id="submitBtn">
                                <i class="bi bi-check-lg me-2"></i>Submit Order (₱0)
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Cart Sidebar -->
            <div class="cart-sidebar">
                <h4 class="mb-3">
                    <i class="bi bi-cart4 me-2 text-primary"></i>Order Summary
                </h4>
                <div id="cartItems" class="mb-4" style="height: 300px; overflow-y: auto;">
                    <div class="text-muted text-center mt-4">
                        <i class="bi bi-cart-x fs-1 opacity-50 mb-2 d-block"></i>
                        <small>No items selected</small>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <span class="h5 mb-0">Total:</span>
                    <span class="total-price" id="totalPrice">₱0.00</span>
                </div>
                <div class="text-center text-muted small">
                    <i class="bi bi-credit-card me-1"></i>Cash payment at pickup
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedService = null;
        let servicePrice = 0;
        let addons = { fabcon: 0, detergent: 0, bleach: 0 };

        const addonPrices = { fabcon: 30, detergent: 25, bleach: 20 };

        function selectService(service, element, price) {
            selectedService = service;
            servicePrice = price;

            document.querySelectorAll('.service-card').forEach(card => card.classList.remove('active'));
            element.classList.add('active');

            document.getElementById('serviceType').value = service;
            updateCart();
        }

        function updateQty(addon, change) {
            addons[addon] = Math.max(0, addons[addon] + change);
            document.getElementById(addon).value = addons[addon];
            document.getElementById(addon + '-qty').textContent = addons[addon];
            updateCart();
        }

        function updateCart() {
            let total = servicePrice;
            let cartHtml = '';

            if (selectedService) {
                cartHtml += `
                    <div class="cart-item">
                        <span>${selectedService}</span>
                        <span>₱${servicePrice.toLocaleString()}</span>
                    </div>
                `;
            }

            for (let addon in addons) {
                if (addons[addon] > 0) {
                    const subtotal = addons[addon] * addonPrices[addon];
                    total += subtotal;
                    cartHtml += `
                        <div class="cart-item">
                            <span>${addon.charAt(0).toUpperCase() + addon.slice(1)} x${addons[addon]}</span>
                            <span>₱${subtotal.toLocaleString()}</span>
                        </div>
                    `;
                }
            }

            if (cartHtml === '') {
                cartHtml = '<div class="text-muted text-center mt-4"><i class="bi bi-cart-x fs-1 opacity-50 mb-2 d-block"></i><small>No items selected</small></div>';
            }

            document.getElementById('cartItems').innerHTML = cartHtml;
            document.getElementById('totalPrice').textContent = `₱${total.toLocaleString('.00')}`;
            document.getElementById('submitBtn').innerHTML = `<i class="bi bi-check-lg me-2"></i>Submit Order (₱${total.toLocaleString('.00')})`;

            // Enable/disable submit button based on validation
            const nameValue = document.querySelector('[name="customer_name"]').value;
            const phoneValue = document.querySelector('[name="phone"]').value;
            document.getElementById('submitBtn').disabled = total === 0 || !nameValue || !phoneValue;
        }

        // Real-time form validation
        document.querySelectorAll('input[name="customer_name"], input[name="phone"]').forEach(input => {
            input.addEventListener('input', updateCart);
        });
    </script>
</body>
</html>
