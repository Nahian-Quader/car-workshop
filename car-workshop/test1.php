<?php
require 'includes/config.php';

echo "<h1>Database Test</h1>";
echo "Host: " . $host . "<br>";

// Test connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "<p style='color:green'>Connected successfully!</p>";
    
    // Test query
    $result = $conn->query("SELECT COUNT(*) FROM appointments");
    if ($result) {
        $row = $result->fetch_row();
        echo "Appointments count: " . $row[0];
    }
}
?>