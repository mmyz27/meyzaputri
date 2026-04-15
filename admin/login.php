<?php
session_start();
include '../koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($cek) > 0){
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user;

        header("Location: dashboard.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMKN 1 Dlanggu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            /* Mengganti background menjadi gradient ungu seperti front-end */
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            height: 100vh;
            font-family: 'Plus+Jakarta+Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 400px;
        }
        .btn-purple {
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-purple:hover {
            background: #4338ca;
            color: white;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.25 margin rgba(99, 102, 241, 0.25);
        }
        .logo-img {
            width: 80px;
            height: auto;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">

    <div class="card login-card shadow-lg p-4 m-3">
        
        <div class="text-center mb-4">
            <img src="../assets/logo/logo-smk.png" alt="Logo SMK" class="logo-img">
            <h4 class="fw-bold mb-1">Login Admin</h4>
            <p class="text-muted small">Silahkan masuk ke panel manajemen</p>
        </div>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger text-center border-0 small" style="border-radius: 12px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;">
                        <i class="bi bi-person text-muted"></i>
                    </span>
                    <input type="text" name="username" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0" style="border-radius: 12px 0 0 12px;">
                        <i class="bi bi-lock text-muted"></i>
                    </span>
                    <input type="password" name="password" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-purple w-100 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
            </button>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>