<?php
require_once __DIR__ . '/../config/init.php';

// Clear any previous output to prevent JSON corruption
if (ob_get_length()) ob_clean(); 
header('Content-Type: application/json');

// Security check
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

try {
    require_once __DIR__ . '/../config/db.php';

    // Auto-create bookings table if it doesn't exist
    $createTable = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        package_id INT NOT NULL,
        booking_date DATE NOT NULL,
        travelers INT NOT NULL DEFAULT 1,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending','confirmed','cancelled') DEFAULT 'confirmed',
        payment_status ENUM('pending','paid','refunded') DEFAULT 'paid',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->query($createTable);

    // --- SMART FIX FOR ARRAY SESSION ---
    $session_user = $_SESSION['user_id'];
    $user_id = is_array($session_user) ? (int)($session_user['id'] ?? 0) : (int)$session_user;

    // Get remaining Data
    $package_id = (int)($input['package_id'] ?? 0);
    $booking_date = $input['travel_date'] ?? '';
    $travelers = (int)($input['travelers'] ?? 1);
    $total_amount = (float)($input['total_price'] ?? 0);

    if ($package_id === 0 || empty($booking_date) || $user_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Missing or invalid booking details.']);
        exit;
    }

    // Save into database safely
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, package_id, booking_date, travelers, total_amount, payment_status, status) VALUES (?, ?, ?, ?, ?, 'paid', 'confirmed')");
    $stmt->bind_param("iisid", $user_id, $package_id, $booking_date, $travelers, $total_amount);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'booking_id' => $stmt->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database save failed: ' . $stmt->error]);
    }
    $stmt->close();

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'System error: ' . $e->getMessage()]);
}