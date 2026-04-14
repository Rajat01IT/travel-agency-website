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

$package_id = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;

$packages = [];
$packages_result = $conn->query('SELECT id, title FROM packages ORDER BY title ASC');
if ($packages_result) {
    $packages = $packages_result->fetch_all(MYSQLI_ASSOC);
}

$package = null;
if ($package_id > 0) {
    $stmt = $conn->prepare('SELECT id, title, location FROM packages WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('i', $package_id);
        $stmt->execute();
        $package_result = $stmt->get_result();
        $package = $package_result->fetch_assoc();
        $stmt->close();
    }
}

$bookings = [];
$booking_query = 'SELECT b.id, b.booking_date, b.travelers, b.total_amount, b.payment_status, b.status, u.name AS user_name, u.email AS user_email, p.title AS package_title FROM bookings b JOIN users u ON b.user_id = u.id JOIN packages p ON b.package_id = p.id';
if ($package_id > 0 && $package) {
    $booking_query .= ' WHERE b.package_id = ?';
}
$booking_query .= ' ORDER BY b.created_at DESC';

$stmt = $conn->prepare($booking_query);
if ($stmt) {
    if ($package_id > 0 && $package) {
        $stmt->bind_param('i', $package_id);
    }
    $stmt->execute();
    $bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Bookings - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #0f172a; --sidebar-hover: #1e293b; --primary: #6366f1; --bg-color: #f8f9fc; }
        body { background: var(--bg-color); min-height: 100vh; overflow-x: hidden; }
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; padding: 20px 0; display: flex; flex-direction: column; position: fixed; height: 100vh; top: 0; left: 0; z-index: 9999; }
        .sidebar-brand { font-size: 1.8rem; font-weight: 800; padding: 0 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; text-decoration: none; color: white; display: block; }
        .sidebar-brand span { color: var(--primary); }
        .nav-link { display: flex; align-items: center; padding: 15px 30px; color: #cbd5e1; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .nav-link i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.2rem; }
        .nav-link:hover, .nav-link.active { background: var(--sidebar-hover); color: white; border-left: 4px solid var(--primary); }
        .sidebar-footer { margin-top: auto; padding: 20px 30px; border-top: 1px solid rgba(255,255,255,0.1); }
        .main-content { padding: 40px; margin-left: 280px; width: calc(100% - 280px); }
        .table th, .table td { vertical-align: middle; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">Ghumo<span>.</span></a>
        <a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_packages.php" class="nav-link"><i class="fas fa-box-open"></i> Manage Packages</a>
        <a href="package_bookings.php" class="nav-link active"><i class="fas fa-users"></i> Package Bookings</a>
        <a href="add_package.php" class="nav-link"><i class="fas fa-plus-circle"></i> Add New Package</a>
        <div class="sidebar-footer">
            <a href="../logout.php" class="nav-link" style="padding:0; color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="h3 text-gray-800 fw-bold">
                    <?php echo $package ? 'Bookings for "' . htmlspecialchars($package['title']) . '"' : 'All Package Bookings'; ?>
                </h1>
                <?php if ($package): ?>
                    <p class="text-muted mb-0">Location: <?php echo htmlspecialchars($package['location']); ?></p>
                <?php endif; ?>
                <p class="text-muted mb-0"><?php echo count($bookings); ?> booking<?php echo count($bookings) === 1 ? '' : 's'; ?> found</p>
            </div>
            <a href="manage_packages.php" class="btn btn-outline-secondary btn-sm shadow-sm"><i class="fas fa-arrow-left me-2"></i>Back to Packages</a>
        </div>

        <form method="GET" class="row g-3 mb-4 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="package_id">Filter by Package</label>
                <select id="package_id" name="package_id" class="form-select">
                    <option value="0">All Packages</option>
                    <?php foreach ($packages as $pkg_option): ?>
                        <option value="<?php echo $pkg_option['id']; ?>" <?php echo $pkg_option['id'] === $package_id ? 'selected' : ''; ?>><?php echo htmlspecialchars($pkg_option['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <?php if (empty($bookings)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-check text-muted fs-1 mb-3"></i>
                        <h4>No bookings found.</h4>
                        <p class="text-muted">Once users book packages, their details will appear here.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Package</th>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Booking Date</th>
                                    <th>Travelers</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $index => $booking): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($booking['package_title']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['user_email']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                                    <td><?php echo (int)$booking['travelers']; ?></td>
                                    <td>$<?php echo number_format((float)$booking['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo $booking['status'] === 'confirmed' ? 'bg-success' : ($booking['status'] === 'cancelled' ? 'bg-danger' : 'bg-secondary'); ?> rounded-pill">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $booking['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill">
                                            <?php echo ucfirst($booking['payment_status']); ?>
                                        </span>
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
