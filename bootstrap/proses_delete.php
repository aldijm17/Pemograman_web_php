<?php
include("koneksi.php");

if (isset($_GET['prodi_id'])) {
    $prodi_id = $_GET['prodi_id'];

    $sql = mysqli_query($db, "DELETE FROM prodi WHERE prodi_id = '$prodi_id'");
    if ($sql) {
        header("Location: index.php?page=prodi");
        exit();
    } else {
        echo "Proses hapus data program studi, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: index.php?page=prodi");
    exit();
}
