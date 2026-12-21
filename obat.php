<?php include 'header.php';

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_obat'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "INSERT INTO obat (nama_obat, stok, harga) VALUES ('$nama', '$stok', '$harga')");
    echo "<script>location.href='obat.php';</script>";
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_obat'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "UPDATE obat SET nama_obat='$nama', stok='$stok', harga='$harga' WHERE id='$id'");
    echo "<script>location.href='obat.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM obat WHERE id='$id'");
    echo "<script>location.href='obat.php';</script>";
}
?>

<div class="container">
  <h3 class="fw-bold mb-4"><i class="bi bi-capsule text-primary me-2"></i>Data Obat & Farmasi</h3>

  <div class="card border-0 shadow-sm p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Obat Baru</h6>
    <form method="POST" class="row g-3">
      <div class="col-md-4"><input type="text" name="nama_obat" class="form-control" placeholder="Nama Obat" required></div>
      <div class="col-md-3"><input type="number" name="stok" class="form-control" placeholder="Stok" required></div>
      <div class="col-md-3"><input type="number" name="harga" class="form-control" placeholder="Harga (Rp)" required></div>
      <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
    </form>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover align-middle tabel-data">
      <thead class="table-primary">
        <tr><th>No</th><th>Nama Obat</th><th>Stok Tersedia</th><th>Harga Satuan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php 
        $no = 1; 
        $modals = ""; // Menampung HTML modal agar diletakkan di luar tabel
        $q = mysqli_query($conn, "SELECT * FROM obat ORDER BY id DESC"); 
        while($d = mysqli_fetch_array($q)): 
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><strong><?= $d['nama_obat']; ?></strong></td>
          <td><span class="badge bg-<?= $d['stok'] > 5 ? 'success' : 'danger'; ?>"><?= $d['stok']; ?></span></td>
          <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $d['id']; ?>">Edit</button>
            <a href="obat.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus obat ini?')">Hapus</a>
          </td>
        </tr>
        <?php
        $modals .= '
        <div class="modal fade" id="edit'.$d['id'].'" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-white shadow">
              <div class="modal-header"><h5 class="modal-title fw-bold">Edit Data Obat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <input type="hidden" name="id" value="'.$d['id'].'">
                <div class="mb-3"><label class="form-label">Nama Obat</label><input type="text" name="nama_obat" class="form-control" value="'.$d['nama_obat'].'" required></div>
                <div class="mb-3"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="'.$d['stok'].'" required></div>
                <div class="mb-3"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" value="'.$d['harga'].'" required></div>
              </div>
              <div class="modal-footer"><button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
          </div>
        </div>';
        endwhile; 
        ?>
      </tbody>
    </table>
  </div>

  <!-- Semua Modal Edit dicetak di sini (di luar tabel) -->
  <?= $modals; ?>
</div>

<?php include 'footer.php'; ?>