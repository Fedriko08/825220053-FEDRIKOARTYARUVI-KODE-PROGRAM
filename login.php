<?php
include "db.php";
header('Content-Type: application/json; charset=utf-8');

// Ambil input bisa dari FormData (POST biasa) atau JSON
$input = json_decode(file_get_contents("php://input"), true);
$username = $_POST['username'] ?? ($input['username'] ?? '');
$password = $_POST['password'] ?? ($input['password'] ?? '');

// Jika login dummy (admin/owner manual)
if (($username === 'admin' && $password === '123') || ($username === 'owner' && $password === '123')) {
    $role = ($username === 'admin') ? 'admin' : 'owner';
    echo json_encode(["success" => true, "role" => $role, "namaUser" => ucfirst($role)]);
    exit;
}

// Jika ingin login berdasarkan tabel users
if (!empty($username) && !empty($password)) {
    // Pastikan tabel users minimal punya kolom namaUser & role
    $stmt = $conn->prepare("SELECT idUser, namaUser, role FROM users WHERE namaUser = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Password belum disimpan di DB, jadi login tanpa password
        echo json_encode([
            "success" => true,
            "role" => $user['role'],
            "namaUser" => $user['namaUser']
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "User tidak ditemukan"]);
    }
    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Username atau password kosong"]);
}
?>
