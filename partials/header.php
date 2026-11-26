<?php
// $judulHalaman, $hasil, dan $buku diisi index.php sebelum berkas ini dimuat.
$jumlahTampil = count($hasil ?? []);
$jumlahTotal  = count($buku ?? []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judulHalaman ?> &middot; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="index.php"><?= NAMA_APLIKASI ?></a>
        <nav class="menu">
            <a href="index.php">Katalog</a>
            <a href="index.php#tambah">Tambah Buku</a>
        </nav>
    </header>

    <!-- TUGAS MODIFIKASI 3: jumlah hasil di header partials -->
    <div class="info-hasil">
        <p class="ringkas">
            Menampilkan <strong><?= $jumlahTampil ?></strong> dari
            <strong><?= $jumlahTotal ?></strong> judul.
        </p>
    </div>

    <div class="halaman"></div>