<?php
include ("koneksi.php");

if (isset($_POST["Submit"]) || isset($_POST["submit"])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = mysqli_query($db, "INSERT INTO tamu(nama, email, komentar) VALUES ('$nama', '$email', '$komentar')");
    if ($sql) {
        echo "Terimakasih telah mengisi buku tamu<br>";
        echo "<a href='list_tamu.php'>Tampilkan List tamu</a>";
    } else {
        echo "Proses input buku tamu, Gagal: " . mysqli_error($db);
    }
}
?>