<?php
$conn = new mysqli("127.0.0.1", "root", "", "botewifi", 3307);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}