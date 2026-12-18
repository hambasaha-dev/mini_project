<?php
header('Content-Type: application/json');
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);

    echo json_encode([
        "status" => "error",
        "message" => "Belum login!"
    ]);
    exit;
}

$id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT id, username, email, status
     FROM users WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        "status" => "success",
        "user" => $user
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "Pengguna tidak ditemukan!"
    ]);
}
?>