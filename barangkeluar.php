<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors',1);

// =====================================================
//  INSERT barang keluar
// =====================================================
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=json_decode(file_get_contents("php://input"),true);
    $idUser=intval($data['idUser']);
    $tanggal=$data['tanggal']??date('Y-m-d');
    $keterangan=$data['keterangan']??'';
    $items=$data['items']??[];

    if(!$idUser || empty($items)){ 
        echo json_encode(['success'=>false,'message'=>'Data tidak lengkap']); exit; 
    }

    $conn->begin_transaction();
    try {
        $stmt=$conn->prepare("INSERT INTO barangkeluar (idUser,jumlah,tanggal,keterangan) VALUES (?,0,?,?)");
        $stmt->bind_param("iss",$idUser,$tanggal,$keterangan);
        $stmt->execute();
        $idKeluar=$stmt->insert_id;

        foreach($items as $i){
            $idProduk=intval($i['idProduk']);
            $qty=intval($i['qty']);
            if($qty <= 0) throw new Exception("Qty harus > 0 untuk produk $idProduk");

            // ambil stok produk saat ini
            $produk=$conn->query("SELECT jumlah,harga FROM produk WHERE idProduk=$idProduk")->fetch_assoc();
            if(!$produk) throw new Exception("Produk ID $idProduk tidak ditemukan");

            $stokSekarang = intval($produk['jumlah']);
            if($stokSekarang < $qty) throw new Exception("Stok produk $idProduk tidak cukup!");

            $stokSetelah = $stokSekarang - $qty;

            // Update stok produk
            $conn->query("UPDATE produk SET jumlah=$stokSetelah WHERE idProduk=$idProduk");

            // Simpan ke detail keluar (stok sebelumnya & stok sesudah)
            $ins = $conn->prepare("INSERT INTO barangkeluaritems (idKeluar,idProduk,stoksekarang,stoksetelahkeluar) VALUES (?,?,?,?)");
            $ins->bind_param("iiii",$idKeluar,$idProduk,$stokSekarang,$stokSetelah);
            $ins->execute();
        }

        $conn->commit();
        echo json_encode(['success'=>true,'message'=>'Barang keluar berhasil disimpan!']);
        exit;

    } catch(Exception $e){
        $conn->rollback();
        echo json_encode(['success'=>false,'message'=>'Gagal menyimpan: '.$e->getMessage()]);
        exit;
    }
}

