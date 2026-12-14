<?php
include("koneksi.php");

if (!isset($_GET['nim'])) {
    header("Location: list_mahasiswa.php");
    exit();
}

$nim = $_GET['nim'];
$query = mysqli_query($db, "SELECT * FROM mahasiswa WHERE nim = '$nim'");
$data = mysqli_fetch_array($query);

if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
</head>
<body>
    <h2>Form Edit Data Mahasiswa</h2>
    <form action="edit_proses.php" method="POST">
        <input type="hidden" name="nim_lama" value="<?php echo $data['NIM']; ?>">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo $data['NIM']; ?>" size="20" required></td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td><input type="text" name="nama_mhs" value="<?php echo $data['nama_mhs']; ?>" size="30" required></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td><input type="date" name="tgl_lahir" value="<?php echo $data['tgl_lahir']; ?>" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat" rows="5" cols="40" required><?php echo $data['alamat']; ?></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" name="Submit" value="Update">
                    <input type="reset" name="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
    <p>
        <a href="list_mahasiswa.php">Lihat Daftar Mahasiswa</a>
    </p>
</body>
</html>
