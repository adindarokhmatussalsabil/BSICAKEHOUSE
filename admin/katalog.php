<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['admin'])){
  header("Location: ../login.php");
  exit;
}

$pesan = "";

if(isset($_POST['cupdate'])){
  $db->save("katalog", [
    'katalog' => $_POST['nama'],
    'harga'   => $_POST['harga']
  ], ['id' => $_POST['id']]);
  header("Location: katalog.php");
  exit;
}

if(isset($_POST['ctambah'])){
  $db->insert("katalog", [
    'katalog' => $_POST['nama'],
    'harga' => $_POST['harga']
  ]);
  header("Location: katalog.php");
  exit;
}

if(isset($_POST['chapus'])){
  $dipakai = $db->countWhere("pesanan", ['id_katalog' => $_POST['id']]);
  if($dipakai > 0){
    $pesan = "Produk ini sudah dipakai pesanan, tidak bisa dihapus.";
  } else {
    $db->del("katalog", ['id' => $_POST['id']]);
    header("Location: katalog.php");
    exit;
  }
}

$data = $db->show("katalog");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan | BSI CAKEHOUSE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-4">
    <h3>Layanan & Harga</h3>

    <?php if($pesan != ""){ ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php } ?>

    <?php foreach($data as $d){ ?>
    <form method="post" class="form-inline mb-2">
        <input type="hidden" name="id" value="<?= $d['id'] ?>">
        <input type="text" name="nama" class="form-control mr-2" value="<?= $d['katalog'] ?>" required>
        <input type="number" name="harga" class="form-control mr-2" value="<?= $d['harga'] ?>" required>
        <button name="cupdate" class="btn btn-primary mr-2">Simpan</button>
        <button name="chapus" class="btn btn-danger" onclick="return confirm('Hapus layanan ini?')">Hapus</button>
    </form>
    <?php } ?>

    <h5 class="mt-4">Tambah Layanan</h5>
    <form method="post" class="form-inline">
        <input type="text" name="nama" class="form-control mr-2" placeholder="Nama produk" required>
        <input type="number" name="harga" class="form-control mr-2" placeholder="Harga" required>
        <button name="ctambah" class="btn btn-success">Tambah</button>
    </form>
</div>
</body>
</html>