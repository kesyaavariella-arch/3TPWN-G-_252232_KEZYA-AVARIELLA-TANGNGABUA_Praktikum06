<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpus Mini</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="konten">
        <h1>Katalog Buku</h1>
        <?php

// =====================================================
// index.php — halaman utama Perpus Mini (Praktikum 06)
// Urutan: kepala berkas -> data -> logika -> tampilan
// =====================================================
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$pesan        = "";
$kelasPesan   = "pesan-sukses";

// Daftar kategori (id => nama)
$kategori = [
    1 => "Pemrograman",
    2 => "Novel",
    3 => "Sejarah",
    4 => "Pengembangan Diri"
];

// Data buku: array multidimensi (data sementara, hilang saat refresh)
$buku = [
    [
        "judul"    => "Clean Code",
        "penulis"  => "Robert C. Martin",
        "kategori" => 1,
        "tahun"    => 2008,
        "stok"     => 5
    ],
    [
        "judul"    => "Laskar Pelangi",
        "penulis"  => "Andrea Hirata",
        "kategori" => 2,
        "tahun"    => 2005,
        "stok"     => 4
    ],
    [
        "judul"    => "Bumi Manusia",
        "penulis"  => "Pramoedya Ananta Toer",
        "kategori" => 2,
        "tahun"    => 1980,
        "stok"     => 2
    ],
    [
        "judul"    => "Sapiens",
        "penulis"  => "Yuval Noah Harari",
        "kategori" => 3,
        "tahun"    => 2011,
        "stok"     => 3
    ],
    [
        "judul"    => "Atomic Habits",
        "penulis"  => "James Clear",
        "kategori" => 4,
        "tahun"    => 2018,
        "stok"     => 6
    ]
];

// ---------- Menangani form Tambah Buku (method POST) ----------
if (isset($_POST["simpan"])) {
    $judulBaru    = trim($_POST["judul"] ?? "");
    $penulisBaru  = trim($_POST["penulis"] ?? "");
    $kategoriBaru = (int) ($_POST["kategori"] ?? 1);
    $tahunBaru    = (int) ($_POST["tahun"] ?? 0);
    $stokBaru     = (int) ($_POST["stok"] ?? 0);
    $tahunMaks    = (int) date("Y");

    // Validasi input satu per satu
    if ($judulBaru === "" || $penulisBaru === "") {
        $pesan      = "Judul dan penulis wajib diisi.";
        $kelasPesan = "pesan-error";
    } elseif (!array_key_exists($kategoriBaru, $kategori)) {
        $pesan      = "Kategori tidak valid.";
        $kelasPesan = "pesan-error";
    } elseif ($tahunBaru < 1900 || $tahunBaru > $tahunMaks) {
        $pesan      = "Tahun terbit harus antara 1900 dan {$tahunMaks}.";
        $kelasPesan = "pesan-error";
    } elseif ($stokBaru < 0) {
        $pesan      = "Stok tidak boleh negatif.";
        $kelasPesan = "pesan-error";
    } else {
        // Data valid: tambahkan ke array
        $buku[] = [
            "judul"    => $judulBaru,
            "penulis"  => $penulisBaru,
            "kategori" => $kategoriBaru,
            "tahun"    => $tahunBaru,
            "stok"     => $stokBaru
        ];
        // htmlspecialchars: cegah tag HTML dari input dijalankan browser
        $pesan = "Buku ditambahkan: " . htmlspecialchars($judulBaru) . ".";
    }
}

// ---------- Pencarian (method GET) ----------
$kataCari = $_GET["cari"] ?? "";
$hasil    = cariBuku($buku, $kataCari);

// Tambahan: filter kategori dari link sidebar (?kategori=ID)
$kategoriPilih = (int) ($_GET["kategori"] ?? 0);
if ($kategoriPilih !== 0) {
    $hasil = array_filter($hasil, function (array $b) use ($kategoriPilih): bool {
        return $b["kategori"] === $kategoriPilih;
    });
}

// $hasil dan $buku sudah siap, sehingga header dapat menampilkan jumlah hasil
require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>

            <?php if ($pesan !== ""): ?>
                <p class="<?= $kelasPesan ?>"><?= $pesan ?></p>
            <?php endif; ?>

            <?php if (count($hasil) === 0): ?>
                <p class="ringkas">
                    <?php if ($kataCari !== ""): ?>
                        Tidak ada buku yang cocok dengan kata kunci
                        "<?= htmlspecialchars($kataCari) ?>".
                    <?php else: ?>
                        Tidak ada buku pada kategori ini.
                    <?php endif; ?>
                </p>
            <?php else: ?>
                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
                        <thead>
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Penulis</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Tahun</th>
                                <th scope="col">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasil as $b): ?>
                                <?php $status = labelStok($b["stok"]); ?>
                                <tr>
                                    <td><?= htmlspecialchars($b["judul"]) ?></td>
                                    <td><?= htmlspecialchars($b["penulis"]) ?></td>
                                    <td><?= htmlspecialchars($kategori[$b["kategori"]]) ?></td>
                                    <td>
                                        <?= $b["tahun"] ?>
                                        <small class="dekade"><?= labelTahun($b["tahun"]) ?></small>
                                    </td>
                                    <td>
                                        <?= $b["stok"] ?> &middot;
                                        <span class="badge badge-<?= strtolower($status) ?>"><?= $status ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
    </main>
</body>
</html>