<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing different MySQL connection methods:\n\n";

// Test 1: 127.0.0.1 with explicit port
echo "Test 1: 127.0.0.1:3306\n";
try {
    $conn = new mysqli("127.0.0.1", "root", "", "", 3306);
    echo "SUCCESS\n";
    echo "Version: " . $conn->server_info . "\n";
    $conn->close();
} catch (Exception $e) {
    echo "FAILED: " .  $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 2: localhost with default socket
echo "Test 2: localhost\n";
try {
    $conn = new mysqli("localhost", "root", "");
    echo "SUCCESS\n";
    echo "Version: " . $conn->server_info . "\n";
    $conn->close();
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 3: Using p: prefix for persistent connection
echo "Test 3: 127.0.0.1 with persistent connection\n";
try {
    $conn = new mysqli("p:127.0.0.1", "root", "");
    echo "SUCCESS\n";
    echo "Version: " . $conn->server_info . "\n";
    $conn->close();
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 4: Check ini_get mysql settings
echo "PHP MySQL/MySQLi Settings:\n";
echo "mysqli.default_host: " . ini_get('mysqli.default_host') . "\n";
echo "mysqli.default_user: " . ini_get('mysqli.default_user') . "\n";
echo "mysqli.default_pw: " . ini_get('mysqli.default_pw') . "\n";
echo "mysqli.default_port: " . ini_get('mysqli.default_port') . "\n";
echo "mysqli.default_socket: " . ini_get('mysqli.default_socket') . "\n";
?>
