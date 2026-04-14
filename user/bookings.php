<?php
require_once __DIR__ . '/../config/init.php';

$page_title = 'My Bookings';
include '../templates/header.php';
include '../templates/navbar.php';

$conn = null;
try {
    include '../config/db.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user's bookings
$stmt = $conn->prepare('SELECT b.*, p.title, p.location, p.image FROM bookings b JOIN packages p ON b.package_id = p.id WHERE b.user_id = ? ORDER BY b.created_at DESC');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!-- My Bookings Section -->
<section class="tours" style="padding-top: 120px;">
    <div class="container">
        <h2>My Bookings</h2>

        <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #f0f0f0; margin-top: 2rem;">
            <?php if (empty($bookings)): ?>
                <p style="text-align: center; color: #666;">You haven't booked any packages yet.</p>
                <p style="text-align: center; margin-top: 1rem;">
                    <a href="../packages.php" class="btn">Browse Packages</a>
                </p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #eee;">
                            <th style="text-align: left; padding: 1rem;">Package</th>
                            <th style="text-align: left; padding: 1rem;">Location</th>
                            <th style="text-align: left; padding: 1rem;">Booking Date</th>
                            <th style="text-align: left; padding: 1rem;">Travelers</th>
                            <th style="text-align: left; padding: 1rem;">Total Amount</th>
                            <th style="text-align: left; padding: 1rem;">Status</th>
                            <th style="text-align: left; padding: 1rem;">Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 1rem;">
                                    <a href="../package_details.php?id=<?php echo $booking['package_id']; ?>" style="color: #667eea; text-decoration: none;">
                                        <?php echo htmlspecialchars($booking['title']); ?>
                                    </a>
                                </td>
                                <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['location']); ?></td>
                                <td style="padding: 1rem;"><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                                <td style="padding: 1rem;"><?php echo $booking['travelers']; ?></td>
                                <td style="padding: 1rem;">$<?php echo number_format($booking['total_amount'], 2); ?></td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.9rem; <?php 
                                        if ($booking['status'] === 'confirmed') {
                                            echo 'background: #d4edda; color: #155724;';
                                        } elseif ($booking['status'] === 'cancelled') {
                                            echo 'background: #f8d7da; color: #721c24;';
                                        } else {
                                            echo 'background: #fff3cd; color: #856404;';
                                        }
                                    ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.9rem; <?php 
                                        if ($booking['payment_status'] === 'paid') {
                                            echo 'background: #d4edda; color: #155724;';
                                        } else {
                                            echo 'background: #fff3cd; color: #856404;';
                                        }
                                    ?>">
                                        <?php echo ucfirst($booking['payment_status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <p style="margin-top: 2rem; text-align: center;">
            <a href="../packages.php" style="color: #667eea; text-decoration: none;">← Back to Packages</a>
        </p>
    </div>
</section>

<?php include '../templates/footer.php'; ?>
