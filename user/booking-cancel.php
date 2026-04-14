<?php
require_once __DIR__ . '/../config/init.php';

$page_title = 'Booking Cancelled';
include '../templates/header.php';
include '../templates/navbar.php';
?>

<section class="tours" style="padding-top: 140px; text-align: center; min-height: 80vh;">
    <div class="container">
        <div class="card" style="max-width: 600px; margin: auto;">
            <div style="font-size: 5rem; color: #f56565;">✕</div>
            <h1 style="color: var(--dark); margin-top: 1rem;">Payment Cancelled</h1>
            <p style="font-size: 1.1rem; margin-top: 1rem;">Your payment was not completed. You have not been charged. Please try again or contact support if you face any issues.</p>
            <a href="../packages.php" class="btn btn-outline" style="margin-top: 2rem;">Return to Packages</a>
        </div>
    </div>
</section>

<?php include '../templates/footer.php'; ?>