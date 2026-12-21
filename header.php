<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['status']) OR$_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';
$role =$_SESSION['role'];
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Medilab - Sistem Informasi Manajemen Rumah Sakit</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <style>
    :root {
      --lux-navy: #0b192c;
      --lux-navy-light: #162d4c;
      --lux-teal: #008080;
      --lux-cyan: #00b4d8;
      --lux-gold: #d4af37;
      --lux-grad-main: linear-gradient(135deg, #0b192c 0%, #163a5f 60%, #0077b6 100%);
      --lux-grad-teal: linear-gradient(135deg, #006d77 0%, #00b4d8 100%);
    }
    body {
      background-color: #eef3f9 !important;
      background-image: radial-gradient(#cbd5e1 0.6px, transparent 0.6px);
      background-size: 18px 18px;
      font-family: 'Segoe UI', Roboto, sans-serif;
      color: #1e293b;
    }
    .topbar {
      background: var(--lux-navy) !important;
      border-bottom: 1px solid rgba(212, 175, 55, 0.35);
    }
    .sitename {
      background: linear-gradient(135deg, #0b192c 0%, #0077b6 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800 !important;
      letter-spacing: 0.5px;
    }
    .navmenu a {
      color: #334155 !important;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .navmenu a.active, .navmenu a:hover {
      color: #0077b6 !important;
      font-weight: 700;
      border-bottom: 3px solid var(--lux-gold);
    }
    .hero-banner {
      background: linear-gradient(135deg, rgba(11, 25, 44, 0.95) 0%, rgba(22, 58, 95, 0.92) 55%, rgba(0, 119, 182, 0.88) 100%), url('assets/img/hero-bg.jpg') center/cover no-repeat !important;
      color: white;
      border-radius: 18px;
      border: 1px solid rgba(212, 175, 55, 0.45);
      box-shadow: 0 12px 32px rgba(11, 25, 44, 0.22) !important;
    }
    .btn-primary {
      background: var(--lux-grad-main) !important;
      border: 1px solid rgba(212, 175, 55, 0.3) !important;
      box-shadow: 0 4px 14px rgba(11, 25, 44, 0.25);
      transition: all 0.25s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 119, 182, 0.4);
    }
    .card {
      border-radius: 16px !important;
      border: 1px solid rgba(11, 25, 44, 0.08) !important;
      box-shadow: 0 6px 24px rgba(11, 25, 44, 0.06) !important;
    }
    .stat-card {
      border-radius: 16px !important;
      color: white !important;
      border: none !important;
      transition: transform 0.25s, box-shadow 0.25s;
    }
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 26px rgba(11, 25, 44, 0.22) !important;
    }
    .bg-grad-navy { background: linear-gradient(135deg, #0b192c 0%, #1e3a5f 100%); }
    .bg-grad-teal { background: linear-gradient(135deg, #005f73 0%, #0a9396 100%); }
    .bg-grad-blue { background: linear-gradient(135deg, #023e8a 0%, #0096c7 100%); }
    .bg-grad-gold { background: linear-gradient(135deg, #9c6615 0%, #d4a338 100%); }
    .table-primary th, .table-lux th {
      background: var(--lux-navy) !important;
      color: #ffffff !important;
      border: none !important;
      font-weight: 600;
      letter-spacing: 0.3px;
    }
    .badge-gold {
      background: linear-gradient(135deg, #d4af37 0%, #f3d060 100%);
      color: #0b192c;
      font-weight: 700;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header id="header" class="header sticky-top shadow-sm bg-white">
  <div class="topbar d-flex align-items-center">
    <div class="container d-flex justify-content-between text-white py-1 small">
      <div>
        <i class="bi bi-hospital text-warning me-1"></i> RS Medilab Terpadu &nbsp;|&nbsp; 
        <i class="bi bi-person-circle text-info me-1"></i> Petugas: <strong class="text-uppercase"><?= $_SESSION['username']; ?></strong> 
        <span class="badge badge-gold ms-1"><?= strtoupper($role); ?></span>
      </div>
      <div>
        <a href="logout.php" class="text-warning fw-bold text-decoration-none" onclick="return confirm('Keluar dari sistem?')">
          <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
      </div>
    </div>
  </div>

  <div class="branding d-flex align-items-center">
    <div class="container position-relative d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center me-auto text-decoration-none">
        <i class="bi bi-heart-pulse-fill fs-2 text-primary me-2"></i>
        <h1 class="sitename mb-0">Medilab</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="<?= $page=='index.php'?'active':''; ?>">Dashboard</a></li>
          
          <?php if ($role == 'admin' OR$role == 'resepsionis') : ?>
            <li><a href="pasien.php" class="<?= $page=='pasien.php'?'active':''; ?>">Pasien</a></li>
          <?php endif; ?>

          <?php if ($role == 'admin') : ?>
            <li><a href="poli.php" class="<?= $page=='poli.php'?'active':''; ?>">Poli</a></li>
            <li><a href="dokter.php" class="<?= $page=='dokter.php'?'active':''; ?>">Dokter</a></li>
            <li><a href="obat.php" class="<?= $page=='obat.php'?'active':''; ?>">Obat</a></li>
            <li><a href="users.php" class="<?= $page=='users.php'?'active':''; ?>">Akun User</a></li>
          <?php endif; ?>

          <?php if ($role == 'resepsionis') : ?>
            <li><a href="pendaftaran.php" class="<?= $page=='pendaftaran.php'?'active':''; ?>">Pendaftaran & Kasir</a></li>
          <?php elseif ($role == 'dokter') : ?>
            <li><a href="pendaftaran.php" class="<?= $page=='pendaftaran.php'?'active':''; ?>">Pemeriksaan Pasien</a></li>
          <?php else : ?>
            <li><a href="pendaftaran.php" class="<?= $page=='pendaftaran.php'?'active':''; ?>">Berobat & Kasir</a></li>
          <?php endif; ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </div>
</header>

<main class="main py-4 flex-grow-1">