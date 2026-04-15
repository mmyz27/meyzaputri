<?php
include '../koneksi.php';
include 'layout.php';

// Ambil data asli dari database
$query_kegiatan = mysqli_query($conn, "SELECT id FROM kegiatan");
$total_kegiatan = mysqli_num_rows($query_kegiatan);
?>

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-0">Dashboard Overview</h3>
        <p class="text-muted">Pantau statistik dan kelola konten Anda di sini.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                            <i class="bi bi-calendar-check text-primary fs-3"></i>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Live</span>
                    </div>
                    <h6 class="text-muted fw-semibold text-uppercase small">Total Kegiatan</h6>
                    <h2 class="fw-bold mb-3"><?= $total_kegiatan; ?> <span class="fs-6 fw-normal text-muted">Data</span></h2>
                    <a href="data.php" class="text-primary text-decoration-none fw-bold small stretched-link">
                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded-3">
                            <i class="bi bi-plus-square-fill text-success fs-3"></i>
                        </div>
                    </div>
                    <h6 class="text-muted fw-semibold text-uppercase small">Kelola Konten</h6>
                    <h2 class="fw-bold mb-3">Tambah Data</h2>
                    <a href="form.php" class="text-success text-decoration-none fw-bold small stretched-link">
                        Mulai Input <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden" style="border-radius: 16px;">
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                    <div class="mx-auto mb-3">
                        <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=random&color=fff&size=64" class="rounded-circle shadow-sm" alt="profile">
                    </div>
                    <h6 class="text-muted fw-semibold text-uppercase small">User Aktif</h6>
                    <h4 class="fw-bold text-dark mb-1"><?= ucfirst($_SESSION['username']); ?></h4>
                    <span class="badge bg-light text-muted border mx-auto">Role: Administrator</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 16px; background: white;">
                <div class="card-body">
                    <img src="https://illustrations.popsy.co/amber/success.svg" style="width: 200px;" class="mb-4" alt="Success Illustration">
                    <h4 class="fw-bold">Siap Beraksi, <?= $_SESSION['username']; ?>?</h4>
                    <p class="text-muted mx-auto" style="max-width: 500px;">
                        Semua sistem berjalan normal. Anda dapat menambah, mengubah, atau menghapus data kegiatan dengan navigasi di sebelah kiri.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</div> </body>
</html>