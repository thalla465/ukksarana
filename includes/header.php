<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Pengaduan Sarana Sekolah</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Base Styling */
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
            color: #2d3748;
        }

        /* Navbar Modern */
        .custom-navbar {
            background-color: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
            /* Teks Gradasi */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: #4a5568 !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: #f0f4f8;
            color: #667eea !important;
        }

        .user-greeting {
            color: #4a5568;
            font-size: 0.95rem;
        }

        .user-greeting b {
            color: #2d3748;
            font-weight: 700;
        }

        /* Tombol Logout Elegan */
        .btn-logout {
            background-color: #fff5f5;
            color: #e53e3e;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #fc8181;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.2);
        }

        /* Alert Styling Global */
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<?php 
// Ambil parameter page untuk menandai menu yang aktif
$p = isset($_GET['page']) ? $_GET['page'] : 'login'; 
?>

<?php if(isset($_SESSION['role'])): ?>

<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex flex-column justify-content-center" href="index.php" style="line-height: 1.1;">
    <span>
        <i class="bi bi-shield-check me-1" style="-webkit-text-fill-color: #667eea;"></i>4SPIRASI OP4T
    </span>
    <span style="font-size: 0.65rem; font-weight: 500; color: #718096; -webkit-text-fill-color: #718096; letter-spacing: 0.5px; margin-top: 4px;">
        Sistem Informasi Pengaduan Sarana Sekolah
    </span>
</a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <?php if($_SESSION['role']=="siswa"): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='form')?'active':'' ?>" href="?page=form">Input Aspirasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='histori')?'active':'' ?>" href="?page=histori">Histori Laporan</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='aspirasi')?'active':'' ?>" href="?page=aspirasi">Laporan Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='kategori')?'active':'' ?>" href="?page=kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='siswa')?'active':'' ?>" href="?page=siswa">Data Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($p=='user_admin')?'active':'' ?>" href="?page=user_admin">Data Admin</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center mt-3 mt-lg-0">
                <div class="user-greeting me-3 d-none d-lg-block">
                    Halo, <b><?= $_SESSION['user'] ?></b>
                </div>
                <a href="?page=logout" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<?php endif; ?>
<div class="container mt-4">
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> <?= $_SESSION['msg'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>
</div>