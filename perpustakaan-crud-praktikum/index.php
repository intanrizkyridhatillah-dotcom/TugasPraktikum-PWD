<?php
require_once __DIR__ . "/controller/buku.php";

$keyword = $_GET["q"] ?? "";
$daftarBuku = getSemuaBuku($conn, $keyword);

$status = $_GET["status"] ?? "";
$pesanStatus = "";
if ($status === "created") {
    $pesanStatus = "Buku baru berhasil ditambahkan ke perpustakaan.";
} elseif ($status === "updated") {
    $pesanStatus = "Data buku (stok / edisi) berhasil diperbarui.";
} elseif ($status === "deleted") {
    $pesanStatus = "Buku berhasil dihapus dari daftar.";
}

include __DIR__ . "/template/halaman_utama.html";