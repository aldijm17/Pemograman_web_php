<?php
include("koneksi.php");

if (isset($_POST["Submit"]) || isset($_POST["submit"])) {
    $nim_lama = isset($_POST['nim_lama']) ? $_POST['nim_lama'] : $_POST['nim'];
    $nim = $_POST['nim'];
    $nama_mhs = $_POST['nama_mhs'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];

    $sql = mysqli_query($db, "UPDATE mahasiswa SET nim = '$nim', nama_mhs = '$nama_mhs', tgl_lahir = '$tgl_lahir', alamat = '$alamat' WHERE nim = '$nim_lama'");
    if ($sql) {
        header("Location: list_mahasiswa.php");
        exit();
    } else {
        echo "Proses edit data mahasiswa, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: list_mahasiswa.php");
    exit();
}
