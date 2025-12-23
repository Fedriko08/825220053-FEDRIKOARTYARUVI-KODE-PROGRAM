<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

/*
FIX UTAMA:
Qty barang masuk / keluar TIDAK BOLEH dihitung dari stok terbaru.
Maka kita hitung hanya dari transaksi bulan itu saja.
*/

$sql = "
SELECT 
    p.idProduk,
    p.namaproduk,
    k.namaKategori,
    s.namasupplier,

    -- TOTAL MASUK (benar)
    COALESCE((
        SELECT SUM(bmi.stoksetelahmasuk - bmi.stoksekarang)
        FROM barangmasukitems bmi
        JOIN barangmasuk bm ON bmi.idMasuk = bm.idMasuk
        WHERE bmi.idProduk = p.idProduk
        AND MONTH(bm.tanggal) = ?
        AND YEAR(bm.tanggal) = ?
    ), 0) AS total_masuk,

    -- TOTAL KELUAR (benar)
    COALESCE((
        SELECT SUM(bki.stoksekarang - bki.stoksetelahkeluar)
        FROM barangkeluaritems bki
        JOIN barangkeluar bk ON bki.idKeluar = bk.idKeluar
        WHERE bki.idProduk = p.idProduk
        AND MONTH(bk.tanggal) = ?
        AND YEAR(bk.tanggal) = ?
    ), 0) AS total_keluar,

    -- TOTAL RETUR (benar)
    COALESCE((
        SELECT SUM(ri.jumlah)
        FROM returitems ri
        JOIN retur r ON ri.idRetur = r.idRetur
        WHERE ri.idProduk = p.idProduk
        AND MONTH(r.tanggal) = ?
        AND YEAR(r.tanggal) = ?
    ), 0) AS total_retur,

    -- STOK AKHIR
    p.jumlah AS stok_akhir

FROM produk p
LEFT JOIN kategori k ON p.idKategori = k.idKategori
LEFT JOIN supplier s ON p.idSupplier = s.idSupplier

GROUP BY p.idProduk
ORDER BY p.namaproduk ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiii", $bulan, $tahun, $bulan, $tahun, $bulan, $tahun);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $row['total_masuk'] = intval($row['total_masuk']);
    $row['total_keluar'] = intval($row['total_keluar']);
    $row['total_retur']  = intval($row['total_retur']);
    $row['stok_akhir']   = intval($row['stok_akhir']);
    $data[] = $row;
}

echo json_encode($data);
?>
