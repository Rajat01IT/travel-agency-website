<?php
require_once __DIR__ . '/../config/init.php';

$conn = null;
try {
    include '../config/db.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
}

// Flexible Admin authentication check
if (!isset($_SESSION['admin_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Invalid request.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $image = trim($_POST['image'] ?? '');
        $highlights = trim($_POST['highlights'] ?? '');
        $itinerary = trim($_POST['itinerary'] ?? '');
        $inclusions = trim($_POST['inclusions'] ?? '');
        $exclusions = trim($_POST['exclusions'] ?? '');

        if (empty($title) || empty($description) || empty($location) || empty($duration) || $price <= 0) {
            $error = 'Please fill in all required fields.';
        } else {
            $stmt = $conn->prepare('INSERT INTO packages (title, description, location, duration, price, image, highlights, itinerary, inclusions, exclusions) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssdsssss', $title, $description, $location, $duration, $price, $image, $highlights, $itinerary, $inclusions, $exclusions);
            if ($stmt->execute()) {
                $success = 'Package added successfully!';
            } else {
                $error = 'Failed to add package.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Package - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #0f172a; --sidebar-hover: #1e293b; --primary: #6366f1; --bg-color: #f8f9fc; }
        body { background: var(--bg-color); min-height: 100vh; overflow-x: hidden; }
        
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; padding: 20px 0; display: flex; flex-direction: column; position: fixed; height: 100vh; top: 0; left: 0; z-index: 9999; }
        .sidebar-brand { font-size: 1.8rem; font-weight: 800; padding: 0 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; text-decoration: none; color: white; display: block;}
        .sidebar-brand span { color: var(--primary); }
        .nav-link { display: flex; align-items: center; padding: 15px 30px; color: #cbd5e1; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .nav-link i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.2rem; }
        .nav-link:hover, .nav-link.active { background: var(--sidebar-hover); color: white; border-left: 4px solid var(--primary); }
        .sidebar-footer { margin-top: auto; padding: 20px 30px; border-top: 1px solid rgba(255,255,255,0.1); }
        
        .main-content { padding: 40px; margin-left: 280px; width: calc(100% - 280px); }

        .card { border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
        .card-header { background-color: #fff; border-bottom: 1px solid #f1f5f9; padding: 1.25rem; font-weight: bold; color: var(--primary); border-radius: 12px 12px 0 0 !important; }
        .img-preview-box { width: 100%; height: 200px; background-color: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
        .img-preview-box img { width: 100%; height: 100%; object-fit: cover; display: none; }
        .img-preview-box.has-image img { display: block; }
        .img-preview-box.has-image .placeholder-text { display: none; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">Ghumo<span>.</span></a>
        <a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_packages.php" class="nav-link"><i class="fas fa-box-open"></i> Manage Packages</a>
        <a href="package_bookings.php" class="nav-link"><i class="fas fa-users"></i> Package Bookings</a>
        <a href="add_package.php" class="nav-link active"><i class="fas fa-plus-circle"></i> Add New Package</a>
        <div class="sidebar-footer">
            <a href="../logout.php" class="nav-link" style="padding:0; color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Add New Package</h1>
                <p class="text-muted small mb-0">Create a new travel package for your customers.</p>
            </div>
            <a href="manage_packages.php" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger shadow-sm"><i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success shadow-sm"><i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header"><i class="fas fa-info-circle me-2"></i>Basic Information</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Package Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Location <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="location" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Duration <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="duration" placeholder="e.g. 5 Days" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Price per Person (₹) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="price" min="0" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="description" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header"><i class="fas fa-list me-2"></i>Itinerary & Details</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Itinerary (Day by Day)</label>
                                <textarea class="form-control" name="itinerary" rows="4"></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-success fw-bold">Inclusions (Comma separated)</label>
                                    <textarea class="form-control" name="inclusions" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-danger fw-bold">Exclusions (Comma separated)</label>
                                    <textarea class="form-control" name="exclusions" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div style="position: sticky; top: 40px;">
                        <div class="card">
                            <div class="card-header"><i class="fas fa-image me-2"></i>Media</div>
                            <div class="card-body">
                                <div class="img-preview-box mb-3" id="imagePreview">
                                    <div class="placeholder-text text-center text-muted">
                                        <i class="fas fa-cloud-upload-alt fs-2 mb-2"></i><br>Image Preview
                                    </div>
                                    <img src="" alt="Preview">
                                </div>
                                <label class="form-label fw-bold">Image URL</label>
                                <input type="url" class="form-control" name="image" placeholder="https://..." oninput="previewImage(this.value)">
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-save me-2"></i> Save Package</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

<script>
function previewImage(url) {
    const box = document.getElementById('imagePreview');
    const img = box.querySelector('img');
    if (url.length > 5) {
        img.src = url;
        box.classList.add('has-image');
    } else {
        img.src = '';
        box.classList.remove('has-image');
    }
}
</script>
</body>
</html>