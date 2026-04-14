<?php
require_once __DIR__ . '/config/init.php';
// require POST request with valid CSRF token to avoid CSRF logout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        // invalid request – ignore and redirect
        header('Location: index.php');
        exit;
    }
}
// destroying the session on GET links is usually fine but we added protection above
session_destroy();
header('Location: index.php');
exit;
