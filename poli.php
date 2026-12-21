<?php include 'header.php';

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_poli'];
    $ruangan = $_POST['ruangan'];
    mysqli_query($conn, "INSERT INTO poli (nama_poli, ruangan) VALUES ('$nama', '$ruangan')");
    echo "<script>location.href='poli.php';</script>";
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_poli'];
    $ruangan = $_POST['ruangan'];
    mysqli_query($conn, "UPDATE poli SET nama_poli='$nama', ruangan='$ruangan' WHERE id='$id'");
    echo "<script>location.href='poli.php';</script>";
}

if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM poli WHERE id='$_GET[hapus]'");
    echo "<script>location.href='poli.php';</script>";
}
?>

<div class="container">
  <h3 class="fw-bold mb-4"><i class="bi bi-building-add text-primary me-2"></i>Data Poli & Ruangan</h3>

  <div class="card border-0 shadow-sm p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Poli Baru</h6>
    <form method="POST" class="row g-3">
      <div class="col-md-5"><input type="text" name="nama_poli" class="form-control" placeholder="Nama Poli (Contoh: Poli Mata)" required></div>
      <div class="col-md-5"><input type="text" name="ruangan" class="form-control" placeholder="Lokasi Ruangan (Contoh: Lantai 2 - R.205)" required></div>
      <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
    </form>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover align-middle tabel-data">
      <thead class="table-primary">
        <tr><th>No</th><th>Nama Poli</th><th>Lokasi Ruangan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php 
        $no = 1; 
        $modals = "";
        $q = mysqli_query($conn, "SELECT * FROM poli ORDER BY id ASC"); 
        while($d = mysqli_fetch_array($q)): 
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><strong><?= $d['nama_poli']; ?></strong></td>
          <td><?= $d['ruangan']; ?></td>
          <td>
            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPoli<?= $d['id']; ?>">Edit</button>
            <a href="poli.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus poli ini?')">Hapus</a>
          </td>
        </tr>
        <?php
        $modals .= '
        <div class="modal fade" id="editPoli'.$d['id'].'" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-white shadow">
              <div class="modal-header"><h5 class="modal-title fw-bold">Edit Data Poli</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <input type="hidden" name="id" value="'.$d['id'].'">
                <div class="mb-3"><label class="form-label">Nama Poli</label><input type="text" name="nama_poli" class="form-control" value="'.$d['nama_poli'].'" required></div>
                <div class="mb-3"><label class="form-label">Lokasi Ruangan</label><input type="text" name="ruangan" class="form-control" value="'.$d['ruangan'].'" required></div>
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

  <!-- Modal Edit di luar tabel -->
  <?= $modals; ?>
</div>

<?php include 'footer.php'; ?>