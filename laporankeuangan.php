<?php
header('Content-Type: application/json');
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ambil filter bulan/tahun (integer)
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

/*
  Logika:
  - total_keluar: SUM( stoksekarang - stoksetelahkeluar ) dari barangkeluaritems
    yang terkait ke barangkeluar pada bulan/tahun yang dipilih (join bki.idKeluar = bk.idKeluar)
  - total_retur: SUM( returitems.jumlah ) untuk produk pada bulan/tahun yang dipilih
  - total_terjual = total_keluar - total_retur (min 0)
  - omset_kotor = total_terjual * produk.harga
*/

$sql = "
SELECT
  p.idProduk,
  p.namaproduk,
  k.namaKategori,
  s.namasupplier,
  COALESCE(SUM(
    CASE
      WHEN bk.idKeluar IS NOT NULL THEN (bki.stoksekarang - bki.stoksetelahkeluar)
      ELSE 0
    END
  ), 0) AS total_keluar,
  COALESCE((
    SELECT SUM(ri.jumlah)
    FROM returitems ri
    JOIN retur r ON ri.idRetur = r.idRetur
    WHERE ri.idProduk = p.idProduk
      AND MONTH(r.tanggal) = ?
      AND YEAR(r.tanggal) = ?
  ), 0) AS total_retur,
  p.harga
FROM produk p
LEFT JOIN kategori k ON p.idKategori = k.idKategori
LEFT JOIN supplier s ON p.idSupplier = s.idSupplier

LEFT JOIN barangkeluaritems bki ON bki.idProduk = p.idProduk
LEFT JOIN barangkeluar bk 
  ON bk.idKeluar = bki.idKeluar
  AND MONTH(bk.tanggal) = ?
  AND YEAR(bk.tanggal) = ?

GROUP BY p.idProduk
ORDER BY p.namaproduk ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success'=>false, 'message'=>'Prepare failed: '.$conn->error]);
    exit;
}

// bind params: bulan,tahun untuk subquery retur, dan bulan,tahun untuk join barangkeluar
$stmt->bind_param("iiii", $bulan, $tahun, $bulan, $tahun);
$stmt->execute();
$res = $stmt->get_result();

$data = [];

while ($row = $res->fetch_assoc()) {
    $total_keluar = (int)$row['total_keluar'];
    $total_retur  = (int)$row['total_retur'];
    $harga        = is_null($row['harga']) ? 0 : (float)$row['harga'];

    $total_terjual = $total_keluar - $total_retur;
    if ($total_terjual < 0) $total_terjual = 0;

    // tampilkan hanya produk yang mempunyai transaksi pada periode (keluar atau retur)
    if ($total_keluar > 0 || $total_retur > 0) {
        $data[] = [
            'idProduk'      => $row['idProduk'],
            'namaproduk'    => $row['namaproduk'],
            'namaKategori'  => $row['namaKategori'],
            'namasupplier'  => $row['namasupplier'],
            'total_keluar'  => $total_keluar,
            'total_retur'   => $total_retur,
            'total_terjual' => $total_terjual,
            'omset_kotor'   => $total_terjual * $harga
        ];
    }
}

echo json_encode($data);
exit;
