<?php

require_once 'config.php';

function is_mechanic_available($mechanic_id, $date) {
    global $conn;
    
    
    $stmt = $conn->prepare("SELECT max_clients FROM mechanics WHERE id = ?");
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        error_log("Database error: " . $conn->error);
        return false;
    }
    
    $mechanic = $result->fetch_assoc();
    $max_clients = $mechanic['max_clients'] ?? 4;  

    
    $stmt = $conn->prepare("SELECT COUNT(id) 
                           FROM appointments 
                           WHERE mechanic_id = ? 
                           AND appointment_date = ?");
    $stmt->bind_param("is", $mechanic_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment_count = $result->fetch_row()[0];
    
    return ($appointment_count < $max_clients);
}

function get_available_mechanics($date) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, name FROM mechanics");
    $stmt->execute();
    $result = $stmt->get_result();
    $all_mechanics = $result->fetch_all(MYSQLI_ASSOC);
    
    $available_mechanics = [];
    foreach ($all_mechanics as $mechanic) {
        if (is_mechanic_available($mechanic['id'], $date)) {
            $available_mechanics[] = $mechanic;
        }
    }
    return $available_mechanics;
}
?>