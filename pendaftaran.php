<?php include 'header.php';

// 1. PROSES DAFTAR BEROBAT (Admin & Resepsionis)
if (isset($_POST['daftar'])) {
    $id_pasien = $_POST['id_pasien'];
    $id_poli   = $_POST['id_poli'];
    $id_dokter = $_POST['id_dokter'];
    $keluhan   = $_POST['keluhan'];
    $tanggal   = date('Y-m-d');

    $cek_antre  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE tanggal='$tanggal'")) + 1;
    $no_antrean = "A-" . sprintf("%03d", $cek_antre);

    mysqli_query($conn, "INSERT INTO pendaftaran (no_antrean, tanggal, id_pasien, id_poli, id_dokter, keluhan) 
                         VALUES ('$no_antrean', '$tanggal', '$id_pasien', '$id_poli', '$id_dokter', '$keluhan')");
    echo "<script>location.href='pendaftaran.php';</script>";
}

// 2. PROSES PEMERIKSAAN DOKTER & POTONG STOK OBAT (Admin & Dokter)
if (isset($_POST['periksa'])) {
    $id_daftar  = $_POST['id_daftar'];
    $diagnosa   = $_POST['diagnosa'];
    $id_obat    = $_POST['id_obat'];
    $biaya_jasa = $_POST['biaya_jasa'];
    
    mysqli_query($conn, "UPDATE pendaftaran SET diagnosa='$diagnosa', id_obat='$id_obat', biaya_jasa='$biaya_jasa', status='Selesai' WHERE id='$id_daftar'");
    mysqli_query($conn, "UPDATE obat SET stok = stok - 1 WHERE id='$id_obat'");
    echo "<script>location.href='pendaftaran.php';</script>";
}

// 3. PROSES HAPUS DATA
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pendaftaran WHERE id='$id_hapus'");
    echo "<script>location.href='pendaftaran.php';</script>";
}
?>

