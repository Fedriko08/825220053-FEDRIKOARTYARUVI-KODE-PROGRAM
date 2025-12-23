<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  // === GET: ambil semua kategori ===
  case 'GET':
    $data = [];
    $query = $conn->query("SELECT idKategori, namaKategori, Deskripsi FROM kategori ORDER BY idKategori ASC");
    while ($row = $query->fetch_assoc()) {
      $data[] = $row;
    }
    echo json_encode($data);
    break;

  // === POST: tambah kategori ===
  case 'POST':
    $input = json_decode(file_get_contents("php://input"), true);
    $namaKategori = $conn->real_escape_string($input['namaKategori'] ?? '');
    $Deskripsi = $conn->real_escape_string($input['Deskripsi'] ?? '');

    if (empty($namaKategori)) {
      echo json_encode(["success" => false, "message" => "Nama kategori wajib diisi"]);
      exit;
    }

    $sql = "INSERT INTO kategori (namaKategori, Deskripsi) VALUES ('$namaKategori', '$Deskripsi')";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  // === PUT: update kategori ===
  case 'PUT':
    $input = json_decode(file_get_contents("php://input"), true);
    $id = intval($input['idKategori'] ?? 0);
    $namaKategori = $conn->real_escape_string($input['namaKategori'] ?? '');
    $Deskripsi = $conn->real_escape_string($input['Deskripsi'] ?? '');

    if ($id <= 0) {
      echo json_encode(["success" => false, "message" => "ID kategori tidak valid"]);
      exit;
    }

    $sql = "UPDATE kategori SET namaKategori='$namaKategori', Deskripsi='$Deskripsi' WHERE idKategori=$id";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  // === DELETE: hapus kategori ===
  case 'DELETE':
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
      echo json_encode(["success" => false, "message" => "ID tidak valid"]);
      exit;
    }

    $sql = "DELETE FROM kategori WHERE idKategori=$id";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  default:
    echo json_encode(["success" => false, "message" => "Metode tidak dikenal"]);
    break;
}
?>
