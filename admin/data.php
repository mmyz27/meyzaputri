<?php
include '../koneksi.php';
include 'layout.php';

// proses hapus (tetap sama)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id='$id'");
    $d = mysqli_fetch_array($data);
    if ($d['gambar'] != "" && file_exists("../assets/img/" . $d['gambar'])) {
        unlink("../assets/img/" . $d['gambar']);
    }
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='data.php';</script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Daftar Kegiatan</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Admin</a></li>
            <li class="breadcrumb-item active">Data Kegiatan</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">Tabel Kegiatan</h5>
        <a href="form.php" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Gambar</th>
                        <th width="20%">Judul</th>
                        <th width="35%">Deskripsi</th>
                        <th width="10%">Tanggal</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
                    while ($d = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><span class="text-muted"><?= $no++; ?></span></td>
                        <td>
                            <?php if($d['gambar']): ?>
                                <img src="../assets/img/<?= $d['gambar']; ?>" class="rounded shadow-sm" style="width: 80px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light text-center rounded p-2 text-muted" style="font-size: 10px;">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= $d['judul']; ?></strong></td>
                        <td>
                            <small class="text-muted">
                                <?= (strlen($d['deskripsi']) > 80) ? substr($d['deskripsi'], 0, 80) . '...' : $d['deskripsi']; ?>
                            </small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= date('d M Y', strtotime($d['tanggal'])); ?></span></td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm">
                                <a href="form-edit.php?id=<?= $d['id']; ?>" class="btn btn-outline-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="data.php?hapus=<?= $d['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div> </body>
</html>