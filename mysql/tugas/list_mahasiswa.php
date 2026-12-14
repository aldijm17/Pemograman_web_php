<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Data Mahasiswa</title>
</head>
<body>
    <h2>List Data Mahasiswa</h2>
    <table width="100%" border="1" cellpadding="5" cellspacing="0">
        <tr bgcolor="#99CCFF">
            <th>No</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        include("koneksi.php");
        $no = 1;
        $tampil = mysqli_query($db, "SELECT * FROM mahasiswa");
        while ($data = mysqli_fetch_array($tampil)) {
        ?>
        <tr>
            <td align="center"><?php echo $no++; ?></td>
            <td><?php echo $data['NIM']; ?></td>
            <td><?php echo $data['nama_mhs']; ?></td>
            <td><?php echo $data['tgl_lahir']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td align="center">
                <a href="edit.php?nim=<?php echo $data['NIM']; ?>">Edit</a> | 
                <a href="delete_proses.php?nim=<?php echo $data['NIM']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
    <p>
        Klik <a href="form_mahasiswa.php">di sini</a> untuk input data mahasiswa
    </p>
</body>
</html>