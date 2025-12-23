<?php
include 'db.php';
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ====== Total Transaksi & Total Barang Terjual ======
// ====== Total Transaksi & Total Barang Terjual ======
$sqlSummary = "
SELECT 
    COUNT(DISTINCT bk.idKeluar) AS totaltransaksi,
    COALESCE(SUM(bki.stoksetelahkeluar),0) AS totalbarang
FROM barangkeluar bk
LEFT JOIN barangkeluaritems bki ON bk.idKeluar = bki.idBarangKeluar
";

// ====== 5 Produk Terlaris ======
$sqlTop = "
SELECT 
    p.idProduk,
    p.namaProduk,
    k.namaKategori,
    p.jumlah AS stok,
    COALESCE(SUM(bki.stoksetelahkeluar),0) AS terjual
FROM barangkeluaritems bki
JOIN produk p ON p.idProduk = bki.idProduk
JOIN kategori k ON k.idKategori = p.idKategori
JOIN barangkeluar bk ON bk.idKeluar = bki.idBarangKeluar
GROUP BY p.idProduk
ORDER BY terjual DESC
LIMIT 5
";


$resultTop = $conn->query($sqlTop);
$topItems = [];
while($row = $resultTop->fetch_assoc()){
    // Tentukan status stok
    $stok = (int)$row['stok'];
    if($stok <= 5){
        $status = "Bahaya";
    } elseif($stok <= 10){
        $status = "Tipis";
    } else {
        $status = "Aman";
    }

    $row['status'] = $status;
    $topItems[] = $row;
}

// Output JSON
echo json_encode([
    'totaltransaksi' => $summary['totaltransaksi'] ?? 0,
    'totalbarang' => $summary['totalbarang'] ?? 0,
    'topItems' => $topItems
]);
