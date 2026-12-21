<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['status']) AND $_SESSION['status'] == "login") {
    header("Location: index.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['status']   = "login";
        $_SESSION['id_user']  = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Login Sistem - Medilab Hospital System</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, rgba(11, 25, 44, 0.90) 0%, rgba(22, 58, 95, 0.85) 55%, rgba(0, 119, 182, 0.82) 100%), url('assets/img/hero-bg.jpg') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Roboto, sans-serif;
      padding: 20px;
    }
    .login-card {
      max-width: 860px;
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid rgba(212, 175, 55, 0.45);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }
    .panel-kiri {
      background: linear-gradient(160deg, #0b192c 0%, #163a5f 60%, #006d77 100%);
      color: white;
      padding: 45px 38px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-right: 1px solid rgba(212, 175, 55, 0.25);
    }
    .panel-kanan {
      background: #ffffff;
      padding: 48px 42px;
    }
    .btn-lux {
      background: linear-gradient(135deg, #0b192c 0%, #163a5f 60%, #0077b6 100%);
      color: #ffffff;
      border: 1px solid rgba(212, 175, 55, 0.4);
      font-weight: 600;
      padding: 12px;
      border-radius: 10px;
      transition: all 0.25s ease;
    }
    .btn-lux:hover {
      background: linear-gradient(135deg, #163a5f 0%, #0077b6 100%);
      color: #f3d060;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(11, 25, 44, 0.3);
    }
    .form-control:focus {
      border-color: #0077b6;
      box-shadow: 0 0 0 0.2rem rgba(0, 119, 182, 0.15);
    }
    .input-group-text {
      background-color: #f1f5f9;
      border-right: none;
      color: #0b192c;
    }
    .form-control {
      border-left: none;
      background-color: #f8fafc;
    }
  </style>
</head>
<body>

<div class="login-card row g-0">
  <!-- PANEL KIRI (NAVY - TEAL - GOLD) -->
  <div class="col-md-5 panel-kiri">
    <div>
      <div class="d-flex align-items-center mb-2">
        <i class="bi bi-heart-pulse-fill fs-2 text-warning me-2"></i>
        <h2 class="fw-bold mb-0 text-white" style="letter-spacing: 0.5px;">Medilab</h2>
      </div>
      <p class="small text-white-50 mb-4">Sistem Informasi Manajemen Rumah Sakit Terpadu</p>
      
      <hr style="border-color: rgba(212, 175, 55, 0.35);">

      <div class="mt-4">
        <div class="d-flex align-items-start mb-3">
          <i class="bi bi-shield-check text-warning fs-5 me-3 mt-1"></i>
          <div class="small text-white-50">Akses multi-role untuk <strong class="text-white">Admin, Dokter, dan Resepsionis</strong>.</div>
        </div>
        <div class="d-flex align-items-start">
          <i class="bi bi-clipboard2-pulse text-info fs-5 me-3 mt-1"></i>
          <div class="small text-white-50">Pencatatan rekam medis &amp; stok obat otomatis.</div>
        </div>
      </div>
    </div>

    <div class="small text-white-50 mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
      &copy; 2026 <span class="text-warning fw-semibold">Medilab</span> Hospital System
    </div>
  </div>

  <!-- PANEL KANAN (FORM LOGIN) -->
  <div class="col-md-7 panel-kanan d-flex flex-column justify-content-center">
    <div class="mb-4">
      <span class="badge mb-2 px-3 py-1" style="background-color: #e0f2fe; color: #0b192c; font-weight: 700;">PORTAL PETUGAS</span>
      <h3 class="fw-bold mb-1" style="color: #0b192c;">Selamat Datang!</h3>
      <p class="text-muted small mb-0">Silakan masuk menggunakan akun petugas Anda</p>
    </div>

    <?php if ($error != "") : ?>
      <div class="alert alert-danger py-2 small d-flex align-items-center">
        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= $error; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label small fw-bold" style="color: #0b192c;">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
          <input type="text" name="username" class="form-control py-2" placeholder="Masukkan username..." required autofocus>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-bold" style="color: #0b192c;">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password..." required>
        </div>
      </div>

      <button type="submit" name="login" class="btn btn-lux w-100">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
      </button>
    </form>
  </div>
</div>

</body>
</html>