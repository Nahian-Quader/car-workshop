<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Test parameters - change these to test different scenarios
$mechanic_id = 3;       // Mechanic to check
$date = '2025-09-25';   // Date to check

// Use existing database connection from config.php
global $conn;

if (!$conn) {
    die("Database connection failed. Check your config.php file.");
}

// Get actual appointment count from database
$stmt = $conn->prepare("SELECT COUNT(id) FROM appointments 
                        WHERE mechanic_id = ? AND appointment_date = ?");
$stmt->bind_param("is", $mechanic_id, $date);
$stmt->execute();
$result = $stmt->get_result();
$appointment_count = $result->fetch_row()[0];

// Check availability
$is_available = is_mechanic_available($mechanic_id, $date);

// Get mechanic's max clients setting
$stmt = $conn->prepare("SELECT max_clients FROM mechanics WHERE id = ?");
$stmt->bind_param("i", $mechanic_id);
$stmt->execute();
$result = $stmt->get_result();
$max_clients = $result->fetch_row()[0] ?? 4;

// Output results
echo "<h1>Mechanic Availability Test</h1>";
echo "<p>Testing mechanic ID: $mechanic_id on date: $date</p>";
echo "<p>Appointment count: $appointment_count</p>";
echo "<p>Max clients allowed: $max_clients</p>";
echo "<p>Availability status: " . ($is_available ? "AVAILABLE" : "NOT AVAILABLE") . "</p>";

if (!$is_available) {
    echo "<p>Reason: Mechanic has $appointment_count appointments on $date (max is $max_clients)</p>";
}
?>