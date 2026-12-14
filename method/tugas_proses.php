<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h1>Data Pribadi</h1>
    <table border=1 >
        <tr>
            <td>Nama</td>
            <td><?php echo $_POST['nama']; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $_POST['email']; ?></td>
        </tr>
        <tr>
            <td>Telepon</td>
            <td><?php echo $_POST['telepon']; ?></td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td><?php echo $_POST['tanggal_lahir']; ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?php echo $_POST['jenis_kelamin']; ?></td>
        </tr>
        <tr>
            <td>Pendidikan</td>
            <td><?php echo $_POST['pendidikan']; ?></td>
        </tr>
        <tr>
            <td>Gambar</td>
            <td><img src="image/<?php echo $_POST['gambar']; ?>" alt="" width="200"></td>
        </tr>
    </table>

    <h1>Data Orang Tua</h1>
    <table border=1 >
        <tr>
            <td>Nama Ayah</td>
            <td><?php echo $_POST['nama_ayah']; ?></td>
        </tr>
        <tr>
            <td>Pekerjaan Ayah</td>
            <td><?php echo $_POST['pekerjaan_ayah']; ?></td>
        </tr>
        <tr>
            <td>Alamat Ayah</td>
            <td><?php echo $_POST['alamat_ayah']; ?></td>
        </tr>
        <tr>
            <td>Telepon Ayah</td>
            <td><?php echo $_POST['telepon_ayah']; ?></td>
        </tr>
        <tr>
            <td>Nama Ibu</td>
            <td><?php echo $_POST['nama_ibu']; ?></td>
        </tr>
        <tr>
            <td>Pekerjaan Ibu</td>
            <td><?php echo $_POST['pekerjaan_ibu']; ?></td>
        </tr>
        <tr>
            <td>Alamat Ibu</td>
            <td><?php echo $_POST['alamat_ibu']; ?></td>
        </tr>
        <tr>
            <td>Telepon Ibu</td>
            <td><?php echo $_POST['telepon_ibu']; ?></td>
        </tr>
    </table>


</body>
</html>
