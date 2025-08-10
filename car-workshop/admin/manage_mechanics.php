<?php

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/config.php';

// Check admin authentication using the proper function
if (!is_admin_logged_in()) {
    header("Location: ../auth/admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Mechanic Limits | Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { 
            background: #f8f9fa; 
            padding: 20px; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 0 20px rgba(0,0,0,0.1); 
        }
        h1, h2 { 
            color: #2c3e50; 
            margin-bottom: 20px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
        }
        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background-color: #f1f1f1; 
            font-weight: 600;
        }
        input[type="number"] { 
            width: 80px; 
            padding: 8px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 16px;
        }
        button { 
            background: #3498db; 
            color: white; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px; 
            transition: background 0.3s;
        }
        button:hover { 
            background: #2980b9; 
        }
        .back-btn {
            background: #7f8c8d;
            margin-left: 10px;
        }
        .back-btn:hover {
            background: #636e72;
        }
        .success { 
            color: #27ae60; 
            padding: 15px; 
            background: #d4edda; 
            border-radius: 4px; 
            margin-bottom: 20px; 
            border-left: 4px solid #27ae60;
        }
        .error { 
            color: #e74c3c; 
            padding: 15px; 
            background: #f8d7da; 
            border-radius: 4px; 
            margin-bottom: 20px; 
            border-left: 4px solid #e74c3c;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin-bottom: 0;
        }
        .header-info {
            font-size: 14px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Mechanic Client Limits</h1>
            <div class="header-info">
                Admin: <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </div>
        </div>
        
        <?php
        // Update mechanic limits
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_limits'])) {
            $success = true;
            
            foreach ($_POST['max_clients'] as $mechanic_id => $max) {
                $max = (int)$max;
                if ($max < 1 || $max > 10) {
                    echo '<div class="error">Error: Invalid value for mechanic ID ' . $mechanic_id . '. Must be between 1-10.</div>';
                    $success = false;
                    break;
                }
                
                $stmt = $conn->prepare("UPDATE mechanics SET max_clients = ? WHERE id = ?");
                $stmt->bind_param("ii", $max, $mechanic_id);
                if (!$stmt->execute()) {
                    echo '<div class="error">Database error updating mechanic ID ' . $mechanic_id . '</div>';
                    $success = false;
                    break;
                }
            }
            
            if ($success) {
                echo '<div class="success">Mechanic limits updated successfully!</div>';
            }
        }

   
        $mechanics = $conn->query("SELECT * FROM mechanics")->fetch_all(MYSQLI_ASSOC);
        ?>
        
        <form method="post">
            <table>
                <thead>
                    <tr>
                        <th>Mechanic</th>
                        <th>Max Clients/Day</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($mechanics) > 0): ?>
                        <?php foreach ($mechanics as $mechanic): ?>
                            <tr>
                                <td><?= htmlspecialchars($mechanic['name']) ?></td>
                                <td>
                                    <input type="number" 
                                           name="max_clients[<?= $mechanic['id'] ?>]" 
                                           value="<?= $mechanic['max_clients'] ?>" 
                                           min="1" max="10" required>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 30px; color: #7f8c8d;">
                                No mechanics found in the system
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 25px;">
                <button type="submit" name="update_limits">Save Limits</button>
                <a href="admin.php" class="btn back-btn">Back to Admin Panel</a>
            </div>
        </form>
    </div>
</body>
</html>