<?php
require_once __DIR__ . '/config/init.php';

$page_title = 'Contact Us';

include 'templates/header.php';
include 'templates/navbar.php';

// Database connection
$conn = null;
try {
    include 'config/db.php';
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<section class="contact">
    <div class="container">
        <h2 class="section-title">Contact Us</h2>

        <form method="POST" class="contact-form">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <input type="text" name="name" placeholder="Your full name" required>
            <input type="email" name="email" placeholder="your@email.com" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
            <button type="submit" class="btn">Submit Inquiry</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // CSRF check
            if (!isset($_POST['csrf_token']) || 
                !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                
                echo '<div class="error">Invalid request.</div>';
            } else {

                $name = trim($_POST['name']);
                $email = trim($_POST['email']);
                $subject = trim($_POST['subject']);
                $message = trim($_POST['message']);

                if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                    echo '<div class="error">All fields are required.</div>';

                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo '<div class="error">Invalid email format.</div>';

                } elseif (!$conn) {
                    echo '<div class="error">Database unavailable. Try again later.</div>';

                } else {
                    $stmt = $conn->prepare(
                        "INSERT INTO contact_messages (name, email, subject, message) 
                         VALUES (?, ?, ?, ?)"
                    );

                    if ($stmt) {
                        $stmt->bind_param("ssss", $name, $email, $subject, $message);

                        if ($stmt->execute()) {
                            echo '<div class="success">
                                    Thank you! Your message has been sent successfully.
                                  </div>';
                        } else {
                            echo '<div class="error">
                                    Failed to send message. Please try again.
                                  </div>';
                        }

                        $stmt->close();
                    } else {
                        echo '<div class="error">
                                Database error. Please try again later.
                              </div>';
                    }
                }
            }
        }
        ?>
    </div>
</section>

<?php include 'templates/footer.php'; ?>
