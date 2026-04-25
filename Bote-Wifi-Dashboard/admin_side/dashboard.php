<?php
require_once "db.php";
header("Content-Type: application/json");

$total = $conn->query("SELECT COUNT(*) c FROM detections")->fetch_assoc()["c"];
$accepted = $conn->query("SELECT COUNT(*) c FROM detections WHERE bottle_result='Accepted'")->fetch_assoc()["c"];
$rejected = $conn->query("SELECT COUNT(*) c FROM detections WHERE bottle_result='Rejected'")->fetch_assoc()["c"];

echo json_encode([
    "bottles_collected" => $total,
    "accepted_bottles" => $accepted,
    "rejected_bottles" => $rejected,
    "bin_status" => "Active"
]);