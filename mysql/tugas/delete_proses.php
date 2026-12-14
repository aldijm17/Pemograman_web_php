<?php
include("koneksi.php");

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    $sql = mysqli_query($db, "DELETE FROM mahasiswa WHERE nim = '$nim'");
    if ($sql) {
        header("Location: list_mahasiswa.php");
        exit();
    } else {
        echo "Proses hapus data mahasiswa, Gagal: " . mysqli_error($db);
    }
} else {
    header("Location: list_mahasiswa.php");
    exit();
}
