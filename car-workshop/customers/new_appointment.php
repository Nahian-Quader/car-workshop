<?php
session_start();
require '../includes/config.php';
require '../includes/auth_functions.php';
require_once __DIR__ . '/../includes/functions.php';


if (!is_customer_logged_in()) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';


$user_sql = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $car_license = $conn->real_escape_string($_POST['car_license']);
    $car_engine = $conn->real_escape_string($_POST['car_engine']);
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $mechanic_id = (int)$_POST['mechanic_id'];
    
    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $appointment_date)) {
        $error = "Invalid date format. Please use YYYY-MM-DD format.";
    }
    
    
    $check_sql = "SELECT id FROM appointments 
                  WHERE user_id = $user_id AND appointment_date = '$appointment_date'";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        $error = "You already have an appointment on this date!";
    }
    
    
    if (empty($error)) {
        if (!is_mechanic_available($mechanic_id, $appointment_date)) {
            $error = "This mechanic has reached their daily client limit";
        }
    }
    
   
    if (empty($error)) {
        $insert_sql = "INSERT INTO appointments (user_id, car_license, car_engine, appointment_date, mechanic_id)
                       VALUES ($user_id, '$car_license', '$car_engine', '$appointment_date', $mechanic_id)";
        
        if ($conn->query($insert_sql)) {
            header("Location: dashboard.php?success=1");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}


$date = $_POST['appointment_date'] ?? date('Y-m-d');
$available_mechanics = get_available_mechanics($date);
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Appointment</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .error {
            color: #e74c3c;
            background: #f8d7da;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Book New Appointment</h1>
            <nav>
                <a href="dashboard.php">Back to Dashboard</a>
                <a href="../auth/logout.php">Logout</a>
            </nav>
        </header>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" value="<?= htmlspecialchars($user['full_name']) ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Phone:</label>
                <input type="tel" value="<?= htmlspecialchars($user['phone']) ?>" disabled>
            </div>
            
            <div class="form-group">
                <label>Car License Number:</label>
                <input type="text" name="car_license" required>
            </div>
            
            <div class="form-group">
                <label>Car Engine Number:</label>
                <input type="text" name="car_engine" required>
            </div>
            
            <div class="form-group">
                <label>Appointment Date:</label>
                <input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="mechanic">Choose Mechanic:</label>
                <select name="mechanic_id" id="mechanic" required>
                    <option value="">-- Select Mechanic --</option>
                    <?php foreach ($available_mechanics as $mechanic): ?>
                        <option value="<?= $mechanic['id'] ?>"
                            <?= isset($_POST['mechanic_id']) && $_POST['mechanic_id'] == $mechanic['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($mechanic['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit">Book Appointment</button>
        </form>
    </div>
</body>
</html>