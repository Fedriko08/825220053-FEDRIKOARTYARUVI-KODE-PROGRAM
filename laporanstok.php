<?php
include 'db.php';
header('Content-Type: application/json');

// =================== EXPORT CSV ===================
if (isset($_GET['export']) && $_GET['export'] == 'csv') {

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="laporan_stok.csv"');

    $output = fopen("php://output", "w");
    fputcsv($output, ["ID Produk", "Nama Produk", "Kategori", "Supplier", "Jumlah", "Harga", "Total Nilai"]);

    $sql = "SELECT 
                p.idProduk,
                p.namaproduk AS namaProduk,
                p.jumlah,
                p.harga,
                k.namaKategori,
                s.namasupplier
            FROM produk p
            LEFT JOIN kategori k ON p.idKategori = k.idKategori
            LEFT JOIN supplier s ON p.idSupplier = s.idSupplier";

    $res = $conn->query($sql);

    while ($row = $res->fetch_assoc()) {
        fputcsv($output, [
            $row['idProduk'],
            $row['namaProduk'],
            $row['namaKategori'],
            $row['namasupplier'],
            $row['jumlah'],
            $row['harga'],
            $row['jumlah'] * $row['harga']
        ]);
    }

    fclose($output);
    exit;
}

// =================== JSON OUTPUT ===================
$sql = "SELECT 
            p.idProduk,
            p.namaproduk AS namaProduk,
            p.jumlah,
            p.harga,
            k.namaKategori,
            s.namasupplier
        FROM produk p
        LEFT JOIN kategori k ON p.idKategori = k.idKategori
        LEFT JOIN supplier s ON p.idSupplier = s.idSupplier
        ORDER BY p.idProduk ASC";

$res = $conn->query($sql);

$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
exit;
?>
