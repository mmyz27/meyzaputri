<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 1 Dlanggu - Portal Informasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-purple: #6366f1;
            --dark-purple: #4338ca;
            --light-purple: #eef2ff;
        }

        body {
            font-family: 'Plus+Jakarta+Sans', sans-serif;
            background-color: #fbfbfe;
            color: #1e293b;
        }
        /* --- NAVBAR --- */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-purple) !important;
        }

        .nav-link {
            font-weight: 600;
            color: #64748b !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--primary-purple) !important;
        }

        .navbar-brand img {
            max-height: 50px;
            /* Sesuaikan jika ingin logo sedikit lebih besar */
            width: auto;
        }
        /* --- HERO SECTION --- */
        .hero-section {
            padding: 100px 0 60px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: white;
            border-radius: 0 0 50px 50px;
            margin-bottom: 50px;
        }

        /* --- CARD KEGIATAN --- */
        .card-kegiatan {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .card-kegiatan:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15);
        }

        .img-container {
            height: 200px;
            overflow: hidden;
        }
        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-date {
            background: var(--light-purple);
            color: var(--primary-purple);
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* --- FOOTER --- */
        footer {
            background: #1e1b4b;
            color: #e2e8f0;
            padding: 60px 0 30px;
            margin-top: 80px;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-link:hover {
            color: white;
        }
        .btn-purple {
            background: var(--primary-purple);
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            border: none;
        }

        .btn-purple:hover {
            background: var(--dark-purple);
            color: white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/logo/logo-smk.png" alt="Logo SMKN 1 Dlanggu" width="40" height="40" class="me-2">
                SMKN 1 DLANGGU
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Hubungi Kami</a></li>
                    <li class="nav-item">
                        <a class="btn btn-purple shadow-sm ms-lg-3" href="admin/login.php">
                            <i class="bi bi-person-lock me-2"></i>Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero-section text-center" id="home">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Selamat Datang di Portal Informasi SMKN 1 Dlanggu</h1>
                    <p class="lead opacity-75 mb-4">Temukan update terbaru mengenai kegiatan sekolah, prestasi, dan pengumuman penting lainnya di sini.</p>
                    <a href="#kegiatan" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow">
                        Lihat Kegiatan <i class="bi bi-arrow-down ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5" id="kegiatan">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kegiatan Sekolah Terbaru</h2>
            <div class="bg-primary mx-auto rounded" style="width: 60px; height: 5px;"></div>
        </div>
        <div class="row g-4">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
            if (mysqli_num_rows($query) > 0) {
                while ($d = mysqli_fetch_array($query)) {
                    // Membuat ID unik untuk setiap modal
                    $modalID = "modalKegiatan" . $d['id'];
            ?>
                    <div class="col-md-4">
                        <div class="card card-kegiatan h-100">
                            <div class="img-container">
                                <?php if ($d['gambar']): ?>
                                    <img src="assets/img/<?= $d['gambar']; ?>" alt="<?= $d['judul']; ?>">
                                <?php else: ?>
                                    <div class="bg-light h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-muted fs-1"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-4">
                                <span class="badge badge-date mb-2">
                                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($d['tanggal'])); ?>
                                </span>
                                <h5 class="fw-bold mb-3"><?= $d['judul']; ?></h5>
                                <p class="text-muted small">
                                    <?= (strlen($d['deskripsi']) > 100) ? substr($d['deskripsi'], 0, 100) . '...' : $d['deskripsi']; ?>
                                </p>
                                <hr class="opacity-10">
                                <button type="button" class="btn p-0 text-primary fw-bold small" data-bs-toggle="modal" data-bs-target="#<?= $modalID; ?>">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="<?= $modalID; ?>" tabindex="-1" aria-labelledby="label<?= $modalID; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold text-dark" id="label<?= $modalID; ?>">Detail Kegiatan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <?php if ($d['gambar']): ?>
                                        <img src="assets/img/<?= $d['gambar']; ?>" class="img-fluid rounded-4 mb-4 w-100" style="max-height: 400px; object-fit: cover;">
                                    <?php endif; ?>
                                    
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="badge badge-date px-3 py-2 rounded-pill">
                                            <i class="bi bi-calendar3 me-2"></i><?= date('d F Y', strtotime($d['tanggal'])); ?>
                                        </span>
                                    </div>
                                    
                                    <h3 class="fw-bold mb-3" style="color: var(--dark-purple);"><?= $d['judul']; ?></h3>
                                    <div class="text-muted" style="line-height: 1.8; text-align: justify;">
                                        <?= nl2br($d['deskripsi']); ?>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-purple px-4" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center py-5'><p class='text-muted'>Belum ada kegiatan yang dipublikasikan.</p></div>";
            }
            ?>
        </div>
    </section>
    <section id="kontak" class="bg-white py-5 shadow-sm mx-3 rounded-4 border">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 p-5">
                    <h2 class="fw-bold mb-4">Hubungi Kami</h2>
                    <div class="d-flex mb-3">
                        <i class="bi bi-geo-alt-fill text-primary fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Alamat Sekolah</h6>
                            <p class="text-muted">Jl. Jendral Sudirman No. 1, Dlanggu, Mojokerto, Jawa Timur.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="bi bi-telephone-fill text-primary fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Telepon / WhatsApp</h6>
                            <p class="text-muted">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <i class="bi bi-envelope-at-fill text-primary fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Email Resmi</h6>
                            <p class="text-muted">info@smkn1dlanggu.sch.id</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 p-5 bg-light rounded-4">
                    <img src="https://illustrations.popsy.co/purple/communication.svg" class="img-fluid" alt="Kontak Kami">
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <h4 class="fw-bold text-white mb-3">SMKN 1 DLANGGU</h4>
                    <p class="small text-muted mb-0">Mewujudkan lulusan yang kompeten, berakhlak mulia, dan siap bersaing di dunia kerja industri global.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-white mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="footer-link small">Home</a></li>
                        <li><a href="#kegiatan" class="footer-link small">Kegiatan</a></li>
                        <li><a href="admin/login.php" class="footer-link small">Login Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-3 text-md-end">
                    <h6 class="fw-bold text-white mb-3">Web Programmer</h6>
                    <div class="bg-white bg-opacity-10 p-3 rounded-3">
                        <p class="small mb-1 text-info">Designed by:</p>
                        <p class="fw-bold text-white mb-0 mt-1">Meyza Putri Pratama</p>
                        <div class="mt-2">
                            <i class="bi bi-instagram me-2"></i>
                            <i class="bi bi-github me-2"></i>
                            <i class="bi bi-linkedin"></i>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-10">
            <div class="text-center small opacity-50">
                &copy; <?= date('Y'); ?> SMK Negeri 1 Dlanggu. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>