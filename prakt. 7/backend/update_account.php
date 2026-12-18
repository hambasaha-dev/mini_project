<?php
header('Content-Type: application/json');
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "Silakan login terlebih dahulu!"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $_SESSION['user_id'];
$email = trim($data['email'] ?? '');
$oldPassword = $data['current_password'] ?? '';
$newPassword = $data['new_password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Email tidak valid!"
    ]);
    exit;
}

// Mengambil password lama
$stmt = $conn->prepare(
    "SELECT password FROM users WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// Memeriksa password lama
if (!$user || !password_verify($oldPassword, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Password lama salah!"
    ]);
    exit;
}

// Memeriksa email sudah digunakan atau belum
$stmt = $conn->prepare(
    "SELECT id FROM users WHERE email = ? AND id != ?"
);
$stmt->bind_param("si", $email, $id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email sudah digunakan!"
    ]);
    exit;
}

// Memperbarui email dan password
if ($newPassword != '') {

    if (strlen($newPassword) < 5) {
        echo json_encode([
            "status" => "error",
            "message" => "Password baru minimal 5 karakter!"
        ]);
        exit;
    }

    $hash = password_hash($newPassword, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "UPDATE users SET email = ?, password = ? WHERE id = ?"
    );
    $stmt->bind_param("ssi", $email, $hash, $id);

} else {

    $stmt = $conn->prepare(
        "UPDATE users SET email = ? WHERE id = ?"
    );
    $stmt->bind_param("si", $email, $id);
}

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil diperbarui!"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal memperbarui data!"
    ]);
}
?>