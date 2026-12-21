<?php include 'header.php';

if (isset($_POST['tambah'])) {
    $no_rm  = $_POST['no_rm'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];
    mysqli_query($conn, "INSERT INTO pasien (no_rm, nama, alamat, no_hp) VALUES ('$no_rm', '$nama', '$alamat', '$no_hp')");
    echo "<script>location.href='pasien.php';</script>";
}

if (isset($_POST['edit'])) {
    $id     = $_POST['id'];
    $no_rm  = $_POST['no_rm'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];
    mysqli_query($conn, "UPDATE pasien SET no_rm='$no_rm', nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id='$id'");
    echo "<script>location.href='pasien.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pasien WHERE id='$id'");
    echo "<script>location.href='pasien.php';</script>";
}
?>

<div class="container">
  <h3 class="fw-bold mb-4"><i class="bi bi-people-fill text-primary me-2"></i>Data Pasien</h3>

  <div class="card border-0 shadow-sm p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Pasien Baru</h6>
    <form method="POST" class="row g-3">
      <div class="col-md-2"><input type="text" name="no_rm" class="form-control" placeholder="No. RM (RM01)" required></div>
      <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required></div>
      <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
      <div class="col-md-2"><input type="text" name="no_hp" class="form-control" placeholder="No. HP" required></div>
      <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
    </form>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover align-middle tabel-data">
      <thead class="table-primary">
        <tr><th>No</th><th>No. RM</th><th>Nama Pasien</th><th>Alamat</th><th>No. HP</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php 
        $no = 1; 
        $modals = "";
        $q = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id DESC"); 
        while($d = mysqli_fetch_array($q)): 
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><span class="badge bg-info text-dark"><?= $d['no_rm']; ?></span></td>
          <td><strong><?= $d['nama']; ?></strong></td>
          <td><?= $d['alamat']; ?></td>
          <td><?= $d['no_hp']; ?></td>
          <td>
            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPasien<?= $d['id']; ?>">Edit</button>
            <a href="pasien.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pasien ini?')">Hapus</a>
          </td>
        </tr>
        <?php
        $modals .= '
        <div class="modal fade" id="editPasien'.$d['id'].'" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-white shadow">
              <div class="modal-header"><h5 class="modal-title fw-bold">Edit Data Pasien</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <input type="hidden" name="id" value="'.$d['id'].'">
                <div class="mb-3"><label class="form-label">No. RM</label><input type="text" name="no_rm" class="form-control" value="'.$d['no_rm'].'" required></div>
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="'.$d['nama'].'" required></div>
                <div class="mb-3"><label class="form-label">Alamat</label><input type="text" name="alamat" class="form-control" value="'.$d['alamat'].'" required></div>
                <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" value="'.$d['no_hp'].'" required></div>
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