<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Beasiswa University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/style.css">
    <style>
      .logo-navbar {
        height: 60px;
        width: auto;
        margin-top: -5px;
        margin-bottom: -5px;
      }
    </style>
  </head>
  <body>
  <?php include __DIR__ . '/views/navbar.php'; ?>

    <div class="container mt-4">
      <h1>Selamat Datang di Beasiswa R University</h1>
          <p>Portal resmi pendaftaran beasiswa di Beasiswa R University.</p>
          <p>Gunakan menu di atas untuk mendaftar beasiswa atau melihat hasil pendaftaran Anda.</p>

      <h5>Jenis Beasiswa & Ketentuan</h2>
          <ul>
            <li><strong>Beasiswa Akademik:</strong> IPK minimal 3.0</li>
            <li><strong>Beasiswa Non-Akademik:</strong> IPK minimal 3.0</li>
          </ul>
          <p>Catatan: Beasiswa dapat diikuti oleh seluruh mahasiswa R University</p>
      <footer>
          <p>&copy; R University - Sistem Pendaftaran Beasiswa</p>
          </footer>
    </div>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
