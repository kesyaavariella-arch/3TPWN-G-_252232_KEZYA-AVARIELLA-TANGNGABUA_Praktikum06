<?php
// =====================================================
// fungsi.php — konstanta dan function bersama
// Data masuk lewat PARAMETER, bukan variabel global (scope)
// =====================================================

const NAMA_APLIKASI = "Perpus Mini";

// Mengubah angka stok menjadi status teks
function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

// TUGAS MODIFIKASI 1: tahun menjadi dekade, 1980 -> "1980-an"
function labelTahun(int $tahun): string
{
    $dekade = intdiv($tahun, 10) * 10;

    return $dekade . "-an";
}

// TUGAS MODIFIKASI 2: cari berdasarkan JUDUL atau PENULIS
// array_filter mengembalikan array baru tanpa mengubah array asal
function cariBuku(array $daftar, string $kata): array
{
    $kata = trim($kata);

    // Kata kunci kosong: kembalikan semua buku
    if ($kata === "") {
        return $daftar;
    }

    // Closure menerima satu baris buku; $kata dibawa masuk lewat use
    return array_filter($daftar, function (array $b) use ($kata): bool {
        $kataKecil = strtolower($kata);          // samakan huruf besar-kecil
        $judul     = strtolower($b["judul"]);
        $penulis   = strtolower($b["penulis"]);

        return str_contains($judul, $kataKecil)
            || str_contains($penulis, $kataKecil);
    });
}

// Tanggal dari server, zona waktu Makassar
function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");

    return date("d-m-Y");
}