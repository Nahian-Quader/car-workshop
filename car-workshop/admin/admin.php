<?php

session_start();


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth_functions.php';

if (!is_admin_logged_in()) {
    header("Location: ../auth/admin_login.php");
    exit();
}


error_log("Admin accessed dashboard: " . $_SESSION['admin_username']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        nav span {
            font-weight: bold;
            color: #2c3e50;
        }
        
        nav a {
            padding: 8px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        nav a:hover {
            background: #2980b9;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        .btn-edit {
            padding: 6px 12px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .btn-edit:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Admin Dashboard</h1>
            <nav>
                <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
                <a href="manage_mechanics.php">Manage Mechanic Limits</a>
                <a href="../auth/logout.php">Logout</a>
            </nav>
        </header>
        
        <h2>Appointment List</h2>
        <table>
            <tr>
                <th>Client</th>
                <th>Phone</th>
                <th>Car License</th>
                <th>Date</th>
                <th>Mechanic</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT a.id, u.full_name AS client_name, u.phone, a.car_license, 
                    a.appointment_date, m.name AS mechanic_name 
                    FROM appointments a
                    JOIN users u ON a.user_id = u.user_id
                    JOIN mechanics m ON a.mechanic_id = m.id
                    ORDER BY a.appointment_date DESC";

            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['client_name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['car_license']) ?></td>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td><?= htmlspecialchars($row['mechanic_name']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                </td>
            </tr>
            <?php endwhile;
            } else {
                echo "<tr><td colspan='6'>No appointments found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>