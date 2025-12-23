<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
  $data = json_decode(file_get_contents("php://input"), true);
  $idProduk = intval($data['idProduk']);
  $idSupplier = intval($data['idSupplier']);
  $jumlah = intval($data['jumlah']);
  $tanggalorder = $data['tanggalorder'] ?? date('Y-m-d');
  $status = 'Pending';

  // Ambil kategori produk
  $q = $conn->prepare("SELECT idKategori FROM produk WHERE idProduk = ?");
  $q->bind_param("i", $idProduk);
  $q->execute();
  $res = $q->get_result()->fetch_assoc();
  $idKategori = $res['idKategori'] ?? null;

  $stmt = $conn->prepare("INSERT INTO purchaseorder (idSupplier, idKategori, idProduk, idUser, jumlah, tanggalorder, tanggalsampai, status)
                           VALUES (?, ?, ?, NULL, ?, ?, NULL, ?)");
  $stmt->bind_param("iiiiss", $idSupplier, $idKategori, $idProduk, $jumlah, $tanggalorder, $status);

  if ($stmt->execute()) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
  }
  exit;
}

if ($method === 'GET') {
  $result = $conn->query("SELECT po.idOrder, p.namaproduk, k.namaKategori, s.namasupplier, po.jumlah, po.tanggalorder, po.status
                          FROM purchaseorder po
                          JOIN produk p ON po.idProduk = p.idProduk
                          JOIN kategori k ON po.idKategori = k.idKategori
                          JOIN supplier s ON po.idSupplier = s.idSupplier
                          ORDER BY po.idOrder DESC");
  $data = [];
  while ($row = $result->fetch_assoc()) $data[] = $row;
  echo json_encode($data);
  exit;
}

if ($method === 'PUT') {
  $id = intval($_GET['id'] ?? 0);
  if ($id <= 0) { echo json_encode(['success' => false, 'message' => 'ID tidak valid']); exit; }

  $update = $conn->prepare("UPDATE purchaseorder SET status='Finish', tanggalsampai=CURDATE() WHERE idOrder=?");
  $update->bind_param("i", $id);
  if ($update->execute()) {
    // Tambah stok produk
    $res = $conn->query("SELECT idProduk, jumlah FROM purchaseorder WHERE idOrder=$id")->fetch_assoc();
    $conn->query("UPDATE produk SET jumlah = jumlah + {$res['jumlah']} WHERE idProduk = {$res['idProduk']}");
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
  }
  exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak dikenali']);
?>
