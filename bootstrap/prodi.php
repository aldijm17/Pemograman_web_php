<?php
include("koneksi.php");
$tampil = mysqli_query($db, "SELECT * FROM prodi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Program Studi</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Aldi Julse</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavMenu" aria-controls="navbarNavMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavMenu">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="prodi.php">Program Studi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./mahasiswa/list_mahasiswa.php">Mahasiswa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container-fluid py-4">
        <h1 class="text-center my-4">Program Studi</h1>
        <div class="card shadow-sm">
            <div class="card-body">
                <a href="tambah_prodi.php" class="btn btn-primary mb-3">Tambah Program Studi</a>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">
                        <thead class="table-primary text-center">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Kode Program Studi</th>
                                <th scope="col">Nama Program Studi</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($data = mysqli_fetch_assoc($tampil)) {
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($data['prodi_kode'], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($data['prodi_nama'], ENT_QUOTES, "UTF-8"); ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="form_edit.php?prodi_id=<?php echo (int) $data['prodi_id']; ?>" class="btn btn-sm btn-primary" aria-label="Edit"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="proses_delete.php?prodi_id=<?php echo (int) $data['prodi_id']; ?>" class="btn btn-sm btn-danger" aria-label="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="bi bi-trash3-fill"></i></a>
                                </td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>