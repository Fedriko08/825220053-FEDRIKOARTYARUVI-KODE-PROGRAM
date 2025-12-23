<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors',1);

if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=json_decode(file_get_contents("php://input"),true);
    $idUser=intval($data['idUser']);
    $tanggal=$data['tanggal']??date('Y-m-d');
    $keterangan=$data['keterangan']??'';
    $items=$data['items']??[];

    if(!$idUser || empty($items)){ echo json_encode(['success'=>false,'message'=>'Data tidak lengkap']); exit; }

    $stmt=$conn->prepare("INSERT INTO retur (idUser,tanggal,keterangan) VALUES (?,?,?)");
    $stmt->bind_param("iss",$idUser,$tanggal,$keterangan);
    $stmt->execute();
    $idRetur=$stmt->insert_id;

    foreach($items as $i){
        $idProduk=intval($i['idProduk']);
        $qty=intval($i['qty']);
        $produk=$conn->query("SELECT jumlah FROM produk WHERE idProduk=$idProduk")->fetch_assoc();
        $stokSekarang=$produk['jumlah'];
        $stokSetelah=$stokSekarang+$qty;
        $conn->query("UPDATE produk SET jumlah=$stokSetelah WHERE idProduk=$idProduk");
        $stmt2=$conn->prepare("INSERT INTO returitems (idRetur,idProduk,jumlah) VALUES (?,?,?)");
        $stmt2->bind_param("iii",$idRetur,$idProduk,$qty);
        $stmt2->execute();
    }
    echo json_encode(['success'=>true,'message'=>'Retur berhasil disimpan!']);
    exit;
}

if($_SERVER['REQUEST_METHOD']==='GET'){
    if(isset($_GET['idRetur']) && isset($_GET['idProduk'])){
        $idRetur=intval($_GET['idRetur']);
        $idProduk=intval($_GET['idProduk']);
        $res=$conn->query("SELECT ri.jumlah as qty, r.keterangan, r.tanggal
                           FROM returitems ri
                           JOIN retur r ON ri.idRetur=r.idRetur
                           WHERE ri.idRetur=$idRetur AND ri.idProduk=$idProduk");
        $row=$res->fetch_assoc();
        echo json_encode(['success'=>true,'data'=>$row]);
        exit;
    } else {
        $data=[];
        $res=$conn->query("SELECT r.idRetur, u.namaUser, p.namaproduk, ri.jumlah as qty, r.tanggal, r.keterangan, ri.idProduk
                           FROM retur r
                           JOIN returitems ri ON r.idRetur=ri.idRetur
                           JOIN produk p ON ri.idProduk=p.idProduk
                           JOIN users u ON r.idUser=u.idUser
                           ORDER BY r.idRetur DESC");
        while($row=$res->fetch_assoc()) $data[]=$row;
        echo json_encode($data);
        exit;
    }
}

if($_SERVER['REQUEST_METHOD']==='PUT'){
    $data=json_decode(file_get_contents("php://input"),true);
    $idRetur=intval($data['idRetur']);
    $idProduk=intval($data['idProduk']);
    $qty=intval($data['qty']);
    $keterangan=$data['keterangan'];
    $tanggal=$data['tanggal'];

    $res=$conn->query("SELECT ri.jumlah as qtylama, p.jumlah as stokproduk
                       FROM returitems ri
                       JOIN produk p ON ri.idProduk=p.idProduk
                       WHERE ri.idRetur=$idRetur AND ri.idProduk=$idProduk");
    $row=$res->fetch_assoc();
    $qtyLama=$row['qtylama'];
    $stokProduk=$row['stokproduk'];
    $selisih=$qty-$qtyLama;
    $stokBaru=$stokProduk+$selisih;
    if($stokBaru<0){ echo json_encode(['success'=>false,'message'=>'Stok tidak cukup!']); exit; }

    $conn->query("UPDATE produk SET jumlah=$stokBaru WHERE idProduk=$idProduk");
    $conn->query("UPDATE returitems SET jumlah=$qty WHERE idRetur=$idRetur AND idProduk=$idProduk");
    $conn->query("UPDATE retur SET tanggal='$tanggal', keterangan='$keterangan' WHERE idRetur=$idRetur");

    echo json_encode(['success'=>true,'message'=>'Retur berhasil diperbarui!']);
    exit;
}

if($_SERVER['REQUEST_METHOD']==='DELETE'){
    $idRetur=intval($_GET['idRetur']);
    $res=$conn->query("SELECT idProduk,jumlah FROM returitems WHERE idRetur=$idRetur");
    while($row=$res->fetch_assoc()){
        $idProduk=$row['idProduk'];
        $qty=$row['jumlah'];
        $produk=$conn->query("SELECT jumlah FROM produk WHERE idProduk=$idProduk")->fetch_assoc();
        $stokSekarang=$produk['jumlah']-$qty;
        $conn->query("UPDATE produk SET jumlah=$stokSekarang WHERE idProduk=$idProduk");
    }
    $conn->query("DELETE FROM returitems WHERE idRetur=$idRetur");
    $conn->query("DELETE FROM retur WHERE idRetur=$idRetur");
    echo json_encode(['success'=>true,'message'=>'Retur berhasil dihapus!']);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Method tidak dikenali']);
?>
