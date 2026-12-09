<?php
ini_set('display_errors', 1);
session_start();
require_once ('config.php');
$db = new Database();

if(isset($_POST['clogin'])){
  $tuser = $_POST['tuser'];
  $tpass = $_POST['tpass'];

  $ada = $db->countWhere("users",['username'=>$tuser, 'password'=>$tpass]);

  if ($ada>0){
    $d=$db->get("users",['username'=>$tuser, 'password'=>$tpass]);
    if($d['role']=="admin"){
      $_SESSION['admin']=true;
      header("Location: admin/index.php");
      exit;
    } elseif ($d['role']=="pelanggan"){
      $_SESSION['pelanggan']=true;
      $_SESSION['id_user']=$d['id'];
      header("Location: pelanggan/index.php");
      exit;
    }
  } else {
    echo "<script>alert('Username atau password salah');</script>";
  }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BSI CakeHouse</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>

<body class="login-page bg-body-secondary">
<main class="login-box">
    <div class="card card-outline card-primary shadow">

        <div class="card-header text-center">
            <h1 class="mb-0"><b>BSI</b>CakeHouse</h1>
            <p class="text-secondary mb-0 mt-2">Setiap gigitan, bikin senyum</p>
        </div>

        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan masuk ke akun Anda</p>

            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">Login Sebagai</label>
                <select name="role" class="form-select" required>
                    <option value="pelanggan">Pelanggan</option>
                    <option value="admin">Admin</option>
                </select>
              </div>

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="text" name="tuser" id="tuser" class="form-control" placeholder="Username" required>
                        <label for="tuser">Username</label>
                    </div>
                    <div class="input-group-text"><i class="bi bi-person"></i></div>
                </div>

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password" name="tpass" id="tpass" class="form-control" placeholder="Password" required>
                        <label for="tpass">Password</label>
                    </div>
                    <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
                </div>

                <div class="d-grid">
                    <button type="submit" name="clogin" class="btn btn-primary">Login</button>
                </div>
            </form>

            <hr>
            <p class="text-center mb-0">
                Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
            </p>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/js/adminlte.min.js"></script>
</body>
</html>