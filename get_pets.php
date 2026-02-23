<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

$sql = "SELECT id, name, breed, age, gender, description, health_status, image, status 
        FROM pets 
        WHERE status = 'available'";

$result = $conn->query($sql);

$pets = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row;
    }
}

echo json_encode([
    "status" => "success",
    "pets" => $pets
]);

$conn->close();
?>