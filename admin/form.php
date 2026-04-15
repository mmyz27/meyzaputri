<?php
include '../koneksi.php';
include "layout.php";

if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // upload gambar
    move_uploaded_file($tmp, "../assets/img/" . $gambar);

    // simpan ke database
    mysqli_query($conn, "INSERT INTO kegiatan VALUES(NULL,'$judul','$deskripsi','$gambar','$tanggal')");

    echo "<script>
        alert('Data berhasil ditambahkan!');
        window.location='data.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kegiatan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>Tambah Kegiatan</h4>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <!-- Judul -->
                <div class="mb-3">
                    <label class="form-label">Judul Kegiatan</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"></textarea>
                </div>

                <!-- Tanggal -->
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>

                <!-- Gambar -->
                <div class="mb-3">
                    <label class="form-label">Upload Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <!-- Tombol -->
                <button type="submit" name="simpan" class="btn btn-success">
                    Simpan
                </button>

                <a href="data.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>