<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_POST['user_id'] ?? '';
    $pet_id = $_POST['pet_id'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($user_id === '' || $pet_id === '') {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit;
    }

    // Check if pet is still available
    $checkPet = $conn->prepare("SELECT status FROM pets WHERE id = ?");
    $checkPet->bind_param("i", $pet_id);
    $checkPet->execute();
    $result = $checkPet->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Pet not found"]);
        exit;
    }

    $pet = $result->fetch_assoc();

    if ($pet['status'] !== 'available') {
        echo json_encode(["status" => "error", "message" => "Pet is not available"]);
        exit;
    }

    // Insert application
    $stmt = $conn->prepare("INSERT INTO adoption_applications (user_id, pet_id, message)
                            VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $pet_id, $message);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Application submitted"]);
    } else {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
    }

    $stmt->close();
    $checkPet->close();

} else {
    echo json_encode(["status" => "invalid_request"]);
}

$conn->close();
?>