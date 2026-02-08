<?php
header("Content-Type: application/json");
require 'config.php';

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (isset($data['name']) && isset($data['email'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->execute([$data['name'], $data['email']]);
        echo json_encode(["message" => "User added via REST API"]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["message" => "Database Error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Invalid Data"]);
}