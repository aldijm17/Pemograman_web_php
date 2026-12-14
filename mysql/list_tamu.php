<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Tamu</title>
</head>
<body>
    <h2>List data buku tamu</h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="0">
        <tr bgcolor="#99CCFF">
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Komentar</th>
        </tr>
        <?php
        include("koneksi.php");
        $tampil = mysqli_query($db,"SELECT * FROM tamu");
        while ($data=mysqli_fetch_array($tampil)){
            ?>
            <tr>
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td><?php echo $data['komentar']; ?></td>
            </tr>
            <?php
        }
        ?>  
        </table>
        <p>
            Klik<a href="gbook.php">di sini</a>untuk mengisi buku
        </p>
</body>
</html>