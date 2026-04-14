<?php
require_once __DIR__ . '/../config/init.php';

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$page_title = 'Register';
include '../templates/header.php';
include '../templates/navbar.php';

$conn = null;
try {
    require_once '../config/db.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Generate CSRF token for security
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF Token Mismatch Check
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Security violation: CSRF token mismatch.");
    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
            $error = 'All fields are required.';
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $error = 'Name should contain only letters and spaces.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            // Stricter Password Check
            $error = 'Password must be at least 8 characters, with at least 1 uppercase letter and 1 number.';
        } else {

            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $error = 'Email already registered.';
                } else {
                    // Safe insertion with Prepared Statements and Hashing
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $role = 'user';

                    $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                    if ($insert) {
                        $insert->bind_param("ssss", $name, $email, $hashed_password, $role);

                        if ($insert->execute()) {
                            $success = 'Registration successful! <a href="login.php" style="color:#667eea;">Login now</a>';
                            
                            // Regenerate token after successful registration
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            $name = ''; $email = '';
                        } else {
                            $error = 'Registration failed. Please try again.';
                        }
                        $insert->close();
                    }
                }
                $stmt->close();
            } else {
                $error = 'Database error. Please try again later.';
            }
        }
    }
}
?>

<section class="contact" style="min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="contact-form" style="max-width: 400px;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Create Account</h2>

            <?php if ($error): ?>
                <div style="background:#f8d7da;color:#721c24;padding:1rem;border-radius:4px;margin-bottom:1.5rem;border:1px solid #f5c6cb;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background:#d4edda;color:#155724;padding:1rem;border-radius:4px;margin-bottom:1.5rem;border:1px solid #c3e6cb;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <input type="text" name="name"
                       placeholder="Full Name"
                       value="<?php echo htmlspecialchars($name); ?>"
                       required>

                <input type="email" name="email"
                       placeholder="Email"
                       value="<?php echo htmlspecialchars($email); ?>"
                       required>

                <input type="password" name="password"
                       placeholder="Password"
                       required>

                <input type="password" name="confirm_password"
                       placeholder="Confirm Password"
                       required>

                <button type="submit" class="btn"
                        style="width:100%;text-align:center;">
                    Register
                </button>
            </form>
            <?php endif; ?>

            <p style="text-align:center;margin-top:1.5rem;color:#666;">
                Already have an account?
                <a href="login.php"
                   style="color:#667eea;text-decoration:none;">
                    Login
                </a>
            </p>
        </div>
    </div>
</section>

<?php include '../templates/footer.php'; ?>
