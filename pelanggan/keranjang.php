<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['pelanggan'])){
  header("Location: ../login.php");
  exit;
}

// pesanan milik user yang login, yang terbaru di atas
$data = $db->sql("SELECT * FROM pesanan WHERE id_user = '".$_SESSION['id_user']."' ORDER BY id DESC"); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya | BSI CAKEHOUSE</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-3">Pesanan Saya</h2>

    <?php if(isset($_GET['baru'])){ ?>
        <div class="alert alert-success">Pesanan berhasil dibuat!</div>
    <?php } ?>

    <?php if(count($data) == 0){ ?>
        <div class="alert alert-secondary">Belum ada pesanan.</div>
    <?php } ?>

    <?php foreach($data as $d){
        $layanan = $db->get("katalog", ['id' => $d['id_katalog']]);
    ?>
    <div class="card mb-3">
        <div class="card-body">
            <h5><?= $layanan['katalog'] ?> <small class="text-muted">(#<?= $d['id'] ?>)</small></h5>
            <p class="mb-1">Status: <b><?= $d['status'] ?></b></p>
            <p class="mb-1">Atas nama: <?= $d['nama'] ?></p>
            <p class="mb-1">Alamat: <?= $d['alamat'] ?></p>
            <p class="mb-1">Jumlah: <b><?= $d['jumlah'] ?> buah/kotak</b></p>
            <h5>Total: Rp <?= number_format($d['total_harga'],0,',','.') ?>
            </h5>
        </div>
    </div>
    <?php } ?>

    <a href="form.html" class="btn btn-simpan">+ Pesan Lagi</a>
    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
</div>
</body>
</html>