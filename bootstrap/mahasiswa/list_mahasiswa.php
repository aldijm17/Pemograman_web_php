<?php
include("koneksi.php");
$tampil = mysqli_query($db, "SELECT mahasiswa.*, prodi.prodi_nama
    FROM mahasiswa
    LEFT JOIN prodi ON mahasiswa.prodi_id = prodi.prodi_id");

if (!$tampil) {
    die("Gagal mengambil data mahasiswa: " . mysqli_error($db));
}

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Data Mahasiswa</title>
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
        </div>
    </nav>

    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Daftar Mahasiswa</h1>
                <p class="text-body-secondary mb-0">Data mahasiswa yang tersimpan.</p>
            </div>
            <a href="form_mahasiswa.php" class="btn btn-primary">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">NIM</th>
                                <th scope="col">Nama Mahasiswa</th>
                                <th scope="col">Program Studi</th>
                                <th scope="col">Tanggal Lahir</th>
                                <th scope="col">Alamat</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($tampil) > 0) {
                                 $no = 1;
                                 while ($data = mysqli_fetch_assoc($tampil)) { ?>
                                    <tr>
                                        <td><?=$no++?></td>
                                        <td><?=$data["NIM"]?></td>
                                        <td><?=$data["nama_mhs"]?></td>
                                        <td><?=$data["prodi_nama"]?></td>
                                        <td><?=$data["tgl_lahir"]?></td>
                                        <td><?=$data["alamat"]?></td>
                                        <td class="text-center text-nowrap">
                                            <a href="edit.php?nim=<?=$data["NIM"]?>" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit data mahasiswa">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="delete_proses.php?nim=<?=$data["NIM"]?>" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus data mahasiswa" onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center text-body-secondary py-4">Belum ada data mahasiswa.</td>
                                </tr>
                          <?php  } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