<div class="container">
  <h3 class="fw-bold mb-4">
    <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
    <?php
      if ($role == 'resepsionis') echo "Loket Pendaftaran & Kasir";
      elseif ($role == 'dokter') echo "Ruang Pemeriksaan Dokter";
      else echo "Manajemen Berobat, Pemeriksaan & Kasir";
    ?>
  </h3>

  <! FORM PENDAFTARAN (Hanya muncul untuk Admin & Resepsionis) 0>
  <?php if ($role == 'admin' OR $role == 'resepsionis') : ?>
  <div class="card border-0 shadow-sm p-4 mb-4">
    <h6 class="fw-bold mb-3 text-primary">Form Pendaftaran Berobat</h6>
    <form method="POST" class="row g-3">
      <div class="col-md-3">
        <select name="id_pasien" class="form-select" required>
          <option value="">Pilih Pasien</option>
          <?php 
          $q_pasien = mysqli_query($conn, "SELECT * FROM pasien"); 
          while($p = mysqli_fetch_array($q_pasien)) { 
              echo "<option value='".$p['id']."'>".$p['no_rm']." - ".$p['nama']."</option>"; 
          } 
          ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="id_poli" class="form-select" required>
          <option value="">Pilih Poli</option>
          <?php 
          $q_poli = mysqli_query($conn, "SELECT * FROM poli"); 
          while($pl = mysqli_fetch_array($q_poli)) { 
              echo "<option value='".$pl['id']."'>".$pl['nama_poli']."</option>"; 
          } 
          ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="id_dokter" class="form-select" required>
          <option value="">Pilih Dokter</option>
          <?php 
          $q_dokter = mysqli_query($conn, "SELECT * FROM dokter"); 
          while($dk = mysqli_fetch_array($q_dokter)) { 
              echo "<option value='".$dk['id']."'>".$dk['nama_dokter']."</option>"; 
          } 
          ?>
        </select>
      </div>
      <div class="col-md-2">
        <input type="text" name="keluhan" class="form-control" placeholder="Keluhan" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="daftar" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Daftar</button>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!TABEL ANTREAN, PEMERIKSAAN & KASIR>
  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover align-middle tabel-data">
      <thead class="table-primary">
        <tr>
          <th>Antrean</th>
          <th>Pasien</th>
          <th>Poli & Dokter</th>
          <th>Keluhan</th>
          <th>Status</th>
          <th>Pemeriksaan Dokter / Rincian Biaya</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $where_dokter = "";
        if ($role == 'dokter') {
            $nama_login = $_SESSION['username'];
            $where_dokter = "WHERE dokter.nama_dokter LIKE '%$nama_login%'";
        }

        $q_data = mysqli_query($conn, "SELECT pendaftaran.*, pasien.nama AS nama_pasien, pasien.no_rm, poli.nama_poli, dokter.nama_dokter, obat.nama_obat, obat.harga 
                                       FROM pendaftaran 
                                       LEFT JOIN pasien ON pendaftaran.id_pasien = pasien.id 
                                       LEFT JOIN poli ON pendaftaran.id_poli = poli.id 
                                       LEFT JOIN dokter ON pendaftaran.id_dokter = dokter.id 
                                       LEFT JOIN obat ON pendaftaran.id_obat = obat.id 
                                       $where_dokter
                                       ORDER BY pendaftaran.id DESC");
        while ($row = mysqli_fetch_array($q_data)) :
          $total_bayar = $row['biaya_jasa'] + $row['harga'];
        ?>
        <tr>
          <td class="text-center">
            <span class="badge bg-dark fs-6"><?= $row['no_antrean']; ?></span><br>
            <small class="text-muted"><?= $row['tanggal']; ?></small>
          </td>
          <td>
            <small class="text-primary fw-bold"><?= $row['no_rm']; ?></small><br>
            <strong><?= $row['nama_pasien']; ?></strong>
          </td>
          <td>
            <span class="badge bg-info text-dark"><?= $row['nama_poli']; ?></span><br>
            <small><?= $row['nama_dokter']; ?></small>
          </td>
          <td><?= $row['keluhan']; ?></td>
          <td>
            <span class="badge bg-<?= $row['status'] == 'Menunggu' ? 'warning text-dark' : 'success'; ?>">
              <?= $row['status']; ?>
            </span>
          </td>
          <td>
            <?php if ($row['status'] == 'Menunggu') : ?>
              <?php if ($role == 'admin' OR $role == 'dokter') : ?>
                <form method="POST" class="row g-1">
                  <input type="hidden" name="id_daftar" value="<?= $row['id']; ?>">
                  <div class="col-12">
                    <input type="text" name="diagnosa" class="form-control form-control-sm" placeholder="Diagnosa penyakit..." required>
                  </div>
                  <div class="col-7">
                    <select name="id_obat" class="form-select form-select-sm" required>
                      <option value="">Pilih Obat</option>
                      <?php 
                      $q_obat = mysqli_query($conn, "SELECT * FROM obat WHERE stok > 0"); 
                      while($ob = mysqli_fetch_array($q_obat)) { 
                          echo "<option value='".$ob['id']."'>".$ob['nama_obat']." (Stok: ".$ob['stok'].")</option>"; 
                      } 
                      ?>
                    </select>
                  </div>
                  <div class="col-5">
                    <input type="number" name="biaya_jasa" class="form-control form-control-sm" value="50000" title="Biaya Jasa Dokter" required>
                  </div>
                  <div class="col-12">
                    <button type="submit" name="periksa" class="btn btn-success btn-sm w-100">Simpan Pemeriksaan</button>
                  </div>
                </form>
              <?php else : ?>
                <span class="text-muted small fst-italic">Menunggu pemeriksaan dokter...</span>
              <?php endif; ?>
            <?php else : ?>
              <div class="small">Diagnosa: <strong><?= $row['diagnosa']; ?></strong></div>
              <div class="small">Obat: <span class="text-primary"><?= $row['nama_obat']; ?></span></div>
              <div class="small fw-bold text-success mt-1">Total: Rp <?= number_format($total_bayar, 0, ',', '.'); ?></div>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($row['status'] == 'Selesai' AND ($role == 'admin' OR $role == 'resepsionis')) : ?>
              <a href="struk.php?id=<?= $row['id']; ?>" target="_blank" class="btn btn-primary btn-sm mb-1" title="Cetak Struk">
                <i class="bi bi-printer"></i> Struk
              </a>
            <?php endif; ?>
            <?php if ($role == 'admin' OR $role == 'resepsionis') : ?>
              <a href="pendaftaran.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Hapus data ini?')">
                <i class="bi bi-trash"></i>
              </a>
            <?php else : ?>
              <span class="text-muted small">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>