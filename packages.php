<?php
require_once __DIR__ . '/config/init.php';

$conn = null;
try {
    include 'config/db.php';
} catch(Exception $e) {
    error_log($e->getMessage());
}

$per_page = 6;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

// Categories for UI and filtering
$allowed_categories = ['beach', 'mountain', 'adventure', 'luxury', 'budget', 'family'];
$category = strtolower(trim($_GET['category'] ?? 'all'));
$use_category_filter = ($category !== 'all' && in_array($category, $allowed_categories));

$packages = [];
$total_packages = 0;

if ($conn) {
    // Get total count for pagination
    $count_query = "SELECT COUNT(*) as total FROM packages WHERE status = 'active'";
    if ($use_category_filter) {
        $count_query .= " AND title LIKE '%" . $conn->real_escape_string($category) . "%'";
    }
    $total_result = $conn->query($count_query);
    $total_packages = $total_result ? $total_result->fetch_assoc()['total'] : 0;

    // Fetch packages
    if ($use_category_filter) {
        $query = "SELECT * FROM packages WHERE status = 'active' AND title LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?";
        $cat_param = "%" . $category . "%";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sii", $cat_param, $per_page, $offset);
    } else {
        $query = "SELECT * FROM packages WHERE status = 'active' ORDER BY id DESC LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $per_page, $offset);
    }

    if ($stmt) {
        $stmt->execute();
        $packages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

$total_pages = ceil($total_packages / $per_page);

$page_title = "Explore Packages";
include 'templates/header.php';
include 'templates/navbar.php';
?>

<section class="hero" style="height: 50vh; min-height: 400px; background-image: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
    <div class="container text-center" style="position: relative; z-index: 2; padding-top: 80px;">
        <h1 class="reveal" style="font-size: 3.5rem;">Find Your Perfect Gateway</h1>
        <p class="reveal delay-1">Explore our handpicked destinations tailored just for you.</p>
    </div>
</section>

<section class="tours" style="padding: 60px 0; background: var(--light);">
    <div class="container">
        
        <div class="reveal delay-1" style="text-align: center; margin-bottom: 40px; display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
            <a href="packages.php?category=all" class="btn <?php echo $category === 'all' ? 'btn-primary' : 'btn-outline'; ?>" style="padding: 8px 20px; border-radius: 30px;">All</a>
            <?php foreach($allowed_categories as $cat): ?>
                <a href="packages.php?category=<?php echo $cat; ?>" class="btn <?php echo $category === $cat ? 'btn-primary' : 'btn-outline'; ?>" style="padding: 8px 20px; border-radius: 30px; text-transform: capitalize;">
                    <?php echo $cat; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="tours-grid">
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $index => $pkg): 
                    $image = !empty($pkg['image']) ? htmlspecialchars($pkg['image']) : 'assets/images/default.jpg';
                    if (strpos($image, 'http') !== 0 && strpos($image, '//') !== 0 && !file_exists($image)) {
                        $image = 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'; // Fallback premium image
                    }
                    $delay = ($index % 3) + 1; // For staggered animation
                ?>
                <div class="tour-card reveal delay-<?php echo $delay; ?>">
                    <div class="tour-image" style="height: 250px;">
                        <img src="<?php echo $image; ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='assets/images/default.jpg'" alt="<?php echo htmlspecialchars($pkg['title']); ?>">
                    </div>
                    <div class="tour-content" style="padding: 25px;">
                        <h3 style="font-size: 1.4rem; margin-bottom: 10px;"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                        <p style="color: #64748b; margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> <?php echo htmlspecialchars($pkg['location']); ?> • <i class="fas fa-clock" style="color: var(--primary);"></i> <?php echo htmlspecialchars($pkg['duration']); ?></p>
                        
                        <div class="tour-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                            <div class="tour-price" style="font-size: 1.5rem; font-weight: 700; color: var(--dark);">
                                ₹<?php echo number_format($pkg['price']); ?>
                            </div>
                            <a href="package_details.php?id=<?php echo $pkg['id']; ?>" class="btn btn-primary" style="padding: 10px 20px;">Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card reveal" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 20px;"></i>
                    <h2>No packages found</h2>
                    <p style="color: #64748b;">Try selecting a different category or check back later.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="reveal" style="text-align: center; margin-top: 50px; display: flex; justify-content: center; gap: 10px;">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&category=<?php echo $category; ?>" class="btn btn-outline">Previous</a>
            <?php endif; ?>
            
            <span class="btn" style="background: var(--primary-soft); color: var(--primary); font-weight: bold; pointer-events: none;">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&category=<?php echo $category; ?>" class="btn btn-outline">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<script>
    // Smooth scroll reveal logic
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('active');
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

<?php include 'templates/footer.php'; ?>