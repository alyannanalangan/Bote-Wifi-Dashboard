<?php
session_start();
include "db.php";

header("Content-Type: application/json");

// ✅ Must be logged in
if (!isset($_SESSION["admin_logged_in"], $_SESSION["admin_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit();
}

$admin_id = (int) $_SESSION["admin_id"];

// ✅ Allow ALL admins (no role restriction)
// Just validate admin still exists and is active
$stmt = $conn->prepare("SELECT id FROM admins WHERE id = ? AND status = 'Active'");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid admin"
    ]);
    exit();
}

$user_id = (int) ($_POST["id"] ?? 0);

if ($user_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid user"
    ]);
    exit();
}

/* 🔴 CHANGE TABLE NAME HERE */
$stmt = $conn->prepare("DELETE FROM recent_users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

echo json_encode([
    "success" => true
]);
