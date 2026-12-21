<?php
include 'koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT pendaftaran.*, pasien.nama AS nama_pasien, pasien.no_rm, poli.nama_poli, dokter.nama_dokter, obat.nama_obat, obat.harga 
                          FROM pendaftaran 
                          LEFT JOIN pasien ON pendaftaran.id_pasien = pasien.id 
                          LEFT JOIN poli ON pendaftaran.id_poli = poli.id 
                          LEFT JOIN dokter ON pendaftaran.id_dokter = dokter.id 
                          LEFT JOIN obat ON pendaftaran.id_obat = obat.id 
                          WHERE pendaftaran.id='$id'");
$d = mysqli_fetch_array($q);
$total = $d['biaya_jasa'] + $d['harga'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Pembayaran - <?= $d['no_antrean']; ?></title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" onload="window.print()">
  <div class="border p-4 mx-auto" style="max-width: 450px;">
    <div class="text-center border-bottom pb-3 mb-3">
      <h4 class="fw-bold mb-0">RS MEDILAB TERPADU</h4>
      <small class="text-muted">Jl. Kesehatan No. 123 - Telp. (0761) 555-0199</small>
    </div>
    <table class="table table-borderless table-sm small mb-3">
      <tr><td>No. Antrean</td><td>: <strong><?= $d['no_antrean']; ?></strong></td></tr>
      <tr><td>Tanggal</td><td>: <?= $d['tanggal']; ?></td></tr>
      <tr><td>No. RM / Pasien</td><td>: <?= $d['no_rm']; ?> - <?= $d['nama_pasien']; ?></td></tr>
      <tr><td>Poli / Dokter</td><td>: <?= $d['nama_poli']; ?> (<?= $d['nama_dokter']; ?>)</td></tr>
      <tr><td>Diagnosa</td><td>: <?= $d['diagnosa']; ?></td></tr>
    </table>
    <table class="table table-bordered table-sm small">
      <thead class="table-light"><tr><th>Rincian Layanan</th><th class="text-end">Biaya</th></tr></thead>
      <tbody>
        <tr><td>Jasa Pemeriksaan Dokter</td><td class="text-end">Rp <?= number_format($d['biaya_jasa'], 0, ',', '.'); ?></td></tr>
        <tr><td>Obat: <?= $d['nama_obat']; ?></td><td class="text-end">Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td></tr>
        <tr class="fw-bold table-primary"><td>TOTAL BAYAR</td><td class="text-end">Rp <?= number_format($total, 0, ',', '.'); ?></td></tr>
      </tbody>
    </table>
    <div class="text-center mt-4 small text-muted">
      Terima kasih atas kunjungan Anda. Semoga lekas sembuh!
    </div>
  </div>
</body>
</html>