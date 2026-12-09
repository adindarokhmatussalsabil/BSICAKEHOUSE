<?php
session_start();
require_once 'config.php';
$db = new Database();

if (isset($_POST['cdaftar'])) {

    $tuser = $_POST['username'];
    $tpass = $_POST['password'];
    $tkonfirmasi = $_POST['konfirmasi'];

    // Cek konfirmasi password
    if ($tpass != $tkonfirmasi) {
        header("Location: registrasi.php?error=password");
        exit;
    }

    // Cek panjang password
    if (strlen($tpass) < 8) {
        header("Location: registrasi.php?error=length");
        exit;
    }

    // Cek username
    $ada = $db->countWhere("users", ['username' => $tuser]);

    if ($ada > 0) {
        header("Location: registrasi.php?error=username");
        exit;
    }

    // Data pengguna
    $data = [
        'username' => $tuser,
        'password' => $tpass,
        'role' => 'pelanggan'
    ];

    // Simpan data
    $simpan = $db->insert("users", $data);

    if ($simpan == 1) {
        header("Location: login.php");
        exit;
    } else {
        echo "<script>alert('Pendaftaran gagal!');</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | BSI CAKEHOUSE</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>

<body class="login-page bg-body-secondary">

<main class="login-box">

    <div class="card card-outline card-primary shadow">

        <div class="card-header text-center">
            <h1 class="mb-0">
                <b>BSI</b>CAKEHOUSE
            </h1>

            <p class="text-secondary mb-0 mt-2">
              Setiap gigitan, bikin senyum
            </p>
        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Buat akun pelanggan baru
            </p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php
                    if ($_GET['error'] == 'username') {
                        echo "Username sudah digunakan!";
                    } elseif ($_GET['error'] == 'password') {
                        echo "Konfirmasi password tidak cocok!";
                    } elseif ($_GET['error'] == 'length') {
                        echo "Password minimal 8 karakter!";
                    } else {
                        echo "Pendaftaran gagal!";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">

                <!-- Username -->
                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="text"
                               name="username"
                               id="username"
                               class="form-control"
                               placeholder="Username"
                               required>
                        <label for="username">Username</label>
                    </div>

                    <div class="input-group-text">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Password"
                               required>
                        <label for="password">Password</label>
                    </div>

                    <div class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password"
                               name="konfirmasi"
                               id="konfirmasi"
                               class="form-control"
                               placeholder="Konfirmasi Password"
                               required>
                        <label for="konfirmasi">
                            Konfirmasi Password
                        </label>
                    </div>

                    <div class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <!-- Tombol Daftar -->
                <div class="d-grid">
                    <button type="submit" name="cdaftar" class="btn btn-primary">
                        Daftar Sekarang
                    </button>
                </div>

            </form>

            <hr>

            <p class="text-center mb-0">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>

</body>
</html>
