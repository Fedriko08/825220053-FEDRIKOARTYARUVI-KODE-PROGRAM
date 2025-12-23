<?php
include 'db.php';
header('Content-Type: application/json');

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// ====== RINGKASAN ======
$qSummary = $conn->query("
  SELECT 
      COUNT(DISTINCT bk.idKeluar) AS total_transaksi,
      COALESCE(SUM(bki.qty), 0) AS total_barang
  FROM barangkeluar bk
  LEFT JOIN barangkeluaritems bki 
      ON bk.idKeluar = bki.idBarangKeluar
  WHERE MONTH(bk.tanggal) = '$bulan' 
    AND YEAR(bk.tanggal) = '$tahun'
");

$summary = $qSummary->fetch_assoc();

// ====== PRODUK TERLARIS ======
$qTop = $conn->query("
  SELECT 
      p.namaproduk AS namaProduk,
      COALESCE(SUM(bki.qty), 0) AS total
  FROM barangkeluaritems bki
  JOIN produk p ON p.idProduk = bki.idProduk
  JOIN barangkeluar bk ON bk.idKeluar = bki.idBarangKeluar
  WHERE MONTH(bk.tanggal) = '$bulan'
    AND YEAR(bk.tanggal) = '$tahun'
  GROUP BY p.idProduk
  HAVING total > 0
  ORDER BY total DESC
  LIMIT 5
");

$items = [];
while ($row = $qTop->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode([
  'bulan' => date('F Y', strtotime("$tahun-$bulan-01")),
  'total_transaksi' => $summary['total_transaksi'] ?? 0,
  'total_barang' => $summary['total_barang'] ?? 0,
  'items' => $items
]);
