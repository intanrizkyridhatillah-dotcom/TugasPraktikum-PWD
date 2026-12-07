<?php
require_once __DIR__ . "/../model/database.php";
require_once __DIR__ . "/../controller/buku.php";

$mode = "create";
$buku = [
    "id" => "",
    "judul" => "",
    "penulis" => "",
    "edisi" => "",
    "stok" => 1,
    "gambar" => ""
];
$error = "";

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $dataEdit = getBukuById($conn, $_GET["id"]);
    if ($dataEdit) {
        $mode = "edit";
        $buku = $dataEdit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $edisi = trim($_POST["edisi"] ?? "");
    $stok = isset($_POST["stok"]) ? (int) $_POST["stok"] : 0;
    $gambarLama = trim($_POST["gambar_lama"] ?? "");
    $namaGambar = $gambarLama !== "" ? $gambarLama : null;

    if ($judul === "" || $penulis === "" || $edisi === "") {
        $error = "Judul, penulis, dan edisi buku wajib diisi.";
    } elseif ($stok < 0) {
        $error = "Jumlah stok tidak boleh kurang dari 0.";
    }

    if ($error === "" && isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "webp"];
        if (!in_array($ext, $allowed, true)) {
            $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
        } else {
            $folderImages = __DIR__ . "/../images/";
            if (!is_dir($folderImages)) {
                mkdir($folderImages, 0777, true);
            }
            $namaBaru = "buku_" . time() . "_" . rand(100, 999) . "." . $ext;
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $folderImages . $namaBaru)) {
                if ($gambarLama && file_exists($folderImages . $gambarLama)) {
                    @unlink($folderImages . $gambarLama);
                }
                $namaGambar = $namaBaru;
            } else {
                $error = "Gagal mengunggah gambar sampul.";
            }
        }
    }

    if ($error === "") {
        if ($id > 0) {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE buku SET judul = ?, penulis = ?, edisi = ?, stok = ?, gambar = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($stmt, "sssisi", $judul, $penulis, $edisi, $stok, $namaGambar, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: ../index.php?status=updated");
            exit;
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO buku (judul, penulis, edisi, stok, gambar) VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sssis", $judul, $penulis, $edisi, $stok, $namaGambar);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: ../index.php?status=created");
            exit;
        }
    } else {
        $buku["id"] = $id;
        $buku["judul"] = $judul;
        $buku["penulis"] = $penulis;
        $buku["edisi"] = $edisi;
        $buku["stok"] = $stok;
    }
}

include __DIR__ . "/../template/form.html";