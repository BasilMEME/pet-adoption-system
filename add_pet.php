<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? '';
    $breed = $_POST['breed'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $description = $_POST['description'] ?? '';
    $health_status = $_POST['health_status'] ?? '';
    $image = $_POST['image'] ?? ''; // for now: store image filename or URL
    $status = $_POST['status'] ?? 'available';

    if ($name === '') {
        echo json_encode(["status" => "error", "message" => "Pet name is required"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO pets (name, breed, age, gender, description, health_status, image, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $breed, $age, $gender, $description, $health_status, $image, $status);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Pet added"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }

    $stmt->close();

} else {
    echo json_encode(["status" => "invalid_request"]);
}

$conn->close();
?>