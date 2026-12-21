<?php include 'header.php';

if (isset($_POST['tambah'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role_u = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role_u')");
    echo "<script>location.href='users.php';</script>";
}
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM users WHERE id='$_GET[hapus]'");
    echo "<script>location.href='users.php';</script>";
}
?>
<div class="container">
  <h3 class="fw-bold mb-4"><i class="bi bi-person-lock text-primary me-2"></i>Manajemen Akun Pengguna</h3>
  <div class="card border-0 shadow-sm p-4 mb-4">
    <form method="POST" class="row g-3">
      <div class="col-md-4"><input type="text" name="username" class="form-control" placeholder="Username Baru" required></div>
      <div class="col-md-3"><input type="text" name="password" class="form-control" placeholder="Password" required></div>
      <div class="col-md-3">
        <select name="role" class="form-select" required>
          <option value="">-- Pilih Jabatan --</option>
          <option value="admin">Admin</option>
          <option value="dokter">Dokter</option>
          <option value="resepsionis">Resepsionis</option>
        </select>
      </div>
      <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-primary w-100">Buat Akun</button></div>
    </form>
  </div>
  <div class="card border-0 shadow-sm p-4">
    <table class="table table-bordered table-hover tabel-data">
      <thead class="table-primary"><tr><th>No</th><th>Username</th><th>Password</th><th>Jabatan (Role)</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php $no=1; $q=mysqli_query($conn, "SELECT * FROM users"); while($d=mysqli_fetch_array($q)): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><strong><?= $d['username']; ?></strong></td>
          <td><code><?= $d['password']; ?></code></td>
          <td><span class="badge bg-info text-dark text-uppercase"><?= $d['role']; ?></span></td>
          <td>
            <?php if($d['username'] != 'admin'): ?>
              <a href="users.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus akun ini?')">Hapus</a>
            <?php else: ?>
              <span class="text-muted small">Akun Utama</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include 'footer.php'; ?>