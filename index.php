<?php include 'header.php';

// Hitung statistik untuk Dashboard
$jml_pasien  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pasien"));
$jml_dokter  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dokter"));
$jml_obat    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM obat"));
$antre_tunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='Menunggu'"));
$antre_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='Selesai'"));
?>

<div class="container">
  <!-- HERO BANNER -->
  <div class="hero-banner p-4 p-md-5 mb-4 shadow">
    <div class="row align-items-center">
      <div class="col-md-8">
        <span class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold">Sistem Informasi Rumah Sakit</span>
        <h1 class="fw-bold mb-2 text-white">Selamat Datang, <span class="text-capitalize text-warning"><?= $_SESSION['username']; ?></span>!</h1>
        <p class="mb-4 opacity-75">Kelola pendaftaran pasien, pemeriksaan dokter, stok farmasi, hingga cetak struk pembayaran dalam satu sistem terpadu.</p>
        <?php if ($role == 'dokter') : ?>
          <a href="pendaftaran.php" class="btn btn-light text-primary fw-bold px-4 py-2"><i class="bi bi-stethoscope me-1"></i> Buka Ruang Pemeriksaan</a>
        <?php else : ?>
          <a href="pendaftaran.php" class="btn btn-light text-primary fw-bold px-4 py-2"><i class="bi bi-plus-circle me-1"></i> Buka Layanan Berobat</a>
        <?php endif; ?>
      </div>
      <div class="col-md-4 text-center d-none d-md-block">
        <img src="assets/img/about.jpg" class="img-fluid rounded-3 shadow" alt="Medilab" style="max-height: 200px; object-fit: cover;">
      </div>
    </div>
  </div>

  <!-- 4 KARTU STATISTIK MEWAH -->
  <div class="row g-3 mb-4">
    <!-- Kotak 1: Deep Navy -->
    <div class="col-md-3">
      <div class="card border-0 rounded-4 p-4 text-white position-relative overflow-hidden shadow" 
           style="background: linear-gradient(135deg, #0b192c 0%, #1e3a5f 100%) !important; transition: transform 0.25s;"
           onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
        <div class="position-relative" style="z-index: 2;">
          <span class="badge bg-warning text-dark mb-2 fw-bold" style="font-size: 0.7rem;">DATA PASIEN</span>
          <h2 class="fw-bold text-white mb-0 display-6"><?= $jml_pasien; ?></h2>
          <small class="text-white-50">Total Pasien Terdaftar</small>
        </div>
        <i class="bi bi-people-fill position-absolute text-white" style="font-size: 5rem; right: -10px; bottom: -15px; opacity: 0.12;"></i>
      </div>
    </div>

    <!-- Kotak 2: Emerald Teal -->
    <div class="col-md-3">
      <div class="card border-0 rounded-4 p-4 text-white position-relative overflow-hidden shadow" 
           style="background: linear-gradient(135deg, #005f73 0%, #0a9396 100%) !important; transition: transform 0.25s;"
           onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
        <div class="position-relative" style="z-index: 2;">
          <span class="badge bg-light text-dark mb-2 fw-bold" style="font-size: 0.7rem;">TENAGA MEDIS</span>
          <h2 class="fw-bold text-white mb-0 display-6"><?= $jml_dokter; ?></h2>
          <small class="text-white-50">Dokter Aktif Praktik</small>
        </div>
        <i class="bi bi-person-vcard-fill position-absolute text-white" style="font-size: 5rem; right: -10px; bottom: -15px; opacity: 0.14;"></i>
      </div>
    </div>

    <!-- Kotak 3: Royal Sapphire Blue -->
    <div class="col-md-3">
      <div class="card border-0 rounded-4 p-4 text-white position-relative overflow-hidden shadow" 
           style="background: linear-gradient(135deg, #023e8a 0%, #0077b6 100%) !important; transition: transform 0.25s;"
           onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
        <div class="position-relative" style="z-index: 2;">
          <span class="badge bg-info text-dark mb-2 fw-bold" style="font-size: 0.7rem;">FARMASI</span>
          <h2 class="fw-bold text-white mb-0 display-6"><?= $jml_obat; ?></h2>
          <small class="text-white-50">Jenis Obat Tersedia</small>
        </div>
        <i class="bi bi-capsule position-absolute text-white" style="font-size: 5rem; right: -10px; bottom: -15px; opacity: 0.14;"></i>
      </div>
    </div>

    <!-- Kotak 4: Champagne Gold / Amber -->
    <div class="col-md-3">
      <div class="card border-0 rounded-4 p-4 text-white position-relative overflow-hidden shadow" 
           style="background: linear-gradient(135deg, #9c6615 0%, #d4a338 100%) !important; transition: transform 0.25s;"
           onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
        <div class="position-relative" style="z-index: 2;">
          <span class="badge bg-dark text-warning mb-2 fw-bold" style="font-size: 0.7rem;">LAYANAN HARI INI</span>
          <h2 class="fw-bold text-white mb-0 display-6"><?= $antre_tunggu; ?> <span class="fs-5 text-white-50">/ <?= $antre_selesai; ?></span></h2>
          <small class="text-white-50">Antrean / Selesai</small>
        </div>
        <i class="bi bi-clipboard2-pulse position-absolute text-white" style="font-size: 5rem; right: -10px; bottom: -15px; opacity: 0.15;"></i>
      </div>
    </div>
  </div>

  <!-- 2 TABEL INFORMASI BAWAH -->
  <div class="row g-4">
    <!-- KIRI: MONITORING STOK OBAT -->
    <div class="col-md-6">
      <div class="card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <h6 class="fw-bold text-primary mb-3"><i class="bi bi-capsule-pill me-1"></i> Monitoring Stok Obat Farmasi</h6>
          <table class="table table-sm table-hover align-middle mb-3">
            <thead class="table-light">
              <tr>
                <th>Nama Obat</th>
                <th class="text-end">Sisa Stok</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $ada_menipis = false;
              $q_obat = mysqli_query($conn, "SELECT * FROM obat ORDER BY stok ASC");
              while ($ob = mysqli_fetch_array($q_obat)) :
                if ($ob['stok'] <= 5) {
                    $ada_menipis = true;
                }
              ?>
              <tr>
                <td><strong><?= $ob['nama_obat']; ?></strong></td>
                <td class="text-end">
                  <?php if ($ob['stok'] <= 5) : ?>
                    <span class="badge bg-danger rounded-pill px-3"><?= $ob['stok']; ?> Unit</span>
                  <?php else : ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3"><?= $ob['stok']; ?> Unit</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- Keterangan Status Stok di Bagian Bawah -->
        <?php if ($ada_menipis) : ?>
          <div class="alert alert-warning py-2 px-3 mb-0 small fw-semibold d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill text-warning me-2 fs-6"></i>
            Perhatian: Terdapat stok obat yang menipis (&le; 5 unit)!
          </div>
        <?php else : ?>
          <div class="alert alert-success py-2 px-3 mb-0 small fw-semibold d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success me-2 fs-6"></i>
            Semua stok obat aman
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- KANAN: DAFTAR POLI & RUANGAN -->
    <div class="col-md-6">
      <div class="card p-4 h-100">
        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-1"></i> Daftar Poli & Ruangan</h6>
        <table class="table table-sm table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Nama Poli</th>
              <th>Lokasi Ruangan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $q_poli = mysqli_query($conn, "SELECT * FROM poli ORDER BY id ASC");
            while ($pl = mysqli_fetch_array($q_poli)) :
            ?>
            <tr>
              <td><strong><?= $pl['nama_poli']; ?></strong></td>
              <td><span class="text-muted"><?= $pl['ruangan']; ?></span></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>