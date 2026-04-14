<?php
require_once __DIR__ . '/../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Booking Successful';
include '../templates/header.php';
include '../templates/navbar.php';

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
?>

<section style="padding: 150px 0; text-align: center; background: #f8fafc; min-height: 80vh;">
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white;">
            
            <div style="width: 80px; height: 80px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 20px;">
                <i class="fas fa-check"></i>
            </div>
            
            <h1 style="color: var(--dark); font-weight: 800; margin-bottom: 15px;">Payment Successful!</h1>
            <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 30px;">Your travel package has been booked successfully. Pack your bags, adventure awaits!</p>
            
            <?php if($booking_id > 0): ?>
                <p style="background: #f1f5f9; padding: 15px; border-radius: 10px; font-weight: bold; color: var(--dark); margin-bottom: 30px; font-size: 1.2rem;">
                    Booking ID: <span style="color: var(--primary);">#TRV-<?php echo 1000 + $booking_id; ?></span>
                </p>
            <?php endif; ?>
            
            <div style="display: flex; justify-content: center; gap: 15px;">
                <a href="bookings.php" class="btn btn-primary" style="padding: 12px 30px; border-radius: 50px;"><i class="fas fa-list"></i> View My Bookings</a>
                <a href="../packages.php" class="btn btn-outline" style="padding: 12px 30px; border-radius: 50px;">Explore More</a>
            </div>

        </div>
    </div>
</section>

<?php include '../templates/footer.php'; ?>