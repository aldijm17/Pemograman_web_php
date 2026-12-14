<?php
include("koneksi.php");

if (isset($_POST["Submit"]) || isset($_POST["submit"])) {
    $nim = $_POST['nim'];
    $prodi_id = $_POST['prodi_id'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];

    $sql = mysqli_query($db, "INSERT INTO mahasiswa (nim, prodi_id, nama_mhs, tgl_lahir, alamat) VALUES ('$nim','$prodi_id', '$nama_mhs', '$tgl_lahir', '$alamat')");
    if ($sql) {
        header("Location: list_mahasiswa.php");
        exit();
    } else {
        echo "Proses input data mahasiswa, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: list_mahasiswa.php");
    exit();
}
