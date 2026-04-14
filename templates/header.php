<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    // if config/db.php hasn't been loaded yet, derive a sensible BASE_URL from the script path
    if (!defined('BASE_URL')) {
        // Derive project root segment from the script path so assets resolve
        $script = trim($_SERVER['SCRIPT_NAME'], '/');
        if (strpos($script, '/') !== false) {
            $parts = explode('/', $script);
            $base = '/' . $parts[0];
        } else {
            $base = '';
        }
        define('BASE_URL', $base);
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover and book amazing travel packages with Ghumo Travel. Your next adventure awaits.">
    <title><?php echo isset($page_title) ? $page_title . ' - Ghumo Travel' : 'Ghumo - Modern Travel & Tours'; ?></title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <!-- Using BASE_URL constant so the project can be moved easily -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>/assets/images/favicon.ico">
</head>
<body>
<?php
// ensure there is a CSRF token for any form on the page
if (session_status() === PHP_SESSION_ACTIVE) {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
?>
