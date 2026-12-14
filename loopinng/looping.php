<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perulangan</title>
</head>
<body>
    <h1>Perulangan</h1>
    <h3>Perulangan FOR</h3>
    <?php
    for($angka = 1; $angka <= 5; $angka++){
        echo "Perulangan ke-".$angka."<br>";
    }
    echo"===============================<br>";
    for($tahun = 2026; $tahun >= 2000; $tahun --){
        echo "Tahun ke-".$tahun."<br>";
    }
    ?>

    <hr>
    <h3>Perulangan WHILE</h3>
    <?php
    $angka = 1;
    while($angka <= 5){
        echo "Perulangan ke-".$angka."<br>";
        $angka++;
    }
    ?>

</body>
</html>