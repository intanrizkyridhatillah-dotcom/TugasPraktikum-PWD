<?php
require_once __DIR__ . "/../model/database.php";
require_once __DIR__ . "/../controller/buku.php";

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $id = (int) $_GET["id"];
    $buku = getBukuById($conn, $id);

    if ($buku) {
        if (!empty($buku["gambar"])) {
            $pathGambar = __DIR__ . "/../images/" . $buku["gambar"];
            if (file_exists($pathGambar)) {
                @unlink($pathGambar);
            }
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM buku WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header("Location: ../index.php?status=deleted");
exit;