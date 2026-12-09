<?php
session_start();

if(!isset($_SESSION['pelanggan'])){
  header("location: ../");
  exit;
}

require_once '../config.php';
$db = new DataBase();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI CAKEHOUSE</title>

    <!-- Father Icons  -->
    <script src="https://unpkg.com/feather-icons"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="../css/style.css?v=2">
</head>
<body>
    <!-- Navbar Start -->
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
    <!-- Navbar End -->

    <!-- Hero section star -->
     <section class="hero" id="home">
        <main class="content">
            <h1>BSI CAKEHOUSE</h1>
            <p>Setiap gigitan, bikin senyum</p>
        </main>
     </section>
    <!-- Hero section end -->

    
    <!-- Father Icons -->
     <script>
      feather.replace();
    </script>

    <!-- Java Script -->
    <script src="../js/script.js"></script>
</body>
</html>