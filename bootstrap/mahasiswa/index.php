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
    <title>Beranda Mahasiswa</title>
</head>
<body class="bg-light">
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
        </div>
    </nav>

    <main class="container py-5">
        <section class="mb-5">
            <p class="text-primary fw-semibold mb-2">PENGELOLAAN DATA</p>
            <h1 class="display-6 fw-bold">Halaman Mahasiswa</h1>
            <h2>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?> !</h2>
            <p class="lead text-secondary mb-0">Kelola data mahasiswa melalui menu berikut.</p>
        </section>

        <div class="row g-4">
            <div class="col-md-6">
                <section class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-list-ul fs-2 text-primary"></i>
                        <h2 class="h4 mt-3">Daftar Mahasiswa</h2>
                        <p class="text-secondary">Lihat data mahasiswa dan lakukan tindakan pada data yang tersedia.</p>
                        <a href="list_mahasiswa.php" class="btn btn-primary">Buka Daftar</a>
                    </div>
                </section>
            </div>
            <div class="col-md-6">
                <section class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <i class="bi bi-person-plus fs-2 text-success"></i>
                        <h2 class="h4 mt-3">Tambah Mahasiswa</h2>
                        <p class="text-secondary">Masukkan data mahasiswa baru ke dalam sistem.</p>
                        <a href="form_mahasiswa.php" class="btn btn-success">Tambah Data</a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
