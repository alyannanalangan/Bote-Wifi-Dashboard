<?php
require_once "db.php";
header("Content-Type: application/json");

$id = $_POST["id"] ?? null;

if (!$id) {
    echo json_encode(["success" => false]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE detections
    SET session_status = 'Inactive'
    WHERE detection_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["success" => true]);
