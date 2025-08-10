<?php



if (!function_exists('is_admin_logged_in')) {
    function is_admin_logged_in() {
        // Don't start session if not needed
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['admin_id']);
    }
}

// Customer functions
if (!function_exists('is_customer_logged_in')) {
    function is_customer_logged_in() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('redirect_if_logged_in')) {
    function redirect_if_logged_in() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['admin_id'])) {
            header("Location: ../admin/admin.php");
            exit();
        }
        
        if (isset($_SESSION['user_id'])) {
            header("Location: ../customers/dashboard.php");
            exit();
        }
    }
}