<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        $stmt = $conn->prepare(
            "UPDATE users SET status = 'online' WHERE id = ?"
        );
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();

        echo json_encode([
            "status" => "success",
            "message" => "Login berhasil!",
            "user" => [
                "id" => $user['id'],
                "username" => $user['username'],
                "email" => $user['email']
            ]
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Password salah!"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Username tidak ditemukan!"
    ]);
}
?>