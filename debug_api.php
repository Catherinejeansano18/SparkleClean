<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\KioskController;

// Test the getPendingOrders API
$controller = new KioskController();
$request = Request::create('/kiosk/orders/pending', 'GET');

echo "=== Testing /kiosk/orders/pending API ===\n\n";

try {
    $response = $controller->getPendingOrders($request);
    echo "Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Content: " . $response->getContent() . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
