<?php include 'header.php';

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];
    mysqli_query($conn, "INSERT INTO dokter (nama_dokter, spesialis) VALUES ('$nama', '$spesialis')");
    echo "<script>location.href='dokter.php';</script>";
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialis'];
    mysqli_query($conn, "UPDATE dokter SET nama_dokter='$nama', spesialis='$spesialis' WHERE id='$id'");
    echo "<script>location.href='dokter.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM dokter WHERE id='$id'");
    echo "<script>location.href='dokter.php';</script>";
}
?>

<div class="container">
  <h3 class="fw-bold mb-4"><i class="bi bi-person-vcard-fill text-primary me-2"></i>Data Dokter</h3>

  <div class="card border-0 shadow-sm p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Dokter Baru</h6>
    <form method="POST" class="row g-3">
      <div class="col-md-5"><input type="text" name="nama_dokter" class="form-control" placeholder="Nama Dokter & Gelar" required></div>
      <div class="col-md-5"><input type="text" name="spesialis" class="form-control" placeholder="Spesialisasi (Umum / Gigi / Anak)" required></div>
      <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
    </form>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover align-middle tabel-data">
      <thead class="table-primary">
        <tr><th>No</th><th>Nama Dokter</th><th>Spesialisasi</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php 
        $no = 1; 
        $modals = "";
        $q = mysqli_query($conn, "SELECT * FROM dokter ORDER BY id DESC"); 
        while($d = mysqli_fetch_array($q)): 
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><strong><?= $d['nama_dokter']; ?></strong></td>
          <td><?= $d['spesialis']; ?></td>
          <td>
            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editDokter<?= $d['id']; ?>">Edit</button>
            <a href="dokter.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus dokter ini?')">Hapus</a>
          </td>
        </tr>
        <?php
        $modals .= '
        <div class="modal fade" id="editDokter'.$d['id'].'" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content bg-white shadow">
              <div class="modal-header"><h5 class="modal-title fw-bold">Edit Data Dokter</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <input type="hidden" name="id" value="'.$d['id'].'">
                <div class="mb-3"><label class="form-label">Nama Dokter</label><input type="text" name="nama_dokter" class="form-control" value="'.$d['nama_dokter'].'" required></div>
                <div class="mb-3"><label class="form-label">Spesialis</label><input type="text" name="spesialis" class="form-control" value="'.$d['spesialis'].'" required></div>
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