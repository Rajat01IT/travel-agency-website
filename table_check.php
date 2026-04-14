<?php
include 'config/db.php';
$result = $conn->query('SHOW TABLES');
if (!$result) {
    echo 'Query error: ' . $conn->error;
    exit;
}
while ($row = $result->fetch_array()) {
    echo $row[0] . PHP_EOL;
}
?>