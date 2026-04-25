<?php
session_start();
include "db.php";

header("Content-Type: application/json");

// Must be logged in
if (!isset($_SESSION["admin_logged_in"], $_SESSION["admin_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit();
}

$detection_id = (int) ($_POST["id"] ?? 0);

if ($detection_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid ID"
    ]);
    exit();
}

// ✅ DELETE FROM CORRECT TABLE + COLUMN
$stmt = $conn->prepare(
    "DELETE FROM detections WHERE detection_id = ?"
);
$stmt->bind_param("i", $detection_id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database delete failed"
    ]);
}
