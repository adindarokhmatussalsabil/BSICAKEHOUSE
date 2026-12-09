<?php
session_start();
require_once '../config.php';
$db = new Database();

if(!isset($_SESSION['pelanggan'])){
  header("Location: ../login.php");
  exit;
}

if(isset($_POST['csimpan'])){
  // ambil harga dari tabel layanan
  $katalog = $db->get("katalog", ['id' => $_POST['tkatalog']]);
 
  if(!$katalog){
    header("Location: form.html");
    exit;
  }

  $jumlah = (int) $_POST['tjumlah'];

    if ($jumlah < 1) {
        header("Location: katalog.html");
        exit;
    }

    // Menghitung total harga
    $total = $katalog['harga'] * $jumlah;
  
  $db->insert("pesanan", [
    'id_user' => $_SESSION['id_user'],
    'nama' => $_POST['tnama'],
    'id_katalog' => $_POST['tkatalog'],
    'total_harga' => $total,
    'jumlah' => $jumlah,
    'alamat' => $_POST['talamat']
  ]);

  header("Location: keranjang.php?baru=1");
  exit;
}

header("Location: form.html");
?>