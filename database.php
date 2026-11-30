<?php

header("Content-Type: application/json");

$host = "localhost";
$username = "root";
$password = "";
$database = "resume_matching";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {

    echo json_encode([
        "status" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}

$conn->set_charset("utf8mb4");

?>