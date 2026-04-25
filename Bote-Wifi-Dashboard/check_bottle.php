<?php
header('Content-Type: application/json');

// Using your exact laptop XAMPP connection details
$conn = new mysqli("127.0.0.1", "root", "", "botewifi", 3307);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["error" => "DB connection failed"]));
}

$last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

$sql = "SELECT * FROM detections WHERE id > $last_id ORDER BY id ASC";
$result = $conn->query($sql);

$new_bottles = [];
$latest_id = $last_id;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $new_bottles[] = $row;
        $latest_id = $row['id']; 
    }
}

echo json_encode([
    "success" => true,
    "latest_id" => $latest_id,
    "new_bottles" => $new_bottles
]);

$conn->close();
?>