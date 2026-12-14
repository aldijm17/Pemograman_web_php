<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana</title>
    <style>
        .kalkulator h2 {
            margin-top: 5px;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .btn-group {
            margin-bottom: 20px;
        }
        .kalkulator h3 {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>
    <div class="input-group">
        <input type="number" id="angka1">
        <input type="number" id="angka2">
    </div>

    <div class="btn-group">
        <button id="btnTambah" onclick="hitung('+')">Penjumlahan (+)</button>
        <button id="btnKurang" onclick="hitung('-')">Pengurangan (-)</button>
        <button id="btnKali" onclick="hitung('*')">Perkalian (&times;)</button>
        <button id="btnBagi" onclick="hitung('/')">Pembagian (&divide;)</button>
     </div>
    <h3 id="hasil">Hasil: </h3>
    <script>
        function hitung(operasi) {
            const val1 = document.getElementById("angka1").value;
            const val2 = document.getElementById("angka2").value;
            if (val1 === "" || val2 === "") {
                document.getElementById("hasil").innerHTML = "Hasil: Masukkan kedua angka!";
                return;
            }
            const angka1 = Number(val1);
            const angka2 = Number(val2);
            let hasil = 0;
            if (operasi === '+') {
                hasil = angka1 + angka2;
            } else if (operasi === '-') {
                hasil = angka1 - angka2;
            } else if (operasi === '*') {
                hasil = angka1 * angka2;
            } else if (operasi === '/') {
                if (angka2 === 0) {
                    hasil = "Tidak dapat dibagi 0";
                } else {
                    hasil = angka1 / angka2;
                }
            }

            document.getElementById("hasil").innerHTML = "Hasil: " + hasil;
        }
    </script>
</body>
</html>
