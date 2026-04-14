<?php
require_once __DIR__ . '/../config/init.php';

$page_title = 'Edit Package';
include '../templates/header.php';
include '../templates/navbar.php';

$conn = null;
try {
    include '../config/db.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$package_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($package_id === 0) {
    header('Location: manage_packages.php');
    exit;
}

// Get package details
$stmt = $conn->prepare('SELECT * FROM packages WHERE id = ?');
$stmt->bind_param('i', $package_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();
$stmt->close();

if (!$package) {
    header('Location: manage_packages.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Invalid request.';
    } else {
        $title = isset($_POST['title']) ? trim($_POST['title']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $location = isset($_POST['location']) ? trim($_POST['location']) : '';
        $duration = isset($_POST['duration']) ? trim($_POST['duration']) : '';
        $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
        $image = isset($_POST['image']) ? trim($_POST['image']) : '';
        $highlights = isset($_POST['highlights']) ? trim($_POST['highlights']) : '';
        $itinerary = isset($_POST['itinerary']) ? trim($_POST['itinerary']) : '';
        $inclusions = isset($_POST['inclusions']) ? trim($_POST['inclusions']) : '';
        $exclusions = isset($_POST['exclusions']) ? trim($_POST['exclusions']) : '';
        $status = isset($_POST['status']) ? trim($_POST['status']) : 'active';

        if ($image !== '' && !filter_var($image, FILTER_VALIDATE_URL)) {
            $error = 'Please provide a valid image URL.';
        }

        if (empty($title) || empty($description) || empty($location) || empty($duration) || $price <= 0) {
            $error = 'Please fill in all required fields.';
        } elseif (empty($error)) {
            $stmt = $conn->prepare('UPDATE packages SET title = ?, description = ?, location = ?, duration = ?, price = ?, image = ?, highlights = ?, itinerary = ?, inclusions = ?, exclusions = ?, status = ? WHERE id = ?');
            $stmt->bind_param('ssssdssssssi', $title, $description, $location, $duration, $price, $image, $highlights, $itinerary, $inclusions, $exclusions, $status, $package_id);

            if ($stmt->execute()) {
                $success = 'Package updated successfully!';
                // Refresh package data
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $stmt = $conn->prepare('SELECT * FROM packages WHERE id = ?');
                $stmt->bind_param('i', $package_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $package = $result->fetch_assoc();
                $stmt->close();
            } else {
                $error = 'Failed to update package. Please try again.';
            }
            $stmt->close();
        }
    }
}
?>

<!-- Edit Package Section -->
<section class="tours" style="padding-top: 120px;">
    <div class="container">
        <a href="manage_packages.php" style="color: #667eea; text-decoration: none; margin-bottom: 2rem; display: inline-block;">← Back to Packages</a>

        <h2>Edit Package</h2>

        <?php if ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; border: 1px solid #f5c6cb;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; border: 1px solid #c3e6cb;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="contact-form" style="max-width: 800px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label for="title">Package Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($package['title']); ?>" required>
                </div>
                <div>
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($package['location']); ?>" required>
                </div>
            </div>

            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($package['description']); ?></textarea>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label for="duration">Duration *</label>
                    <input type="text" id="duration" name="duration" placeholder="e.g., 7 Days" value="<?php echo htmlspecialchars($package['duration']); ?>" required>
                </div>
                <div>
                    <label for="price">Price per Person *</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo $package['price']; ?>" required>
                </div>
            </div>

            <label for="image">Image URL</label>
            <input type="url" id="image" name="image" placeholder="https://example.com/image.jpg" value="<?php echo htmlspecialchars($package['image']); ?>">

            <label for="highlights">Highlights</label>
            <textarea id="highlights" name="highlights" rows="3" placeholder="Comma-separated highlights"><?php echo htmlspecialchars($package['highlights']); ?></textarea>

            <label for="itinerary">Itinerary</label>
            <textarea id="itinerary" name="itinerary" rows="4" placeholder="Day-by-day itinerary"><?php echo htmlspecialchars($package['itinerary']); ?></textarea>

            <label for="inclusions">Inclusions</label>
            <textarea id="inclusions" name="inclusions" rows="3" placeholder="What's included in the package"><?php echo htmlspecialchars($package['inclusions']); ?></textarea>

            <label for="exclusions">Exclusions</label>
            <textarea id="exclusions" name="exclusions" rows="3" placeholder="What's not included"><?php echo htmlspecialchars($package['exclusions']); ?></textarea>

            <div>
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="active" <?php echo $package['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $package['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <button type="submit" class="btn" style="width: 100%; text-align: center;">Update Package</button>
        </form>
    </div>
</section>

<?php include '../templates/footer.php'; ?>
