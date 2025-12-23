<?php
include 'db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

  // ============================================================
  // GET DATA PRODUK (Fix: kirim idKategori & idSupplier)
  // ============================================================
  case 'GET':
    $sql = "SELECT 
              p.idProduk, 
              p.namaproduk, 
              p.harga, 
              p.jumlah,

              k.idKategori,
              k.namaKategori, 

              s.idSupplier,
              s.namasupplier

            FROM produk p
            LEFT JOIN kategori k ON p.idKategori = k.idKategori
            LEFT JOIN supplier s ON p.idSupplier = s.idSupplier
            ORDER BY p.idProduk DESC";

    $res = $conn->query($sql);
    $data = [];

    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    break;



  // ============================================================
  // TAMBAH PRODUK (manual ID Produk)
  // ============================================================
  case 'POST':
    $input = json_decode(file_get_contents("php://input"), true);

    $idProduk = $conn->real_escape_string($input['idProduk']);
    $namaProduk = $conn->real_escape_string($input['namaProduk']);
    $idKategori = intval($input['idKategori']);
    $idSupplier = intval($input['idSupplier']);
    $harga = floatval($input['harga']);

    // Insert dengan ID produk manual
    $sql = "INSERT INTO produk (idProduk, namaproduk, idKategori, idSupplier, jumlah, harga)
            VALUES ('$idProduk', '$namaProduk', $idKategori, $idSupplier, 0, $harga)";

    if ($conn->query($sql)) {
      echo json_encode(['success' => true]);
    } else {
      echo json_encode(['success' => false, 'message' => $conn->error]);
    }

    break;



  // ============================================================
  // HAPUS PRODUK
  // ============================================================
  case 'DELETE':
    $id = $conn->real_escape_string($_GET['id']);
    $conn->query("DELETE FROM produk WHERE idProduk='$id'");
    echo json_encode(['success' => true]);
    break;



  // ============================================================
  // METHOD TIDAK DIKENALI
  // ============================================================
  default:
    echo json_encode(['success' => false, 'message' => 'Method tidak dikenali']);
}
