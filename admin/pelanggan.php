<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['admin'])){
  header("Location: ../login.php");
  exit;
}

$data = $db->getWhere("users", ['role' => 'pelanggan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan | BSI CAKEHOUSE</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-4">
    <h3>Data Pelanggan</h3>
    <table class="table table-striped">
        <tr><th>No</th><th>Username</th><th>Jumlah Pesanan</th></tr>
        <?php $no = 1; foreach($data as $d){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['username'] ?></td>
            <td><?= $db->countWhere("pesanan", ['id_user' => $d['id']]) ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>