<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
  // === GET: ambil semua supplier ===
  case 'GET':
    $data = [];
    $result = $conn->query("SELECT idSupplier, namasupplier, namaSales, alamat, noTelepon FROM supplier ORDER BY idSupplier ASC");
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    echo json_encode($data);
    break;

  // === POST: tambah supplier baru ===
  case 'POST':
    $input = json_decode(file_get_contents("php://input"), true);
    $namasupplier = $conn->real_escape_string($input['namasupplier'] ?? '');
    $namaSales = $conn->real_escape_string($input['namaSales'] ?? '');
    $alamat = $conn->real_escape_string($input['alamat'] ?? '');
    $noTelepon = $conn->real_escape_string($input['noTelepon'] ?? '');

    if (empty($namasupplier)) {
      echo json_encode(["success" => false, "message" => "Nama supplier wajib diisi"]);
      exit;
    }

    $sql = "INSERT INTO supplier (namasupplier, namaSales, alamat, noTelepon)
            VALUES ('$namasupplier', '$namaSales', '$alamat', '$noTelepon')";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  // === PUT: update supplier ===
  case 'PUT':
    $input = json_decode(file_get_contents("php://input"), true);
    $idSupplier = intval($input['idSupplier'] ?? 0);
    $namasupplier = $conn->real_escape_string($input['namasupplier'] ?? '');
    $namaSales = $conn->real_escape_string($input['namaSales'] ?? '');
    $alamat = $conn->real_escape_string($input['alamat'] ?? '');
    $noTelepon = $conn->real_escape_string($input['noTelepon'] ?? '');

    $sql = "UPDATE supplier SET 
            namasupplier='$namasupplier', 
            namaSales='$namaSales', 
            alamat='$alamat', 
            noTelepon='$noTelepon'
            WHERE idSupplier=$idSupplier";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  // === DELETE: hapus supplier ===
  case 'DELETE':
    $idSupplier = intval($_GET['id'] ?? 0);
    $sql = "DELETE FROM supplier WHERE idSupplier=$idSupplier";
    if ($conn->query($sql)) {
      echo json_encode(["success" => true]);
    } else {
      echo json_encode(["success" => false, "message" => $conn->error]);
    }
    break;

  default:
    echo json_encode(["success" => false, "message" => "Method tidak dikenal"]);
}
?>
