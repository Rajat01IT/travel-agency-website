<?php
require_once __DIR__ . '/../config/init.php';

$page_title = 'Login';
include '../templates/header.php';
include '../templates/navbar.php';

$conn = null;
$db_error = '';

try {
    require_once '../config/db.php';
} catch (Exception $e) {
    $db_error = "Database connection failed. Please try again later.";
    error_log("Database connection failed: " . $e->getMessage());
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF Verification
    if (!isset($_POST['csrf_token']) || 
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {

        $error = 'Invalid request.';
    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            $error = 'Email and password are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } elseif (!$conn) {
            $error = 'Database connection failed.';
        } else {

            $stmt = $conn->prepare(
                'SELECT id, password, role FROM users WHERE email = ? LIMIT 1'
            );

            if ($stmt) {
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();

                if ($user && password_verify($password, $user['password'])) {

                    // Prevent session fixation
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['email'] = $email;

                    // Regenerate CSRF token after login
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    header('Location: ../index.php');
                    exit;
                } else {
                    $error = 'Invalid email or password.';
                }

            } else {
                $error = 'Something went wrong. Try again later.';
                error_log("Prepare failed: " . $conn->error);
            }
        }
    }
}
?>

<section class="contact" style="min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="contact-form" style="max-width: 400px;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>

            <?php if ($error): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; border: 1px solid #f5c6cb;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <input type="hidden" name="csrf_token" 
                       value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                <input type="email" 
                       name="email" 
                       placeholder="Email"
                       value="<?php echo htmlspecialchars($email); ?>" 
                       required>

                <input type="password" 
                       name="password" 
                       placeholder="Password" 
                       required>

                <button type="submit" class="btn" 
                        style="width: 100%; text-align: center;">
                    Login
                </button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; color: #666;">
                <a href="#" style="color: #667eea; text-decoration: none;">
                    Forgot Password?
                </a>
            </p>

            <p style="text-align: center; color: #666;">
                New user?
                <a href="register.php" 
                   style="color: #667eea; text-decoration: none;">
                    Register
                </a>
            </p>
        </div>
    </div>
</section>

<?php include '../templates/footer.php'; ?>
