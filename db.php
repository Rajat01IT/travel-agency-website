<?php
// Secure connection using 127.0.0.1 to avoid 'localhost' DNS delays
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "travel_db"; 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Fallback if database name is slightly different
    error_log("Connection failed: " . $e->getMessage());
    die("<div style='padding:20px; text-align:center;'><h2>System Maintenance</h2><p>Please ensure your database 'travel_db' is imported.</p></div>");
}
?>