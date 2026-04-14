<?php
// Load Composer's autoloader if it exists
$autoload_path = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload_path)) {
    require_once $autoload_path;
} else {
    die("<div style='font-family: sans-serif; padding: 20px; background: #fff3cd; color: #856404; border: 1px solid #ffeeba; border-radius: 8px; max-width: 600px; margin: 40px auto;'><b>Configuration Error:</b> Composer dependencies are missing.<br><br>Please open your terminal, navigate to <code>" . htmlspecialchars(str_replace('\\', '/', realpath(__DIR__ . '/..'))) . "</code>, and run <code>composer install</code> to install required libraries (like Stripe).<br><br>If you don't have Composer installed, download it from <a href='https://getcomposer.org/' style='color: #856404;'>getcomposer.org</a>.</div>");
}

// Centralized session initialization and security settings
// These MUST be set before any output is sent to the browser
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // set to 1 if you use HTTPS
    ini_set('session.use_strict_mode', 1);
}
// sensible defaults for error logging during development; turn off display in production
error_reporting(E_ALL);
// Enable display_errors when running on localhost for easier debugging
$localHosts = ['localhost', '127.0.0.1'];
$serverName = $_SERVER['SERVER_NAME'] ?? '';
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
if (in_array($serverName, $localHosts, true) || in_array($remoteAddr, $localHosts, true)) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    ini_set('display_errors', 0);
}
ini_set('log_errors', 1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Ensure CSRF token exists for forms
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        // fallback
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = md5(uniqid((string)microtime(true), true));
        }
    }
}
?>