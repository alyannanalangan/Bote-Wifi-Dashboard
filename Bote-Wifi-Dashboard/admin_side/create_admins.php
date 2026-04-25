<?php
include "db.php";

// MAIN ADMIN DETAILS
$username = "admin";
$password = password_hash("botewifi123", PASSWORD_DEFAULT);
$role = "Main Administrator";
$status = "Active";

// Insert main admin
$stmt = $conn->prepare("
    INSERT INTO admins (username, password, role, status)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("ssss", $username, $password, $role, $status);
$stmt->execute();

echo "Main Administrator created successfully (ID = 1)";
