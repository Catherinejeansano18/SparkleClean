<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\KioskOrder;

echo "=== KIOSK ORDERS DEBUG ===\n\n";

$orders = KioskOrder::all();
echo "Total Orders: " . $orders->count() . "\n\n";

if ($orders->isEmpty()) {
    echo "No kiosk orders found in database.\n";
} else {
    echo "Orders:\n";
    foreach ($orders as $order) {
        echo "- ID: {$order->id}, UniqueID: {$order->unique_id}, Status: {$order->status}, Customer: {$order->customer_name}\n";
    }
}

echo "\n=== Checking 'Pending Approval' status ===\n";
$pending = KioskOrder::where('status', 'Pending Approval')->count();
echo "Pending Approval count: {$pending}\n";

$pendingOrders = KioskOrder::where('status', 'Pending Approval')->get();
foreach ($pendingOrders as $p) {
    echo "- Found: {$p->unique_id}\n";
}
