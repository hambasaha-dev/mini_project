<?php
header('Content-Type: application/json');
include 'db.php';

if (isset($_SESSION['user_id'])) {

    $id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "UPDATE users SET status = 'offline' WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

$_SESSION = [];

session_destroy();

echo json_encode([
    "status" => "success",
    "message" => "Logout berhasil!"
]);
?>