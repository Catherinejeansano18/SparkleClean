<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => getenv('DB_HOST'),
    'database'  => getenv('DB_DATABASE'),
    'username'  => getenv('DB_USERNAME'),
    'password'  => getenv('DB_PASSWORD'),
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix'    => '',
]);
$capsule->setEventDispatcher(new Illuminate\Events\Dispatcher(new Illuminate\Container\Container));
$capsule->setAsGlobal();
$capsule->bootEloquent();


Capsule::setEventDispatcher(new Illuminate\Events\Dispatcher);
Capsule::bootEloquent();

echo "=== STAFF DEBUG ===\n\n";
echo "Total Staff: " . App\Models\User::where('role', 'staff')->count() . "\n\n";

$staff = App\Models\User::where('role', 'staff')->latest()->get(['id', 'name', 'email', 'status', 'created_at']);
if ($staff->isEmpty()) {
    echo "❌ NO STAFF FOUND\n\n";
} else {
    echo "✅ STAFF LIST:\n";
    foreach ($staff as $user) {
        echo sprintf("ID: %d | %s | %s | %s | Created: %s\n",
            $user->id, $user->name, $user->email, $user->status, $user->created_at);
    }
}

echo "\n=== CREATE TEST STAFF ===\n";
App\Models\User::create([
    'name' => 'Test Staff Manual',
    'email' => 'test.staff.manual@sparkleclean.com',
    'password' => bcrypt('password'),
    'role' => 'staff',
    'status' => 'active',
]);

echo "✅ Test staff created! Check /admin/users\n";
echo "Login: test.staff.manual@sparkleclean.com / password\n\n";

echo "Run php artisan cache:clear && php artisan route:clear\n";
?>

