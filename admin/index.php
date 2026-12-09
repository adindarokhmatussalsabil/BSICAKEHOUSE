
<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['admin'])){
  header("Location: ../login.php");
  exit;
}

$menunggu = $db->countWhere("pesanan", ['status' => 'Menunggu']);
$diproses = $db->countWhere("pesanan", ['status' => 'Diproses']);
$selesai  = $db->countWhere("pesanan", ['status' => 'Selesai']);

$periode = $_GET['periode'] ?? 'semua';
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

$where = "WHERE status='Selesai'";

if($periode == 'hari'){
    $where .= " AND DATE(tanggal) = CURDATE()";
}
elseif($periode == 'minggu'){
    $where .= " AND YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)";
}
elseif($periode == 'bulan'){
    $where .= " AND MONTH(tanggal) = MONTH(CURDATE())
                AND YEAR(tanggal) = YEAR(CURDATE())";
}
elseif($periode == 'tahun'){
    $where .= " AND YEAR(tanggal) = YEAR(CURDATE())";
}
elseif($periode == 'rentang' && $tanggal_awal != '' && $tanggal_akhir != ''){
    $where .= " AND DATE(tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}

$q = $db->sql("SELECT SUM(total_harga) AS jml FROM pesanan $where");
$pendapatan = $q[0]['jml'] ?? 0;

$terbaru = $db->sql("SELECT * FROM pesanan ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | BSI CAKEHOUSE</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../css/admin.css">
</head>

<body class="admin-page">

<div class="admin-sidebar">
    <div class="admin-brand">
        BSI CAKEHOUSE
    </div>

    <small class="text-white-50 ml-3">MENU ADMIN</small>

    <a href="index.php" class="active">
        <i class="bi bi-grid-fill"></i> Dashboard
    </a>

    <a href="pesanan.php">
        <i class="bi bi-bag-fill"></i> Data Pesanan
    </a>

    <a href="../logout.php">
        <i class="bi bi-box-arrow-left"></i> Logout
    </a>
</div>

<div class="admin-main">

    <div class="admin-header">
        <h3>Dashboard Admin</h3>
        <p>Selamat datang di halaman pengelolaan BSI CAKEHOUSE!</p>
    </div>

    <form method="GET" class="mb-4">
    <div class="card p-3">
        <div class="row align-items-end">

            <div class="col-md-3 mb-2">
                <label>Periode Pendapatan</label>
                <select name="periode" class="form-control" onchange="this.form.submit()">
                    <option value="semua" <?= $periode == 'semua' ? 'selected' : '' ?>>Semua Waktu</option>
                    <option value="hari" <?= $periode == 'hari' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="minggu" <?= $periode == 'minggu' ? 'selected' : '' ?>>Minggu Ini</option>
                    <option value="bulan" <?= $periode == 'bulan' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="tahun" <?= $periode == 'tahun' ? 'selected' : '' ?>>Tahun Ini</option>
                    <option value="rentang" <?= $periode == 'rentang' ? 'selected' : '' ?>>Rentang Tanggal</option>
                </select>
            </div>

            <?php if($periode == 'rentang'){ ?>
            <div class="col-md-3 mb-2">
                <label>Dari Tanggal</label>
                <input type="date" name="tanggal_awal" class="form-control"
                       value="<?= htmlspecialchars($tanggal_awal) ?>" required>
            </div>

            <div class="col-md-3 mb-2">
                <label>Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" class="form-control"
                       value="<?= htmlspecialchars($tanggal_akhir) ?>" required>
            </div>

            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-purple btn-block">Tampilkan</button>
            </div>
            <?php } ?>

        </div>
    </div>
</form>
    <div class="row">

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="admin-card">
                <div class="card-body">
                    <div class="admin-icon icon-orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <small>Pesanan Menunggu</small>
                    <h2><?= $menunggu ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="admin-icon icon-blue">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <small>Pesanan Diproses</small>
                    <h2><?= $diproses ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="admin-icon icon-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <small>Pesanan Selesai</small>
                    <h2><?= $selesai ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="admin-icon icon-purple">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <small>Total Pendapatan</small>
                    <h4 class="font-weight-bold">
                        Rp <?= number_format($pendapatan,0,',','.') ?>
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <div class="admin-table-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="font-weight-bold mb-1">Pesanan Terbaru</h5>
                <small class="text-muted">Daftar lima pesanan terakhir pelanggan</small>
            </div>
            <a href="pesanan.php" class="btn-admin">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach($terbaru as $d){ ?>
                    <tr>
                        <td>#<?= $d['id'] ?></td>
                        <td><?= $d['nama'] ?></td>
                        <td>Rp <?= number_format($d['total_harga'],0,',','.') ?></td>
                        <td>
                            <?php
                            $status = $d['status'];
                            $class = 'status-menunggu';

                            if($status == 'Diproses'){
                                $class = 'status-diproses';
                            } elseif($status == 'Selesai'){
                                $class = 'status-selesai';
                            }
                            ?>
                            <span class="admin-status <?= $class ?>">
                                <?= $status ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>

                <?php if(empty($terbaru)){ ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Belum ada pesanan.
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-center text-muted mt-4 small">
        © 2026 BSI CAKEHOUSE. All Rights Reserved.
    </p>

</div>

</body>
</html>
