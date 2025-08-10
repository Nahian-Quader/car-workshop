<?php

require 'config.php';

$username = 'admin';
$new_password = 'YourNewSecurePassword123!';
$hash = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);
$stmt->execute();

echo "Password reset for $username to: $new_password";