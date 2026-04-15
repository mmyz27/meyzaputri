<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; color: #1a1d20; }
        .sidebar {
            width: 260px; height: 100vh; position: fixed;
            background: linear-gradient(180deg, #111827 0%, #1f2937 100%);
            color: #9ca3af; transition: all 0.3s; z-index: 1000;
        }
        .sidebar-brand {
            padding: 2rem 1.5rem; color: white; font-weight: 700;
            letter-spacing: 1px; border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar a {
            color: #9ca3af; display: flex; align-items: center;
            padding: 12px 25px; text-decoration: none; transition: 0.3s;
            margin: 4px 15px; border-radius: 8px; font-weight: 500;
        }
        .sidebar a i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar a.active { background: #3b82f6; color: white; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4); }
        
        .content { margin-left: 260px; padding: 30px; transition: all 0.3s; }
        
        .topbar {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            padding: 15px 30px; border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            margin-bottom: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .logout-btn {
            background: #fee2e2; color: #ef4444; border: none;
            padding: 8px 16px; border-radius: 8px; transition: 0.2s;
        }
        .logout-btn:hover { background: #ef4444; color: white; }

        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand text-center">
        <i class="bi bi-shield-lock-fill me-2"></i> ADMIN PANEL
    </div>
    <div class="mt-4">
        <?php 
        $current_page = basename($_SERVER['PHP_SELF']); 
        ?>
        <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="data.php" class="<?= $current_page == 'data.php' ? 'active' : '' ?>">
            <i class="bi bi-collection-fill"></i> Data Kegiatan
        </a>
    </div>
</div>

<div class="content">
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <span class="text-muted">Welcome back,</span>
            <span class="fw-bold ms-1 text-dark"><?= $_SESSION['username']; ?> 👋</span>
        </div>
        <a href="logout.php" class="logout-btn text-decoration-none fw-semibold">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
    </div>