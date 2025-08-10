<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . '/../includes/auth_functions.php';


if (!is_customer_logged_in()) {
    header("Location: ../auth/login.php");
    exit();
}


require_once __DIR__ . '/../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | Car Workshop</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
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
            border-bottom: 1px solid #ddd;
        }
        
        .welcome-message {
            font-size: 1.5rem;
            color: #2c3e50;
        }
        
        .btn {
            padding: 8px 16px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .dashboard-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .section-title {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .appointments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .appointment-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .appointment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .card-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .card-detail {
            margin-bottom: 8px;
            display: flex;
        }
        
        .detail-label {
            font-weight: 600;
            min-width: 120px;
            color: #7f8c8d;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .no-appointments {
            grid-column: 1 / -1;
            text-align: center;
            padding: 30px;
            color: #7f8c8d;
        }
        
        @media (max-width: 768px) {
            .appointments-grid {
                grid-template-columns: 1fr;
            }
            
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1 class="welcome-message">Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Customer') ?></h1>
            <nav>
                <a href="new_appointment.php" class="btn">New Appointment</a>
                <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
            </nav>
        </header>
        
        <div class="dashboard-section">
            <h2 class="section-title">Your Appointments</h2>
            
            <div class="appointments-grid">
                <?php
                
                $user_id = $_SESSION['user_id'];
                
                $sql = "SELECT a.id, a.car_license, a.car_engine, a.appointment_date, 
                    m.name AS mechanic_name
                    FROM appointments a
                    LEFT JOIN mechanics m ON a.mechanic_id = m.id
                    WHERE a.user_id = ?
                    ORDER BY a.appointment_date DESC";

                  $stmt = $conn->prepare($sql);
                  if (!$stmt) {
                  die("Database error: " . $conn->error);
                    }   
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()):
                ?>
                <div class="appointment-card">
                    <h3 class="card-title">Appointment #<?= $row['id'] ?></h3>
                    
                    
                    <div class="card-detail">
                        <span class="detail-label">Car License:</span>
                        <span><?= htmlspecialchars($row['car_license']) ?></span>
                    </div>
                    
                    <div class="card-detail">
                        <span class="detail-label">Car Engine:</span>
                        <span><?= htmlspecialchars($row['car_engine']) ?></span>
                    </div>
                    
                    <div class="card-detail">
                        <span class="detail-label">Mechanic:</span>
                        <span><?= $row['mechanic_name'] ? htmlspecialchars($row['mechanic_name']) : 'Not assigned' ?></span>
                    </div>
                    
                    
                    <div class="action-buttons">
                        <a href="view_appointment.php?id=<?= $row['id'] ?>" class="btn">View</a>
                        <a href="edit_appointment.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                    </div>
                </div>
                <?php endwhile;
                } else {
                    echo '<div class="no-appointments">';
                    echo '<p>You have no appointments scheduled</p>';
                    echo '<a href="new_appointment.php" class="btn" style="margin-top: 15px;">Schedule Your First Appointment</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2 class="section-title">Your Vehicles</h2>
            <p>Vehicle management features coming soon...</p>
        </div>
    </div>
</body>
</html>