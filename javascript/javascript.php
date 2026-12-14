<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan JavaScript</title>
</head>
<body>
    <p id="pesan">Hello, World!</p>
    <p id="nama"></p>
    <h1 id="nilai"></h1>
    <h3 id="hari"></h3>
    <h3 id="perulangan"></h3>
    <button id="tombol">Klik Saya</button>
    <script>
        document.getElementById("pesan").innerHTML = "Hello, JavaScript!";

        let nama = "Aelll";
        document.getElementById("nama").textContent = "Nama: " + nama;

        let nilai = 80;
        if (nilai >= 80) {
            document.getElementById("nilai").innerHTML += " Nilai A";
        } else if (nilai >= 70) {
            document.getElementById("nilai").innerHTML += " Nilai B";
        } else if (nilai >= 60) {
            document.getElementById("nilai").innerHTML += " Nilai C ";
        } else {
            document.getElementById("nilai").innerHTML += " Nilai D";
        }

        console.log(nilai);

        let hari = 1;
        switch (hari) {
        case 1:document.getElementById("hari").innerHTML = "Senin";break;
        case 2:document.getElementById("hari").innerHTML = "Selasa";break;
        case 3:document.getElementById("hari").innerHTML = "Rabu";break;
        case 4:document.getElementById("hari").innerHTML = "Kamis";break;
        case 5:document.getElementById("hari").innerHTML = "Jumat";break;
        case 6:document.getElementById("hari").innerHTML = "Sabtu";break;
        case 7:document.getElementById("hari").innerHTML = "Minggu";break;
        default:document.getElementById("hari").innerHTML = "Hari tidak valid";break;
        }

        for(let i = 1; i <= 5; i++) {
            document.getElementById("perulangan").innerHTML += "<br>Perulangan ke-" + i;
        }

        let a = 1;
        while(a <= 5) {
            console.log(a);
            a++;
        }
        
        let b = 1;
        do {
            console.log("do-while " + b);
            b++;
        } while(b < 5);

        function LuasPersegi(sisi) {
            return sisi * sisi;
        }
        let luas = LuasPersegi(10);
        console.log("Luas Persegi: " + luas);

        const buah =["Apel", "Pisang", "Mangga"];
        buah.push("Jeruk");
        console.log(buah.length);
        console.log(buah[3]);

        const mahasiswa = {
            nama : "Aelll",
            nim : "2511082010",
            umur : 20
        };

        console.log(mahasiswa.nama);
        console.log(mahasiswa["nim"]);
        console.log(mahasiswa["umur"]);

        const tombol = document.getElementById("tombol");
        tombol.addEventListener("click", function() {
            document.getElementById("pesan").innerHTML = "Tombol berhasil diclick!";
        });
    </script>
</body>
</html>