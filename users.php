<?php
header('Content-Type: application/json');
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

  case 'GET': // ambil semua user
    $data = [];
    $query = $conn->query("SELECT idUser, namaUser, email, role FROM users ORDER BY idUser ASC");
    while ($row = $query->fetch_assoc()) {
      $data[] = $row;
    }
    echo json_encode($data);
    break;

  case 'POST': // tambah user
    $input = json_decode(file_get_contents("php://input"), true);
    $namaUser = $conn->real_escape_string($input['namaUser']);
    $email = $conn->real_escape_string($input['email']);
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($input['role']);

    $sql = "INSERT INTO users (namaUser, email, password, role) VALUES ('$namaUser', '$email', '$password', '$role')";
    if ($conn->query($sql)) echo json_encode(["success" => true]);
    else echo json_encode(["success" => false, "message" => $conn->error]);
    break;

  case 'PUT': // edit user
    $input = json_decode(file_get_contents("php://input"), true);
    $id = intval($input['idUser']);
    $namaUser = $conn->real_escape_string($input['namaUser']);
    $email = $conn->real_escape_string($input['email']);
    $role = $conn->real_escape_string($input['role']);

    $sql = "UPDATE users SET namaUser='$namaUser', email='$email', role='$role' WHERE idUser=$id";
    if ($conn->query($sql)) echo json_encode(["success" => true]);
    else echo json_encode(["success" => false, "message" => $conn->error]);
    break;

  case 'DELETE': // hapus user
    $id = intval($_GET['id']);
    $sql = "DELETE FROM users WHERE idUser=$id";
    if ($conn->query($sql)) echo json_encode(["success" => true]);
    else echo json_encode(["success" => false, "message" => $conn->error]);
    break;

  default:
    echo json_encode(["success" => false, "message" => "Method tidak didukung"]);
    break;
}
?>
