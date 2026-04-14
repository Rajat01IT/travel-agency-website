<?php
require_once __DIR__ . '/../config/init.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Complete Your Booking';
include '../templates/header.php';
include '../templates/navbar.php';

$package_id = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;
$package = null;
$error = '';

if ($package_id > 0) {
    try {
        include '../config/db.php';
        $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ? AND status = 'active'");
        $stmt->bind_param('i', $package_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $package = $result->fetch_assoc();
        } else {
            $error = "Package not found or is no longer available.";
        }
        $stmt->close();
    } catch (Exception $e) {
        $error = "Database error. Please try again later.";
    }
}

if (!$package && empty($error)) {
    $package = [
        'id' => $package_id, 'title' => 'Premium Gateway', 'location' => 'Global', 
        'duration' => '5 Days', 'price' => 25000, 
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'
    ];
}
?>

<section class="booking-section" style="padding: 120px 0 60px; background: #f8fafc; min-height: 80vh;">
    <div class="container">
        <?php if ($error && !$package): ?>
            <div class="card" style="text-align: center; max-width: 600px; margin: auto; padding: 50px;">
                <h2 style="color: var(--dark); margin-bottom: 10px;">Oops!</h2>
                <p style="color: #64748b; font-size: 1.1rem; margin-bottom: 25px;"><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php elseif ($package): ?>
            
            <div style="max-width: 800px; margin: 0 auto 30px; text-align: center; display: flex; justify-content: center; align-items: center; gap: 15px; font-weight: bold; color: var(--text);">
                <div id="nav-step-1" style="color: var(--primary);"><i class="fas fa-user-edit"></i> 1. Travel Details</div>
                <div style="width: 50px; height: 2px; background: #cbd5e1;"></div>
                <div id="nav-step-2" style="color: #cbd5e1;"><i class="fas fa-qrcode"></i> 2. UPI Payment</div>
            </div>

            <div class="details-grid" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 40px; align-items: start;">
                <div>
                    <form id="booking-form">
                        <div id="step-1-container" class="card" style="padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: white;">
                            <h2 style="font-size: 1.8rem; color: var(--dark); border-bottom: 2px solid var(--primary-soft); padding-bottom: 10px; margin-bottom: 20px;">Traveler Details</h2>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: var(--dark); margin-bottom: 8px; display: block;">Travel Date *</label>
                                    <input type="date" id="travel_date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                </div>
                                <div class="form-group">
                                    <label style="font-weight: 600; color: var(--dark); margin-bottom: 8px; display: block;">Number of People *</label>
                                    <input type="number" id="travelers" min="1" max="20" value="1" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: var(--dark); margin-bottom: 8px; display: block;">Phone Number *</label>
                                <input type="tel" id="contact_phone" required style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px;">
                            </div>
                        </div>

                        <div id="step-2-container" class="card" style="padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: white; display: none;">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--primary-soft); padding-bottom: 10px; margin-bottom: 20px;">
                                <h2 style="font-size: 1.8rem; color: var(--dark); margin: 0;">Payment Information</h2>
                                <button type="button" id="back-to-step-1" style="background: none; border: none; color: var(--primary); cursor: pointer; font-weight: bold;"><i class="fas fa-arrow-left"></i> Edit Details</button>
                            </div>
                            
                            <div style="text-align: center; padding: 20px 0;">
                                <div style="background: #f8fafc; padding: 30px; border-radius: 16px; border: 1px dashed #cbd5e1; display: inline-block; margin-bottom: 30px;">
                                    <p style="font-weight: bold; color: var(--dark); margin-bottom: 15px;">Scan QR to Pay</p>
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=ghumo@okaxis&pn=GhumoTravels" style="width: 150px; height: 150px; border-radius: 10px;">
                                </div>
                                <div class="form-group" style="text-align: left;">
                                    <label style="font-weight: 600; color: var(--dark); margin-bottom: 8px; display: block;">Enter UPI ID</label>
                                    <input type="text" id="upi_id" placeholder="username@upi" style="width: 100%; padding: 15px; border: 1px solid #cbd5e1; border-radius: 8px; text-align: center;">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <aside class="card" style="position: sticky; top: 100px; padding: 30px; border-radius: 16px; border: 2px solid var(--primary-soft); background: white;">
                    <h3 style="font-size: 1.4rem; margin-bottom: 20px;">Booking Summary</h3>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text);">
                        <span>Base Price (per person)</span>
                        <span>₹<?php echo number_format($package['price']); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text);">
                        <span>Travelers</span>
                        <span id="summary-travelers">1 Person(s)</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #cbd5e1; font-weight: 800; font-size: 1.4rem; color: var(--dark);">
                        <span>Total Amount</span>
                        <span id="summary-total">₹<?php echo number_format($package['price']); ?></span>
                    </div>

                    <button type="button" id="main-action-button" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 30px; font-size: 1.1rem; padding: 15px; border-radius: 10px;">
                        Proceed to Payment <i class="fas fa-arrow-right"></i>
                    </button>
                    <p id="error-message" style="color: #ef4444; text-align: center; margin-top: 15px; font-weight: bold;"></p>
                </aside>

            </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const basePrice = <?php echo isset($package['price']) ? $package['price'] : 0; ?>;
    let currentTotal = basePrice;
    let currentStep = 1;

    const travelersInput = document.getElementById('travelers');
    const summaryTravelers = document.getElementById('summary-travelers');
    const summaryTotal = document.getElementById('summary-total');
    const actionButton = document.getElementById('main-action-button');
    const errorMessage = document.getElementById('error-message');
    const upiIdInput = document.getElementById('upi_id');

    if(travelersInput) {
        travelersInput.addEventListener('input', () => {
            let num = parseInt(travelersInput.value) || 1;
            if (num > 20) num = 20; 
            currentTotal = basePrice * num;
            summaryTravelers.textContent = num + ' Person(s)';
            summaryTotal.textContent = '₹' + currentTotal.toLocaleString('en-IN');
            if (currentStep === 2) actionButton.innerHTML = `<i class="fas fa-shield-alt"></i> Verify & Pay ₹${currentTotal.toLocaleString('en-IN')}`;
        });
    }

    document.getElementById('back-to-step-1').addEventListener('click', () => {
        currentStep = 1;
        document.getElementById('step-2-container').style.display = 'none';
        document.getElementById('step-1-container').style.display = 'block';
        actionButton.innerHTML = `Proceed to Payment <i class="fas fa-arrow-right"></i>`;
        actionButton.style.background = "var(--primary)";
    });

    if (actionButton) {
        actionButton.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentStep === 1) {
                if(!document.getElementById('travel_date').value || !document.getElementById('contact_phone').value) {
                    errorMessage.textContent = "Please fill in the Travel Date and Phone Number to proceed.";
                    return;
                }
                errorMessage.textContent = '';
                currentStep = 2;
                document.getElementById('step-1-container').style.display = 'none';
                document.getElementById('step-2-container').style.display = 'block';
                actionButton.innerHTML = `<i class="fas fa-shield-alt"></i> Verify & Pay ₹${currentTotal.toLocaleString('en-IN')}`;
                actionButton.style.background = "#10b981"; 
            } 
            else if (currentStep === 2) {
                if(upiIdInput.value.trim() === '') {
                    errorMessage.textContent = "Please enter your UPI ID or scan the QR code.";
                    return;
                }

                // MAGIC HAPPENS HERE: Save to Database!
                errorMessage.textContent = '';
                actionButton.disabled = true;
                actionButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing UPI...';
                
                setTimeout(async () => {
                    try {
                        const response = await fetch('save_booking.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                package_id: <?php echo $package_id; ?>,
                                travel_date: document.getElementById('travel_date').value,
                                travelers: document.getElementById('travelers').value,
                                phone: document.getElementById('contact_phone').value,
                                total_price: currentTotal
                            })
                        });
                        
                        const result = await response.json();
                        if(result.success) {
                            window.location.href = `booking-success.php?booking_id=${result.booking_id}`;
                        } else {
                            errorMessage.textContent = result.message || "Failed to save booking.";
                            actionButton.disabled = false;
                        }
                    } catch (error) {
                        errorMessage.textContent = "Server error occurred.";
                        actionButton.disabled = false;
                    }
                }, 2000);
            }
        });
    }
});
</script>

<?php include '../templates/footer.php'; ?>