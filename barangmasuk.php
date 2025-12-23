<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors',1);


// ============================
// POST (TAMBAH BARANG MASUK)
// ============================
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=json_decode(file_get_contents("php://input"),true);
    if(!$data){ echo json_encode(['success'=>false,'message'=>'Data kosong']); exit; }

    $idUser=intval($data['idUser']);
    $tanggal=$data['tanggal'] ?? date('Y-m-d');
    $keterangan=$data['keterangan'] ?? '';
    $items=$data['items'] ?? [];

    if(!$idUser || empty($items)){ 
        echo json_encode(['success'=>false,'message'=>'Data kurang lengkap']); 
        exit; 
    }

    // insert master
    $stmt=$conn->prepare("INSERT INTO barangmasuk (idUser,jumlah,tanggal,keterangan) VALUES (?,0,?,?)");
    $stmt->bind_param("iss",$idUser,$tanggal,$keterangan);
    $stmt->execute();
    $idMasuk=$stmt->insert_id;

    foreach($items as $i){
        $idProduk=intval($i['idProduk']);
        $qty=intval($i['qty']);
        $harga=floatval($i['harga']);

        // stok terbaru
        $produk=$conn->query("SELECT jumlah FROM produk WHERE idProduk=$idProduk")->fetch_assoc();
        $stokSekarang=$produk ? intval($produk['jumlah']) : 0;

        // stok setelah transaksi
        $stokSetelah=$stokSekarang + $qty;

        // update produk
        $conn->query("UPDATE produk SET jumlah=$stokSetelah, harga=$harga WHERE idProduk=$idProduk");

        // simpan item
        $conn->query("INSERT INTO barangmasukitems 
                      (idMasuk,idProduk,stoksekarang,stoksetelahmasuk,stokakhir)
                      VALUES ($idMasuk,$idProduk,$stokSekarang,$stokSetelah,$stokSetelah)");
    }

    echo json_encode(['success'=>true,'message'=>'Transaksi berhasil disimpan!']);
    exit;
}


// ============================
// GET DETAIL ITEM
// ============================
if($_SERVER['REQUEST_METHOD']==='GET'){
    if(isset($_GET['idMasuk']) && isset($_GET['idProduk'])){
        $idMasuk=intval($_GET['idMasuk']);
        $idProduk=intval($_GET['idProduk']);

        $res=$conn->query("
            SELECT 
                bm.idMasuk,
                bmi.idProduk,
                (bmi.stoksetelahmasuk - bmi.stoksekarang) AS qty,
                p.harga,
                bm.tanggal,
                bm.keterangan
            FROM barangmasukitems bmi
            JOIN barangmasuk bm ON bmi.idMasuk=bm.idMasuk
            JOIN produk p ON bmi.idProduk=p.idProduk
            WHERE bmi.idMasuk=$idMasuk AND bmi.idProduk=$idProduk
        ");

        echo json_encode(['success'=>true,'data'=>$res->fetch_assoc()]);
        exit;
    }

    // ambil semua data
    $data=[];
    $res=$conn->query("
        SELECT 
            bm.idMasuk,
            u.namaUser,
            p.namaproduk,
            (bmi.stoksetelahmasuk - bmi.stoksekarang) AS qty,
            p.harga,
            bm.tanggal,
            bm.keterangan,
            bmi.idProduk
        FROM barangmasuk bm
        JOIN barangmasukitems bmi ON bm.idMasuk=bmi.idMasuk
        JOIN produk p ON bmi.idProduk=p.idProduk
        JOIN users u ON bm.idUser=u.idUser
        ORDER BY bm.idMasuk DESC
    ");

    while($row=$res->fetch_assoc()) $data[]=$row;

    echo json_encode($data);
    exit;
}


// ============================
// UPDATE BARANG MASUK
// ============================
if($_SERVER['REQUEST_METHOD']==='PUT'){
    $data=json_decode(file_get_contents("php://input"),true);

    $idMasuk=intval($data['idMasuk']);
    $idProduk=intval($data['idProduk']);
    $qtyBaru=intval($data['qty']);
    $harga=floatval($data['harga']);
    $keterangan=$data['keterangan'];
    $tanggal=$data['tanggal'];

    // data lama
    $res=$conn->query("
        SELECT 
            bmi.stoksekarang,
            bmi.stoksetelahmasuk,
            p.jumlah AS stokproduk
        FROM barangmasukitems bmi
        JOIN produk p ON bmi.idProduk=p.idProduk
        WHERE bmi.idMasuk=$idMasuk AND bmi.idProduk=$idProduk
    ");

    $row=$res->fetch_assoc();

    $qtyLama = $row['stoksetelahmasuk'] - $row['stoksekarang'];
    $stokProduk = intval($row['stokproduk']);

    // selisih
    $selisih = $qtyBaru - $qtyLama;
    $stokBaruProduk = $stokProduk + $selisih;

    // update produk
    $conn->query("UPDATE produk SET jumlah=$stokBaruProduk, harga=$harga WHERE idProduk=$idProduk");

    // update item
    $stokSetelahBaru = $row['stoksekarang'] + $qtyBaru;

    $conn->query("
        UPDATE barangmasukitems SET
        stoksetelahmasuk=$stokSetelahBaru,
        stokakhir=$stokSetelahBaru
        WHERE idMasuk=$idMasuk AND idProduk=$idProduk
    ");

    // update master
    $conn->query("
        UPDATE barangmasuk 
        SET tanggal='$tanggal', keterangan='$keterangan'
        WHERE idMasuk=$idMasuk
    ");

    echo json_encode(['success'=>true,'message'=>'Data berhasil diperbarui!']);
    exit;
}


// ============================
// DELETE BARANG MASUK
// ============================
if($_SERVER['REQUEST_METHOD']==='DELETE'){
    $idMasuk=intval($_GET['idMasuk']);

    $res=$conn->query("
        SELECT idProduk, stoksekarang, stoksetelahmasuk 
        FROM barangmasukitems 
        WHERE idMasuk=$idMasuk
    ");

    while($row=$res->fetch_assoc()){
        $idProduk=$row['idProduk'];
        $qtyMasuk = $row['stoksetelahmasuk'] - $row['stoksekarang'];

        // kembalikan stok ke produk
        $produk=$conn->query("SELECT jumlah FROM produk WHERE idProduk=$idProduk")->fetch_assoc();
        $stokBaru = intval($produk['jumlah']) - $qtyMasuk;

        $conn->query("UPDATE produk SET jumlah=$stokBaru WHERE idProduk=$idProduk");
    }

    // hapus item & header
    $conn->query("DELETE FROM barangmasukitems WHERE idMasuk=$idMasuk");
    $conn->query("DELETE FROM barangmasuk WHERE idMasuk=$idMasuk");

    echo json_encode(['success'=>true,'message'=>'Data berhasil dihapus!']);
    exit;
}


echo json_encode(['success'=>false,'message'=>'Method tidak dikenali']);
?>
