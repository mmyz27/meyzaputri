<?php
include '../koneksi.php';
include "layout.php";

$id = $_GET['id'];

// ambil data lama
$data = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id='$id'");
$d = mysqli_fetch_array($data);

// proses update
if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    
    // cek apakah upload gambar baru
    if($_FILES['gambar']['name'] != ""){
        $gambar = time() . '_' . $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../assets/img/" . $gambar);

        mysqli_query($conn, "UPDATE kegiatan SET
            judul='$judul',
            deskripsi='$deskripsi',
            tanggal='$tanggal',
            gambar='$gambar'
            WHERE id='$id'
        ");
    } else {
        // kalau tidak upload gambar baru
        mysqli_query($conn, "UPDATE kegiatan SET
            judul='$judul',
            deskripsi='$deskripsi',
            tanggal='$tanggal'
            WHERE id='$id'
        ");
    }
    echo "<script>
            alert('Data berhasil diupdate!');
            window.location='data.php';
        </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus+Jakarta+Sans', sans-serif;
            background-color: #f8fafc;
        }
        .main-content {
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .card-header {
            background-color: #1e293b !important; /* Biru Gelap sesuai Sidebar */
            color: white !important;
            padding: 15px 20px;
            border: none;
        }
        .form-label {
            font-weight: 600;
            color: #475569;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            border-color: #3b82f6;
        }
        .btn-update {
            background-color: #2563eb;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-update:hover {
            background-color: #1d4ed8;
            color: white;
        }
        .btn-back {
            background-color: #64748b;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            transition: 0.3s;
        }
        .btn-back:hover {
            background-color: #475569;
            color: white;
        }
        .img-preview {
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Edit Data Kegiatan</h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" name="judul" class="form-control" value="<?= $d['judul']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5"><?= $d['deskripsi']; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Pelaksanaan</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $d['tanggal']; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gambar Saat Ini</label><br>
                            <?php if($d['gambar']): ?>
                                <img src="../assets/img/<?= $d['gambar']; ?>" width="150" class="img-preview">
                            <?php else: ?>
                                <p class="text-muted small">Tidak ada gambar.</p>
                            <?php endif; ?>
                            
                            <label class="form-label d-block mt-2">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                    </div>

                    <hr class="my-4 opacity-50">

                    <div class="d-flex gap-2">
                        <button type="submit" name="update" class="btn btn-update">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="data.php" class="btn btn-back text-decoration-none text-center">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>