// =====================================================
//  GET Data Barang Keluar (List + Detail Modal)
// =====================================================
if($_SERVER['REQUEST_METHOD']==='GET'){

    // GET satu item utk modal edit
    if(isset($_GET['idKeluar']) && isset($_GET['idProduk'])){
        $idKeluar = intval($_GET['idKeluar']);
        $idProduk = intval($_GET['idProduk']);

        $res = $conn->query("
            SELECT bkl.idKeluar, 
                   bki.idProduk,
                   bki.stoksekarang, 
                   bki.stoksetelahkeluar,
                   (bki.stoksekarang - bki.stoksetelahkeluar) AS qty,
                   p.harga, 
                   bkl.tanggal, 
                   bkl.keterangan
            FROM barangkeluaritems bki
            JOIN barangkeluar bkl ON bki.idKeluar=bkl.idKeluar
            JOIN produk p ON bki.idProduk=p.idProduk
            WHERE bki.idKeluar=$idKeluar AND bki.idProduk=$idProduk
            LIMIT 1
        ");

        $row = $res->fetch_assoc();
        if($row){ echo json_encode(['success'=>true,'data'=>$row]); }
        else { echo json_encode(['success'=>false,'message'=>'Data tidak ditemukan']); }
        exit;
    }

    // GET list semua transaksi
    $data = [];
    $res = $conn->query("
        SELECT bkl.idKeluar, 
               u.namaUser, 
               p.namaproduk,
               bki.idProduk,
               (bki.stoksekarang - bki.stoksetelahkeluar) AS qty,
               p.harga, 
               bkl.tanggal, 
               bkl.keterangan
        FROM barangkeluar bkl
        JOIN barangkeluaritems bki ON bkl.idKeluar=bki.idKeluar
        JOIN produk p ON bki.idProduk=p.idProduk
        JOIN users u ON bkl.idUser=u.idUser
        ORDER BY bkl.idKeluar DESC
    ");

    while($row=$res->fetch_assoc()) $data[]=$row;
    echo json_encode($data);
    exit;
}

// =====================================================
//  UPDATE (EDIT BARANG KELUAR)
// =====================================================
if($_SERVER['REQUEST_METHOD']==='PUT'){
    $data=json_decode(file_get_contents("php://input"),true);
    $idKeluar = intval($data['idKeluar']);
    $idProduk = intval($data['idProduk']);
    $qtyNew  = intval($data['qty']);
    $keterangan = $data['keterangan'];
    $tanggal = $data['tanggal'];

    if($qtyNew <= 0){ echo json_encode(['success'=>false,'message'=>'Qty harus > 0']); exit; }

    // ambil data lama
    $res = $conn->query("
        SELECT stoksekarang, stoksetelahkeluar
        FROM barangkeluaritems
        WHERE idKeluar=$idKeluar AND idProduk=$idProduk
        LIMIT 1
    ");
    $row = $res->fetch_assoc();
    if(!$row){ echo json_encode(['success'=>false,'message'=>'Item tidak ditemukan']); exit; }

    $stokBefore = intval($row['stoksekarang']);
    $qtyOld = $stokBefore - intval($row['stoksetelahkeluar']);

    $stokBaruProduk = $stokBefore - $qtyNew;
    if($stokBaruProduk < 0){ echo json_encode(['success'=>false,'message'=>'Stok tidak mencukupi']); exit; }

    $conn->begin_transaction();
    try {
        $conn->query("UPDATE produk SET jumlah=$stokBaruProduk WHERE idProduk=$idProduk");
        $conn->query("UPDATE barangkeluaritems SET stoksetelahkeluar=$stokBaruProduk WHERE idKeluar=$idKeluar AND idProduk=$idProduk");
        $conn->query("UPDATE barangkeluar SET tanggal='$tanggal', keterangan='$keterangan' WHERE idKeluar=$idKeluar");

        $conn->commit();
        echo json_encode(['success'=>true,'message'=>'Data berhasil diperbarui!']);
    } catch(Exception $e){
        $conn->rollback();
        echo json_encode(['success'=>false,'message'=>'Gagal update: '.$e->getMessage()]);
    }
    exit;
}

// =====================================================
//  DELETE BARANG KELUAR
// =====================================================
if($_SERVER['REQUEST_METHOD']==='DELETE'){
    $idKeluar = intval($_GET['idKeluar']);
    if(!$idKeluar){ echo json_encode(['success'=>false,'message'=>'idKeluar diperlukan']); exit; }

    $res = $conn->query("SELECT idProduk, stoksekarang, stoksetelahkeluar FROM barangkeluaritems WHERE idKeluar=$idKeluar");

    $items = [];
    while($r = $res->fetch_assoc()) $items[] = $r;

    $conn->begin_transaction();
    try {
        foreach($items as $it){
            $idProduk = intval($it['idProduk']);
            $qty = intval($it['stoksekarang']) - intval($it['stoksetelahkeluar']);
            $conn->query("UPDATE produk SET jumlah = jumlah + $qty WHERE idProduk=$idProduk");
        }

        $conn->query("DELETE FROM barangkeluaritems WHERE idKeluar=$idKeluar");
        $conn->query("DELETE FROM barangkeluar WHERE idKeluar=$idKeluar");

        $conn->commit();
        echo json_encode(['success'=>true,'message'=>'Data berhasil dihapus!']);
    } catch(Exception $e){
        $conn->rollback();
        echo json_encode(['success'=>false,'message'=>'Gagal hapus: '.$e->getMessage()]);
    }
    exit;
}

echo json_encode(['success'=>false,'message'=>'Method tidak dikenali']);
?>
