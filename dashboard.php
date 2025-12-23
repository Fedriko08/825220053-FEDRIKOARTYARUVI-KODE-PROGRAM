<?php
include 'db.php';
header('Content-Type: application/json');

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Total transaksi dan barang keluar
$qSummary = $conn->prepare("
  SELECT COUNT(DISTINCT bk.idKeluar) AS total_transaksi,
         COALESCE(SUM(bki.stoksetelahkeluar), 0) AS total_barang
  FROM barangkeluar bk
  LEFT JOIN barangkeluaritems bki ON bk.idKeluar = bki.idBarangKeluar
  WHERE MONTH(bk.tanggal) = ? AND YEAR(bk.tanggal) = ?
");
$qSummary->bind_param("ii", $bulan, $tahun);
$qSummary->execute();
$summary = $qSummary->get_result()->fetch_assoc();

// Top 5 produk terjual
$qTop = $conn->prepare("
  SELECT p.namaproduk, SUM(bki.stoksetelahkeluar) AS total
  FROM barangkeluaritems bki
  JOIN produk p ON bki.idProduk = p.idProduk
  JOIN barangkeluar bk ON bk.idKeluar = bki.idBarangKeluar
  WHERE MONTH(bk.tanggal) = ? AND YEAR(bk.tanggal) = ?
  GROUP BY p.idProduk
  ORDER BY total DESC
  LIMIT 5
");
$qTop->bind_param("ii", $bulan, $tahun);
$qTop->execute();
$resTop = $qTop->get_result();

$items = [];
while ($row = $resTop->fetch_assoc()) {
  $items[] = $row;
}

echo json_encode([
  'bulan' => date("F Y", mktime(0,0,0,$bulan,1,$tahun)),
  'total_transaksi' => $summary['total_transaksi'] ?? 0,
  'total_barang' => $summary['total_barang'] ?? 0,
  'items' => $items
]);
