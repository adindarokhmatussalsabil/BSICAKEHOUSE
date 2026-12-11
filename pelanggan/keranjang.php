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

     <!-- Father Icons  -->
    <script src="https://unpkg.com/feather-icons"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="#" class="navbar-logo">BSI CAKEHOUSE</a>

        <div class="navbar-nav">
            <a href="index.php#home">Home</a>
            <a href="katalog.html">Katalog</a>
            <a href="about.html">Tentang Kami</a>
            <a href="contact.html">Kontak</a>
        </div>

        <div class="navbar-extra">
            <a href="keranjang.php" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
            <a href="../logout.php" id="log-out"><i data-feather="log-out"></i></a>
            <a href="#" id="menu"><i data-feather="menu"></i></a>
        </div>

    </nav>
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

    <a href="form.php" class="btn btn-simpan">+ Pesan Lagi</a>
    <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
</div>

<!-- Father Icons -->
     <script>
      feather.replace();
    </script>

</body>
</html>