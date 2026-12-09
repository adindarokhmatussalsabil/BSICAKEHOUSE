<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['admin'])){
  header("Location: ../login.php");
  exit;
}

if(isset($_POST['cupdate'])){
 $db->save("pesanan", [
    'status' => $_POST['status']
  ], ['id' => $_POST['id']]);

  header("Location: pesanan.php");
  exit;
}

$data = $db->show("pesanan"); 
  
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | BSI LAUNDRY</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-order-page">

<div class="admin-order-content">
    <h3 class="mb-3">Kelola Pesanan</h3>

    <?php foreach($data as $d){
        $layanan = $db->get("katalog", ['id' => $d['id_katalog']]);
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <b>#<?= $d['id'] ?> - <?= $d['nama'] ?></b>
            (<?= $layanan['katalog'] ?>)<br>
            Tanggal Pesanan: <?= date('d-m-Y H:i', strtotime($d['tanggal'])) ?><br>
            Jumlah: <?= $d['jumlah'] ?> pcs<br>
            Harga Satuan: Rp <?= number_format($layanan['harga'],0,',','.') ?><br>Total Harga: <b>Rp <?= number_format($d['total_harga'],0,',','.') ?></b><br>
            Alamat: <?= $d['alamat'] ?>

            <form method="post" class="form-inline mt-2">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">

                <select name="status" class="form-control mr-2">
                    <option <?php if($d['status']=="Menunggu") echo "selected"; ?>>Menunggu</option>
                    <option <?php if($d['status']=="Diproses") echo "selected"; ?>>Diproses</option>
                    <option <?php if($d['status']=="Selesai") echo "selected"; ?>>Selesai</option>
                </select>

                <button name="cupdate" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
    <?php } ?>
</div>
</body>
</html>