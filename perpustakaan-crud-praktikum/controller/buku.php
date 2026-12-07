<?php
require_once __DIR__ . "/../model/database.php";

function getSemuaBuku($conn, $keyword = "")
{
    $keyword = trim($keyword);
    if ($keyword !== "") {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM buku 
             WHERE judul LIKE ? OR penulis LIKE ? OR edisi LIKE ? 
             ORDER BY id DESC"
        );
        $like = "%" . $keyword . "%";
        mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
        return $data;
    }

    $result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getBukuById($conn, $id)
{
    $id = (int) $id;
    $stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $buku = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $buku;
}