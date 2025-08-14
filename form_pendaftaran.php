<?php
const IPK = 3.4;
?>
<!DOCTYPE html>
<html lang="id">

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Pendaftaran Beasiswa</title>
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
      <h3>Form Pendaftaran Beasiswa</h3>
      <form action="actions/proses_daftar.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required />
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required />
          </div>

          <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="hp" class="form-control" required pattern="[0-9]+" />
          </div>
          
          <div class="mb-3">
            <label>Semester</label>
              <select name="semester" class="form-control" required>
                <?php for ($i=1; $i<=8; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
              </select>
          </div>

          <div class="mb-3">
            <label>IPK</label>
            <input type="number" name="ipk" id="ipk" class="form-control" step="0.01" min="0" max="4" value="<?= IPK ?>" />
          </div>

          <div class="mb-3">
            <label>Jenis Beasiswa</label>
              <select name="beasiswa" class="form-control" id="jenisBeasiswa" required>
                <option value="">-- Pilih Beasiswa --</option>
                <?php
                  include __DIR__ . '/config/koneksi.php'; 
                  $result = mysqli_query($conn, "SELECT nama_beasiswa FROM beasiswa");
                  while($row = mysqli_fetch_assoc($result)){
                    echo '<option value="'.$row['nama_beasiswa'].'">'.$row['nama_beasiswa'].'</option>';
                  }
                ?>
              </select>
          </div>

          <div class="mb-3">
            <label>Upload Berkas</label>
            <input type="file" name="file_berkas" class="form-control" id="uploadBerkas" />
          </div>
          <button type="submit" class="btn btn-success" id="btnDaftar">Daftar</button>
        </form>
      </div>

    
      <!-- Script Bootstrap JS harus di atas script validasi -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <!-- Script validasi / custom JS -->
        <script src="/formbeasiswa/js/validasi.js"></script>

        <script>
            function validateForm() {
          let email = document.querySelector('[name="email"]').value;
          let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!regexEmail.test(email)) {
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'Format email tidak valid!'
            });
            return false;
          } 

          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Pendaftaran berhasil terkirim.',
            timer: 2000,
            showConfirmButton: false,
            willClose: () => {
              document.querySelector('form').submit();
            }
          });

          return false; // hentikan submit otomatis, tunggu Swal selesai
          }
        </script>
    </div>
  </body>
</html>
