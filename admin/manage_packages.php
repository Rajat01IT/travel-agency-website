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

if (!$conn) die('Database connection failed.');

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$msg_type = 'success';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $message = 'Invalid request.';
        $msg_type = 'danger';
    } else {
        // DELETE PACKAGE
        if (isset($_POST['delete_id'])) {
            $id = (int)$_POST['delete_id'];
            $stmt = $conn->prepare("DELETE FROM packages WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                if($stmt->execute()) {
                    $message = "Package deleted successfully.";
                } else {
                    $message = "Failed to delete package.";
                    $msg_type = 'danger';
                }
                $stmt->close();
            }
        }
        // UPDATE PRICE
        elseif (isset($_POST['update_price_id'])) {
            $id = (int)$_POST['update_price_id'];
            $price = (float)$_POST['price'];
            $stmt = $conn->prepare("UPDATE packages SET price = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("di", $price, $id);
                if($stmt->execute()) {
                    $message = "Price updated successfully.";
                } else {
                    $message = "Failed to update price.";
                    $msg_type = 'danger';
                }
                $stmt->close();
            }
        }
    }
}

// Fetch all packages with booking counts
$result = mysqli_query($conn, "SELECT p.*, COUNT(b.id) AS booking_count FROM packages p LEFT JOIN bookings b ON p.id = b.package_id GROUP BY p.id ORDER BY p.created_at DESC");
$packages = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - Admin</title>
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
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">Ghumo<span>.</span></a>
        <a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_packages.php" class="nav-link active"><i class="fas fa-box-open"></i> Manage Packages</a>
        <a href="package_bookings.php" class="nav-link"><i class="fas fa-users"></i> Package Bookings</a>
        <a href="add_package.php" class="nav-link"><i class="fas fa-plus-circle"></i> Add New Package</a>
        <div class="sidebar-footer">
            <a href="../logout.php" class="nav-link" style="padding:0; color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-gray-800 fw-bold">Manage Packages</h1>
            <a href="add_package.php" class="btn btn-primary shadow-sm"><i class="fas fa-plus me-2"></i>Add Package</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $msg_type; ?> shadow-sm">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <?php if(empty($packages)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open text-muted fs-1 mb-3"></i>
                        <h4>No Packages Found</h4>
                        <p class="text-muted">Start by adding a new travel package.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Package Info</th>
                                    <th>Location</th>
                                    <th>Bookings</th>
                                    <th>Update Price</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($packages as $pkg): ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo $pkg['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?php echo htmlspecialchars($pkg['image'] ?: '../assets/images/default.jpg'); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" onerror="this.src='https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=50&q=80'">
                                            <div>
                                                <div class="fw-bold"><?php echo htmlspecialchars($pkg['title']); ?></div>
                                                <small class="text-muted"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($pkg['duration']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($pkg['location']); ?></td>
                                    <td class="text-center fw-semibold"><?php echo (int)$pkg['booking_count']; ?></td>
                                    <td>
                                        <form method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <input type="hidden" name="update_price_id" value="<?php echo $pkg['id']; ?>">
                                            <input type="number" name="price" value="<?php echo $pkg['price']; ?>" class="form-control form-control-sm" style="width: 100px;">
                                            <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-save"></i></button>
                                        </form>
                                    </td>

                                    <td>
                                        <span class="badge <?php echo $pkg['status'] === 'active' ? 'bg-success' : 'bg-danger'; ?> rounded-pill">
                                            <?php echo ucfirst($pkg['status']); ?>
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <a href="package_bookings.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-outline-primary me-1" title="View bookings"><i class="fas fa-eye"></i></a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this package?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <input type="hidden" name="delete_id" value="<?php echo $pkg['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>