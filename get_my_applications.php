<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

$user_id = $_GET['user_id'] ?? '';

if ($user_id === '') {
    echo json_encode(["status" => "error", "message" => "Missing user_id"]);
    exit;
}

$sql = "
SELECT 
    a.id AS application_id,
    a.status AS application_status,
    a.message,
    a.created_at,
    p.id AS pet_id,
    p.name AS pet_name,
    p.breed,
    p.age,
    p.gender,
    p.health_status,
    p.image
FROM adoption_applications a
JOIN pets p ON a.pet_id = p.id
WHERE a.user_id = ?
ORDER BY a.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$applications = [];
while ($row = $result->fetch_assoc()) {
    $applications[] = $row;
}

echo json_encode(["status" => "success", "applications" => $applications]);

$stmt->close();
$conn->close();
?>