<?php
// Try to connect without specifying credentials to see what happens
echo "Attempting connections with different credentials:\n\n";

// Test 1: Try without password
echo "Test 1: root with empty password via socket\n";
try {
    // On Windows, sockets aren't typically used - try localhost for named pipe
    $conn = new mysqli(".", "root", "");
    echo "SUCCESS\n";
    echo "Version: " . $conn->server_info . "\n";
    $conn->close();
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

echo "\n---\n\n";

// Test 2: Maybe there's a password?
echo "Test 2: Testing common XAMPP default credentials\n";
$credentials = [
    ["localhost", "root", "root"],
    ["localhost", "root", "password"],
    ["127.0.0.1", "root", "root"],
    ["127.0.0.1", "root", "password"],
];

foreach ($credentials as list($host, $user, $pass)) {
    try {
        echo "Trying $host as $user with password '$pass'... ";
        $conn = new mysqli($host, $user, $pass);
        echo "SUCCESS!\n";
        echo "Version: " . $conn->server_info . "\n";
        $conn->close();
        break;
    } catch (Exception $e) {
        echo "FAILED\n";
    }
}

echo "\n---\n\n";

// Test 3: Check if MariaDB is even running
echo "Test 3: Check listening ports\n";
$output = shell_exec('netstat -ano | find /I "3306"');
echo "Ports listening on 3306:\n";
echo $output ?: "None found\n";
?>
