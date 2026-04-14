<?php
require_once __DIR__ . '/config/init.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$conn = null;
$package = null;

try {
    include 'config/db.php';
} catch(Exception $e) {
    error_log("DB Connection error: " . $e->getMessage());
}

$package_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if(!$package_id){
    header("Location: packages.php");
    exit;
}

// 1. FETCH FROM REAL DATABASE
if ($conn) {
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id=? AND status='active'");
    if ($stmt) {
        $stmt->bind_param("i", $package_id);
        $stmt->execute();
        $package = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// 2. FALLBACK: IF DB IS EMPTY
if (!$package) {
    $dummy_packages = [
        1 => [
            'id' => 1, 'title' => 'Bali Getaway', 'location' => 'Indonesia', 'duration' => '5 Days', 
            'price' => 25000, 'rating' => 4.8,
            'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80',
            'description' => "Experience the ultimate tropical paradise in Bali. Enjoy pristine beaches, lush rice terraces, and vibrant local culture that will leave you mesmerized. Perfect for couples and solo adventurers alike.",
            'itinerary' => json_encode([
                ['day' => 1, 'title' => 'Arrival & Welcome', 'details' => 'Arrive at Ngurah Rai International Airport. Private transfer to your luxury resort. Enjoy a traditional welcome dinner.'],
                ['day' => 2, 'title' => 'Ubud Cultural Tour', 'details' => 'Visit the Sacred Monkey Forest, explore the famous Tegalalang Rice Terraces, and shop at the local art market.'],
                ['day' => 3, 'title' => 'Beach Day & Water Sports', 'details' => 'Relax at Seminyak beach. Optional surfing lessons or snorkeling in crystal clear waters.']
            ]),
            'inclusions' => "4 Nights 5-Star Accommodation \n Daily Buffet Breakfast \n Private Airport Transfers \n Guided Ubud Tour",
            'exclusions' => "International Flights \n Personal Expenses \n Travel Insurance \n Visa Fees"
        ]
        // Adding fallback logic for demo if needed
    ];
    $package = $dummy_packages[$package_id] ?? $dummy_packages[1]; // Default to Bali if ID doesn't match
}

// Format Data securely for UI
$page_title = htmlspecialchars($package['title']);
$image = !empty($package['image']) ? htmlspecialchars($package['image']) : 'assets/images/default.jpg';
if (strpos($image, 'http') !== 0 && strpos($image, '//') !== 0 && !file_exists($image)) {
    $image = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80';
}

$rating = $package['rating'] ?? 4.8;
$fullStars = floor($rating);
$halfStar = ($rating - $fullStars) >= 0.5;

// SMART PARSING: Handle both JSON and normal text input from database
function parseList($data) {
    if (empty($data)) return [];
    $decoded = json_decode($data, true);
    if (is_array($decoded)) return $decoded;
    // If not JSON, split by new lines or commas
    $data = str_replace(',', "\n", $data);
    return array_filter(array_map('trim', explode("\n", $data)));
}

$inclusions = parseList($package['inclusions'] ?? '');
$exclusions = parseList($package['exclusions'] ?? '');

// Handle Itinerary (JSON array or plain text)
$itinerary_array = [];
$itinerary_text = "";
if (!empty($package['itinerary'])) {
    $decoded = json_decode($package['itinerary'], true);
    if (is_array($decoded)) {
        $itinerary_array = $decoded;
    } else {
        $itinerary_text = $package['itinerary'];
    }
}

require_once 'templates/header.php';
require_once 'templates/navbar.php';
?>

<section class="package-hero" style="height: 60vh; min-height: 400px; background-image: url('<?php echo $image; ?>'); background-size: cover; background-position: center; position: relative;">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to bottom, rgba(15,23,42,0.2), rgba(15,23,42,0.9));"></div>
    <div class="container" style="position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; padding-bottom: 60px;">
        <a href="packages.php" style="color: rgba(255,255,255,0.8); text-decoration: none; margin-bottom: 20px; display: inline-block; font-weight: 500;"><i class="fas fa-arrow-left"></i> Back to Packages</a>
        <h1 class="reveal" style="color: white; font-size: 3.5rem; margin-bottom: 15px; text-shadow: 0 4px 20px rgba(0,0,0,0.5);"><?php echo htmlspecialchars($package['title']); ?></h1>
        <div class="reveal delay-1" style="display: flex; flex-wrap: wrap; gap: 20px; color: #e2e8f0; font-size: 1.1rem; align-items: center;">
            <span><i class="fas fa-map-marker-alt" style="color: #60a5fa;"></i> <?php echo htmlspecialchars($package['location']); ?></span>
            <span><i class="fas fa-clock" style="color: #60a5fa;"></i> <?php echo htmlspecialchars($package['duration']); ?></span>
            <div style="color: #fbbf24; letter-spacing: 2px;">
                <?php for($i=1; $i<=5; $i++) echo ($i <= $fullStars) ? "★" : (($i == $fullStars + 1 && $halfStar) ? "⯪" : "☆"); ?>
                <span style="color: #e2e8f0; letter-spacing: 0; font-size: 0.9rem;">(<?php echo number_format($rating,1); ?> Reviews)</span>
            </div>
        </div>
    </div>
</section>

<section style="padding: 60px 0; background: #f8fafc;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; align-items: start;">
            
            <div class="details-main reveal delay-1" style="display: flex; flex-direction: column; gap: 40px;">
                
                <div class="card" style="padding: 40px;">
                    <h2 style="font-size: 1.8rem; margin-bottom: 20px; color: var(--dark); border-bottom: 2px solid var(--primary-soft); padding-bottom: 10px;">About This Adventure</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text);">
                        <?php echo nl2br(htmlspecialchars($package['description'])); ?>
                    </p>
                </div>

                <div class="card" style="padding: 40px;">
                    <h2 style="font-size: 1.8rem; margin-bottom: 30px; color: var(--dark); border-bottom: 2px solid var(--primary-soft); padding-bottom: 10px;">Package Details</h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        
                        <div style="background: #f0fdf4; padding: 25px; border-radius: 16px; border: 1px solid #bbf7d0;">
                            <h3 style="color: #166534; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;"><i class="fas fa-check-circle"></i> What's Included</h3>
                            <ul style="list-style: none; padding: 0; color: #15803d; line-height: 1.8;">
                                <?php if(!empty($inclusions)): ?>
                                    <?php foreach($inclusions as $item) echo "<li style='margin-bottom:10px; display:flex; gap:10px;'><i class='fas fa-check' style='margin-top:6px;'></i> <span>" . htmlspecialchars($item) . "</span></li>"; ?>
                                <?php else: ?>
                                    <li>✓ Accommodations</li>
                                    <li>✓ Standard Meals</li>
                                    <li>✓ Guided Tours</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        
                        <div style="background: #fef2f2; padding: 25px; border-radius: 16px; border: 1px solid #fecaca;">
                            <h3 style="color: #991b1b; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;"><i class="fas fa-times-circle"></i> Not Included</h3>
                            <ul style="list-style: none; padding: 0; color: #b91c1c; line-height: 1.8;">
                                <?php if(!empty($exclusions)): ?>
                                    <?php foreach($exclusions as $item) echo "<li style='margin-bottom:10px; display:flex; gap:10px;'><i class='fas fa-times' style='margin-top:6px;'></i> <span>" . htmlspecialchars($item) . "</span></li>"; ?>
                                <?php else: ?>
                                    <li>✕ International Flights</li>
                                    <li>✕ Personal Expenses</li>
                                    <li>✕ Travel Insurance</li>
                                <?php endif; ?>
                            </ul>
                        </div>

                    </div>
                </div>

                <div class="card" style="padding: 40px;">
                    <h2 style="font-size: 1.8rem; margin-bottom: 30px; color: var(--dark); border-bottom: 2px solid var(--primary-soft); padding-bottom: 10px;">Daily Itinerary</h2>
                    
                    <?php if(!empty($itinerary_array)): ?>
                        <div style="position: relative; border-left: 2px dashed #cbd5e1; padding-left: 30px; margin-left: 10px;">
                            <?php foreach($itinerary_array as $day): ?>
                            <div style="position: relative; margin-bottom: 30px; background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <div style="position: absolute; left: -41px; top: 20px; width: 20px; height: 20px; background: var(--primary); border-radius: 50%; border: 4px solid white; box-shadow: 0 0 0 2px var(--primary-light);"></div>
                                <h4 style="color: var(--primary); font-size: 1.2rem; margin-bottom: 10px; display:flex; align-items:center; gap:10px;">
                                    <span style="background: var(--primary); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.9rem;">Day <?php echo htmlspecialchars($day['day'] ?? ''); ?></span>
                                    <?php echo htmlspecialchars($day['title'] ?? ''); ?>
                                </h4>
                                <p style="color: var(--text); line-height: 1.6; margin: 0;"><?php echo nl2br(htmlspecialchars($day['details'] ?? '')); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif(!empty($itinerary_text)): ?>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text);">
                            <?php echo nl2br(htmlspecialchars($itinerary_text)); ?>
                        </p>
                    <?php else: ?>
                        <p style="color: var(--text);">Detailed itinerary will be shared upon booking inquiry.</p>
                    <?php endif; ?>
                </div>

            </div>

            <aside class="details-sidebar reveal delay-2">
                <div class="card" style="position: sticky; top: 100px; padding: 35px; border: 2px solid var(--primary-soft);">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <span style="color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Total Price</span>
                        <h2 style="font-size: 2.8rem; color: var(--primary); margin: 10px 0; font-weight: 800;">₹<?php echo number_format($package['price'], 0); ?></h2>
                        <span style="color: #64748b;">per person</span>
                    </div>

                    <a href="<?php echo isset($_SESSION['user_id']) ? 'user/book.php?package_id='.$package_id : 'user/login.php'; ?>" 
                       class="btn btn-primary" style="width: 100%; text-align: center; font-size: 1.1rem; padding: 15px; border-radius: 12px; margin-bottom: 15px; box-shadow: 0 10px 20px rgba(79,140,255,0.3);">
                        Proceed To Book
                    </a>

                    <a href="contact.php" class="btn btn-outline" style="width: 100%; text-align: center; padding: 15px; border-radius: 12px;">
                        <i class="fas fa-headset"></i> Ask a Question
                    </a>
                    
                    <div style="margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 20px; text-align: center;">
                        <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 10px;">Secure Payment Processing by</p>
                        <div style="display: flex; justify-content: center; gap: 15px; color: #94a3b8; font-size: 1.5rem;">
                            <i class="fab fa-stripe" style="color: #6366f1;"></i>
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
</script>

<?php require_once 'templates/footer.php'; ?>