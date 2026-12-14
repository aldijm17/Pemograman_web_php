<?php
include("koneksi.php");

if (isset($_POST["Submit"]) || isset($_POST["submit"])) {
    $prodi_kode_lama = isset($_POST['prodi_kode_lama']) ? $_POST['prodi_kode_lama'] : $_POST['prodi_kode'];
    $prodi_kode = $_POST['prodi_kode'];
    $prodi_nama = $_POST['prodi_nama'];

    $sql = mysqli_query($db, "UPDATE prodi SET prodi_kode = '$prodi_kode', prodi_nama = '$prodi_nama' WHERE prodi_kode = '$prodi_kode_lama'");
    if ($sql) {
        header("Location: prodi.php");
        exit();
    } else {
        echo "Proses edit data program studi, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: prodi.php");
    exit();
}
