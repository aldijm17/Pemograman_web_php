<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tugas Perulangan</h1>
    <p>1. Anak Ayam</p>
    <h3>While</h3>
    <?php
    for($anakAyam = 10; $anakAyam >= 1; $anakAyam--){
        echo "Anak ayam turun ".$anakAyam;
        if($anakAyam > 1){
            echo ", mati satu tinggal ".$anakAyam - 1 .". <br>";
        } else {
            echo ", mati satu tinggal induknya";
        }
    }

    ?>
    <hr>
    <h3>Do While</h3>
    <?php
    $anakAyam = 10;
    do{
        echo "Anak ayam turun ".$anakAyam;
        if($anakAyam > 1){
            echo ", mati satu tinggal ".$anakAyam - 1 .". <br>";
        } else {
            echo ", mati satu tinggal induknya";
        }
        $anakAyam--;
    } while($anakAyam >= 1);
    ?>
</body>
</html>