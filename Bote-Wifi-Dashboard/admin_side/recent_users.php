<?php
include "db.php";
header("Content-Type: application/json");

$sql = "
    SELECT
        detection_id,
        user_id,
        detected_at,
        bottle_result,
        session_status
    FROM detections
    ORDER BY detected_at DESC
    LIMIT 50
";

$result = $conn->query($sql);
$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
