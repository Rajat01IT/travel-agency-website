<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../vendor/autoload.php'; 

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'You must be logged in to book.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$package_id = isset($input['package_id']) ? (int)$input['package_id'] : 0;
$travelers = isset($input['travelers']) ? (int)$input['travelers'] : 1;

if ($package_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid package ID.']);
    exit;
}

try {
    include '../config/db.php';
    require_once '../config/stripe.php';

    // 1. Try to fetch from real database
    $package = null;
    if ($conn) {
        $stmt = $conn->prepare("SELECT title, price FROM packages WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('i', $package_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $package = $result->fetch_assoc();
            }
            $stmt->close();
        }
    }

    // 2. Fallback if DB is empty (Matches your index.php and book.php demo data)
    if (!$package) {
        $dummy_packages = [
            1 => ['title' => 'Bali Getaway', 'price' => 25000],
            2 => ['title' => 'Swiss Alps', 'price' => 85000],
            3 => ['title' => 'Maldives Resort', 'price' => 60000]
        ];
        
        if (isset($dummy_packages[$package_id])) {
            $package = $dummy_packages[$package_id];
        } else {
            // Default fallback if ID doesn't match
            $package = ['title' => 'Premium Gateway', 'price' => 25000];
        }
    }

    // Price in paisa/cents for Stripe
    $price_in_cents = $package['price'] * 100;

    // IMPORTANT: Check if Keys are still dummy
    if (strpos(STRIPE_SECRET_KEY, 'YOUR_SECRET_KEY') !== false) {
        throw new Exception("Please enter your REAL Stripe keys in config/stripe.php");
    }

    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'inr',
                'product_data' => [
                    'name' => $package['title'],
                ],
                'unit_amount' => $price_in_cents,
            ],
            'quantity' => $travelers,
        ]],
        'mode' => 'payment',
        'success_url' => $base_url . '/booking-success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => $base_url . '/booking-cancel.php',
        'metadata' => [
            'package_id' => $package_id,
            'user_id' => $_SESSION['user_id'],
            'travelers' => $travelers,
            'travel_date' => $input['travel_date'] ?? '',
            'phone' => $input['phone'] ?? ''
        ]
    ]);

    echo json_encode(['id' => $checkout_session->id]);

} catch (Exception $e) {
    http_response_code(500);
    error_log("Stripe Session Creation Failed: " . $e->getMessage());
    echo json_encode(['error' => $e->getMessage()]);
}