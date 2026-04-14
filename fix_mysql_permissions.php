<?php
// This script will reset MySQL root user privileges
// Run as: php fix_mysql_permissions.php

$xampp_mysql = "C:/xampp/mysql";
$socket = "C:/xampp/mysql/mysql.sock";

echo "Attempting to reset MySQL root permissions...\n\n";

// Create a temporary SQL file
$sql_commands = <<<SQL
-- Fix root user permissions
DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1', '%');
DELETE FROM mysql.user WHERE User='';
UPDATE mysql.user SET authentication_string='' WHERE User='root';
UPDATE mysql.user SET plugin='mysql_native_password' WHERE User='root';
FLUSH PRIVILEGES;
SQL;

$temp_file = 'fix_mysql.sql';
file_put_contents($temp_file, $sql_commands);

echo "Temporary SQL file created: $temp_file\n";
echo "Created SQL commands:\n$sql_commands\n\n";

// Check if we can execute MySQL commands through shell or PHP
echo "Note: You may need to manually:\n";
echo "1. Stop MySQL service\n";
echo "2. Start it with: mysqld.exe --skip-grant-tables --console\n";
echo "3. Run: mysql.exe -u root < fix_mysql.sql\n";
echo "4. Restart MySQL normally\n";
echo "5. Run this same script again to verify\n";

// Clean up
@unlink($temp_file);
?>
