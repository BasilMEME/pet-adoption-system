<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

$record_id = $_POST['record_id'] ?? '';

if ($record_id === '') {
    echo json_encode(["status" => "error", "message" => "Missing record_id"]);
    exit;
}

$sql = "
SELECT ar.id, ar.adoption_date,
       u.full_name, u.email,
       p.name AS pet_name, p.breed, p.age, p.gender
FROM adoption_records ar
JOIN users u ON ar.user_id = u.id
JOIN pets p ON ar.pet_id = p.id
WHERE ar.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $record_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid QR"]);
    exit;
}

echo json_encode([
    "status" => "success",
    "record" => $res->fetch_assoc()
]);

$stmt->close();
$conn->close();
?>