<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Tambah Mahasiswa</title>
</head>
<body>
   <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Data Mahasiswa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMahasiswa" aria-controls="navbarMahasiswa" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMahasiswa">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="index.php">Beranda</a>
                    <a class="nav-link" href="list_mahasiswa.php">Daftar Mahasiswa</a>
                    <a class="nav-link" href="form_mahasiswa.php">Tambah Mahasiswa</a>
                    <a href="logout.php" class="btn btn-danger ms-2">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 card-title mb-4"><i class="bi bi-person-plus me-2"></i>Form Entri Data Mahasiswa</h1>
                        <form action="proses.php" method="POST">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
                                <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" required>
                            </div>
                            <div class="mb-3">
                                <select name="prodi_id" id="prodi_id" class="form-select" required>
                                    <option value="">Pilih Prodi</option>
                                    <?php
                                    include ("koneksi.php");
                                    $sql_prodi = mysqli_query($db, "SELECT * FROM prodi");
                                    while($prodi = mysqli_fetch_array($sql_prodi)){
                                        ?>
                                        <option value="<?=$prodi['prodi_id']?>">
                                            <?=$prodi['prodi_nama'] . "-" .$prodi['prodi_kode']?>
                                        </option>
                                    <?php
                                    }
                                    
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                            </div>
                            <div class="mb-4">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="4" required></textarea>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="Submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Simpan</button>
                                <button type="reset" name="reset" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                                <a href="list_mahasiswa.php" class="btn btn-link ms-auto"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
