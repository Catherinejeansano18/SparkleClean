<?php
// Simple DB debug - no Eloquent needed
$host = '127.0.0.1';
$dbname = 'sparkleclean_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Connected to sparkleclean_db\n\n";

    // Count staff
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'staff'");
    $count = $stmt->fetchColumn();
    echo "Total Staff Records: $count\n\n";

    // List staff
    $stmt = $pdo->query("SELECT id, name, email, role, status, created_at FROM users WHERE role = 'staff' ORDER BY created_at DESC");
    $staff = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($staff)) {
        echo "❌ NO STAFF RECORDS FOUND\n\n";
    } else {
        echo "✅ STAFF RECORDS:\n";
        foreach ($staff as $row) {
            echo sprintf("ID: %d | %-20s | %-30s | %-8s | %s\n",
                $row['id'], $row['name'], $row['email'], $row['status'], $row['created_at']);
        }
    }

    // Create test staff if none exist
    if ($count == 0) {
        $test_email = 'test.staff.manual@sparkleclean.com';
        $test_name = 'Test Staff Manual';
        $test_pass = password_hash('password', PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status, created_at) VALUES (?, ?, ?, 'staff', 'active', NOW())");
        $stmt->execute([$test_name, $test_email, $test_pass]);

        echo "\n✅ TEST STAFF CREATED!\n";
        echo "Email: $test_email\n";
        echo "Password: password\n";
        echo "Visit /admin/users to see it!\n";
    }

} catch (PDOException $e) {
    echo "❌ DB Error: " . $e->getMessage() . "\n";
}
?>

