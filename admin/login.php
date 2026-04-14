<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email = ? AND role = 'admin'");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $admin = $result->fetch_assoc();
                if (password_verify($password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "Admin account not found.";
            }
            $stmt->close();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Ghumo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { 
            background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.8); z-index: 1; }
        .login-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px 40px; border-radius: 20px; width: 100%; max-width: 420px; z-index: 2;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); color: white;
        }
        .login-card h2 { text-align: center; margin-bottom: 30px; font-size: 2rem; font-weight: 700; letter-spacing: 1px; }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; letter-spacing: 0.5px; }
        .form-group input {
            width: 100%; padding: 15px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px; color: white; font-size: 1rem; outline: none; transition: 0.3s;
        }
        .form-group input:focus { border-color: #6366f1; background: rgba(255, 255, 255, 0.1); }
        .btn-submit {
            width: 100%; padding: 15px; background: #6366f1; color: white; border: none; border-radius: 10px;
            font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-submit:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4); }
        .error-msg { background: rgba(239, 68, 68, 0.2); border-left: 4px solid #ef4444; padding: 15px; margin-bottom: 20px; border-radius: 5px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="login-card">
        <h2>Ghumo Admin<span style="color: #6366f1;">.</span></h2>
        
        <?php if(!empty($error)): ?>
            <div class="error-msg"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@travel.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Secure Login</button>
        </form>
    </div>
</body>
</html>