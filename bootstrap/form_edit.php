<?php
include("koneksi.php");

if (!isset($_GET['prodi_id'])) {
    header("Location: prodi.php");
    exit();
}

$prodi_id = $_GET['prodi_id'];
$query = mysqli_query($db, "SELECT * FROM prodi WHERE prodi_id = '$prodi_id'");
$data = mysqli_fetch_array($query);

if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Edit Program Studi</title>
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
                </ul>
            </div>
        </div>
    </nav>
    <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 card-title mb-4">Form Edit Data Program Studi</h1>
                        <form action="proses_edit.php" method="POST">
                            <input type="hidden" name="prodi_kode_lama" value="<?php echo $data['prodi_kode']; ?>">
                            <div class="mb-3">
                                <label for="prodi_kode" class="form-label">Kode Program Studi</label>
                                <input type="text" class="form-control" id="prodi_kode" name="prodi_kode" value="<?php echo $data['prodi_kode']; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label for="prodi_nama" class="form-label">Nama Program Studi</label>
                                <input type="text" class="form-control" id="prodi_nama" name="prodi_nama" value="<?php echo $data['prodi_nama']; ?>" required>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="Submit" class="btn btn-primary">Update</button>
                                <button type="reset" name="reset" class="btn btn-outline-secondary">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
                <a href="prodi.php" class="btn btn-link mt-3 px-0">Lihat Daftar Program Studi</a>
            </div>
        </div>