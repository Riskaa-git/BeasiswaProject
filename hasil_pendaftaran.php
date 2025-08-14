<?php 
session_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/koneksi.php';

// Ambil data dari database
$sql = "SELECT * FROM pendaftar ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$pendaftaran = [];
  if ($result) {
      while ($row = mysqli_fetch_assoc($result)) {
            $pendaftaran[] = $row;
      }
  } else {
    die("Query error: " . mysqli_error($conn));
  }

?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hasil Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="assets/style.css">
  </head>

  <body>
    <?php include __DIR__ . '/views/navbar.php'; ?>
      <div class="container mt-4">
        <h3>Hasil Pendaftaran</h3>

        <?php if (!empty($pendaftaran)): ?>
          <div class ="container-fluid">
            <div class ="table-responsive-sm">
              <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Semester</th>
                    <th>IPK</th>
                    <th>Jenis Beasiswa</th>
                    <th>Berkas</th>
                    <th>Waktu Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php $no=1; ?>
                  <?php foreach ($pendaftaran as $data): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($data['nama']) ?></td>
                    <td><?= htmlspecialchars($data['email']) ?></td>
                    <td><?= htmlspecialchars($data['hp']) ?></td>
                    <td><?= $data['semester'] ?></td>
                    <td><?= $data['ipk'] ?></td>
                    <td><?= htmlspecialchars($data['beasiswa']) ?></td>
                    
                    <td>
                      <?php if (!empty($data['berkas'])): ?>
                        <a href="uploads/<?= htmlspecialchars($data['berkas']) ?>" target="_blank">Lihat Berkas</a>
                      <?php else: ?>
                        <span class="text-muted">Tidak ada berkas</span>
                      <?php endif; ?>
                    </td>
                    <td><?= $data['waktu_daftar'] ?></td>
                    <td><?= !empty($data['status_ajuan']) ? htmlspecialchars($data['status_ajuan']) : 'Belum Terverifikasi' ?></td>
                    
                    <td>
                      <div class="dropdown">
                          <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <ul class="dropdown-menu">
                              <li>
                                  <a class="dropdown-item" href="actions/edit.php?id=<?= urlencode($data['id']) ?>">Edit</a>
                              </li>
                              <li>
                                  <a class="dropdown-item text-danger" href="actions/delete.php?id=<?= urlencode($data['id']) ?>" onclick="return confirm('Yakin mau hapus?')">Delete</a>
                              </li>
                              <li>
                                  <a class="dropdown-item" href="actions/verifikasi.php?id=<?= urlencode($data['id']) ?>">Verifikasi</a>
                              </li>
                          </ul>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php else: ?>
          <p>Belum ada data pendaftaran.</p>
        <?php endif; ?>
      </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
