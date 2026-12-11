<?php
session_start();
require_once '../config.php';
$db = new Database();

if (!isset($_SESSION['pelanggan'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? '';

$katalog = $db->get("katalog", ['id' => $id]);

if (!$katalog) {
    header("Location: katalog.html");
    exit;
}
?>

<!doctype html>
<html>
  <head>
    <title>Pesanan</title>

     <!-- Father Icons  -->
    <script src="https://unpkg.com/feather-icons"></script>
    
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    />
    <link rel="stylesheet" href="../css/style.css" />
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
    <div class="card">
      <div class="card-body">
        <h1>Pesanan</h1>
        <form method="post" action="/CAKE/pelanggan/pesanan.php">
          <table class="table table-striped table-hover">
            <tr>
              <td>Nama</td>
              <td>
                <input type="text" name="tnama" class="form-control" required />
              </td>
            </tr>
            <tr>
              <td>Katalog</td>
              <td>
               <input type="text"
                               class="form-control"
                               value="<?= htmlspecialchars($katalog['katalog']) ?>"
                               readonly>

                        <input type="hidden" name="tkatalog"
                               value="<?= $katalog['id'] ?>">
              </td>
            </tr>
            <tr>
                    <td>Harga</td>
                    <td>
                        <input type="text" class="form-control"
                               value="Rp <?= number_format($katalog['harga'], 0, ',', '.') ?>"
                               readonly>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>
                        <input type="number" name="tjumlah"
                               class="form-control"
                               min="1" value="1" required>
                    </td>
                </tr>
            <tr>
              <td>Alamat</td>
              <td><textarea name="talamat" class="form-control"></textarea></td>
            </tr>
            <tr>
              <td></td>
              <td>
                <input
                  type="submit"
                  name="csimpan"
                  value="Simpan"
                  class="btn btn-simpan"
                />
              </td>
            </tr>
          </table>
        </form>
      </div>
    </div>

    <!-- Father Icons -->
     <script>
      feather.replace();
    </script>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>


