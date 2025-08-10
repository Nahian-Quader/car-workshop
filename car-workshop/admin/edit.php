<?php
session_start();
require '../includes/config.php';
require '../includes/auth_functions.php';

if (!is_admin_logged_in()) {
    header("Location: ../auth/admin_login.php");
    exit();
}


$id = (int)$_GET['id'];


$sql = "SELECT * FROM appointments WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Appointment not found!");
}

$appointment = $result->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_date = $conn->real_escape_string($_POST['appointment_date']);
    $new_mechanic = (int)$_POST['mechanic_id'];
    
    $update_sql = "UPDATE appointments 
                   SET appointment_date = '$new_date', mechanic_id = $new_mechanic 
                   WHERE id = $id";
    
    if ($conn->query($update_sql)) {
        header("Location: admin.php?updated=1");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Appointment</h1>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="success">Appointment updated successfully!</div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Appointment Date:</label>
                <input type="date" name="appointment_date" 
                       value="<?= htmlspecialchars($appointment['appointment_date']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Select Mechanic:</label>
                <select name="mechanic_id" required>
                    <?php
                    $sql = "SELECT * FROM mechanics";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                        $selected = ($row['id'] == $appointment['mechanic_id']) ? 'selected' : '';
                        echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button type="submit">Update Appointment</button>
            <a href="admin.php" class="button">Cancel</a>
        </form>
    </div>
</body>
</html>