<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = json_decode(file_get_contents("php://input"), true);
  if (!$data) { echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']); exit; }

  $idProduk = intval($data['idProduk']);
  $permintaan = floatval($data['permintaan']);
  $biayaPemesanan = floatval($data['biayapemesanan']);
  $biayaPenyimpanan = floatval($data['biayapenyimpanan']);
  $jumlah = floatval($data['jumlah']);

  if (!$idProduk || !$permintaan || !$biayaPemesanan || !$biayaPenyimpanan) {
    echo json_encode(['success' => false, 'message' => 'Input tidak lengkap']);
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO eoq (idProduk, permintaan, biayapemesanan, biayapenyimpanan, jumlah) 
                          VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("idddd", $idProduk, $permintaan, $biayaPemesanan, $biayaPenyimpanan, $jumlah);

  if ($stmt->execute()) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
  }
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $result = $conn->query("SELECT e.idPerhitungan, e.permintaan, e.biayapemesanan, e.biayapenyimpanan, e.jumlah, p.namaproduk 
                          FROM eoq e JOIN produk p ON e.idProduk = p.idProduk ORDER BY e.idPerhitungan DESC");
  $data = [];
  while ($row = $result->fetch_assoc()) $data[] = $row;
  echo json_encode($data);
  exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak dikenali']);
?>
