<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Flexible Admin Check
if (!isset($_SESSION['admin_id']) && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit;
}

// Fetch Analytics Data securely
$total_packages = $conn->query("SELECT COUNT(*) as count FROM packages")->fetch_assoc()['count'] ?? 0;
$active_packages = $conn->query("SELECT COUNT(*) as count FROM packages WHERE status = 'active'")->fetch_assoc()['count'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'] ?? 0;

// Fetch Recent 5 Packages
$recent_packages = [];
$res = $conn->query("SELECT id, title, price, status FROM packages ORDER BY id DESC LIMIT 5");
if ($res) {
    $recent_packages = $res->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ghumo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --primary: #6366f1;
            --bg-color: #f8f9fc;
        }
        body { background: var(--bg-color); min-height: 100vh; overflow-x: hidden; }
        
        /* Fixed Sidebar (Fixes the click issue) */
        .sidebar { width: 280px; background: var(--sidebar-bg); color: white; padding: 20px 0; display: flex; flex-direction: column; position: fixed; height: 100vh; top: 0; left: 0; z-index: 9999; }
        .sidebar-brand { font-size: 1.8rem; font-weight: 800; padding: 0 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; text-decoration: none; color: white; display: block;}
        .sidebar-brand span { color: var(--primary); }
        .nav-link { display: flex; align-items: center; padding: 15px 30px; color: #cbd5e1; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .nav-link i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.2rem; }
        .nav-link:hover, .nav-link.active { background: var(--sidebar-hover); color: white; border-left: 4px solid var(--primary); }
        .sidebar-footer { margin-top: auto; padding: 20px 30px; border-top: 1px solid rgba(255,255,255,0.1); }
        
        /* Main Content Push */
        .main-content { padding: 40px; margin-left: 280px; width: calc(100% - 280px); }
        
        /* Dashboard Cards */
        .stat-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; border: 1px solid #e2e8f0; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0,0,0,0.1); }
        .stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .bg-blue { background: #e0e7ff; color: #4f46e5; }
        .bg-green { background: #dcfce3; color: #16a34a; }
        .bg-purple { background: #fae8ff; color: #c026d3; }
        .stat-info h3 { font-size: 2rem; color: #334155; margin-bottom: 0; font-weight: 700;}
        .stat-info p { color: #64748b; font-weight: 500; margin: 0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="dashboard.php" class="sidebar-brand">Ghumo<span>.</span></a>
        <a href="dashboard.php" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_packages.php" class="nav-link"><i class="fas fa-box-open"></i> Manage Packages</a>
        <a href="package_bookings.php" class="nav-link"><i class="fas fa-users"></i> Package Bookings</a>
        <a href="add_package.php" class="nav-link"><i class="fas fa-plus-circle"></i> Add New Package</a>
        
        <div class="sidebar-footer">
            <a href="../logout.php" class="nav-link" style="padding:0; color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="h3 text-gray-800 fw-bold">Overview</h1>
            <div class="bg-white px-4 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2 border">
                <i class="fas fa-user-shield text-primary fs-5"></i>
                <span class="fw-bold text-dark">Admin</span>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-blue"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $total_packages; ?></h3>
                        <p>Total Packages</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $active_packages; ?></h3>
                        <p>Active Packages</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-purple"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $total_users; ?></h3>
                        <p>Registered Users</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h4 class="mb-4 fw-bold">Recently Added Packages</h4>
                <?php if(empty($recent_packages)): ?>
                    <p class="text-muted">No packages added yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Package Title</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_packages as $pkg): ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo $pkg['id']; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($pkg['title']); ?></td>
                                    <td>₹<?php echo number_format($pkg['price']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $pkg['status'] === 'active' ? 'bg-success' : 'bg-danger'; ?> rounded-pill">
                                            <?php echo ucfirst($pkg['status']); ?>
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