<?php
header('Content-Type: application/json');

include 'db.php';

// Mengambil data dari Vue.js
$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

// Memeriksa apakah semua data sudah diisi
if ($username == '' || $email == '' || $password == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Semua kolom harus diisi!"
    ]);
    exit;
}

// Memeriksa format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Format email tidak valid!"
    ]);
    exit;
}

// Memeriksa panjang password
if (strlen($password) < 5) {
    echo json_encode([
        "status" => "error",
        "message" => "Password minimal 5 karakter!"
    ]);
    exit;
}

// Memeriksa username dan email
$stmt = $conn->prepare(
    "SELECT id FROM users WHERE username = ? OR email = ?"
);
$stmt->bind_param("ss", $username, $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Username atau email sudah digunakan!"
    ]);
    exit;
}

// Mengamankan password dengan hash
$hash = password_hash($password, PASSWORD_BCRYPT);

// Menyimpan data pengguna
$stmt = $conn->prepare(
    "INSERT INTO users (username, email, password, status)
     VALUES (?, ?, ?, 'offline')"
);

$stmt->bind_param("sss", $username, $email, $hash);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Registrasi berhasil! Silakan login."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Registrasi gagal!"
    ]);
}
?>