<?php
require_once __DIR__ . "/db_connect.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $application_id = $_POST['application_id'] ?? '';
    $new_status = $_POST['status'] ?? '';

    if ($application_id === '' || ($new_status !== 'approved' && $new_status !== 'rejected')) {
        echo json_encode(["status" => "error", "message" => "Invalid request"]);
        exit;
    }

    // Get application info
    $stmt = $conn->prepare("SELECT user_id, pet_id FROM adoption_applications WHERE id = ?");
    $stmt->bind_param("i", $application_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Application not found"]);
        exit;
    }

    $application = $result->fetch_assoc();
    $user_id = $application['user_id'];
    $pet_id = $application['pet_id'];

    // Update application status
    $updateStmt = $conn->prepare("UPDATE adoption_applications SET status = ? WHERE id = ?");
    $updateStmt->bind_param("si", $new_status, $application_id);
    $updateStmt->execute();

    // If approved → mark pet adopted + create adoption record
    if ($new_status === 'approved') {

        // Update pet status
        $petStmt = $conn->prepare("UPDATE pets SET status = 'adopted' WHERE id = ?");
        $petStmt->bind_param("i", $pet_id);
        $petStmt->execute();

        // Insert adoption record (QR will be added later)
        $recordStmt = $conn->prepare("INSERT INTO adoption_records (user_id, pet_id, adoption_date, qr_code_path)
                                      VALUES (?, ?, CURDATE(), '')");
        $recordStmt->bind_param("ii", $user_id, $pet_id);
        $recordStmt->execute();

        $petStmt->close();
        $recordStmt->close();
    }

    echo json_encode(["status" => "success", "message" => "Application updated"]);

    $stmt->close();
    $updateStmt->close();

} else {
    echo json_encode(["status" => "invalid_request"]);
}

$conn->close();
?>