<?php
include("koneksi.php");

if (isset($_POST["Submit"]) || isset($_POST["submit"])) {
    $prodi_kode = $_POST['prodi_kode'];
    $prodi_nama = $_POST['prodi_nama'];

    $sql = mysqli_query($db, "INSERT INTO prodi (prodi_kode, prodi_nama) VALUES ('$prodi_kode', '$prodi_nama')");
    if ($sql) {
        header("Location: index.php?page=prodi");
        exit();
    } else {
        echo "Proses input data program studi, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: index.php?page=prodi");
    exit();
}
