<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: ../hasil_pendaftaran.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data
$sql = "SELECT * FROM pendaftar WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$editData = mysqli_fetch_assoc($result);

if (!$editData) {
    die("Data tidak ditemukan.");
}

// Proses Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']);
    $email     = trim($_POST['email']);
    $hp        = trim($_POST['hp']);
    $semester  = intval($_POST['semester']);
    $ipk       = floatval($_POST['ipk']);
    $beasiswa  = trim($_POST['beasiswa']);

    $updateSql = "UPDATE pendaftar 
                  SET nama=?, email=?, hp=?, semester=?, ipk=?, beasiswa=?
                  WHERE id=?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param($updateStmt, "sssidsi", $nama, $email, $hp, $semester, $ipk, $beasiswa, $id);

    if (mysqli_stmt_execute($updateStmt)) {
    echo "<!DOCTYPE html>
    <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Berhasil Update</title>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data berhasil diperbarui.',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href = '../hasil_pendaftaran.php';
                });
            </script>
        </body>
    </html>";
    exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Edit Pendaftaran</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../assets/style.css">

    </head>

    <body class="container mt-4">
        <h3>Edit Pendaftaran</h3>
        <form method="post" action="">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($editData['nama']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($editData['email']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="hp" value="<?= htmlspecialchars($editData['hp']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Semester</label>
                <input type="number" name="semester" value="<?= htmlspecialchars($editData['semester']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>IPK</label>
                <input type="text" name="ipk" value="<?= htmlspecialchars($editData['ipk']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Jenis Beasiswa</label>
                <input type="text" name="beasiswa" value="<?= htmlspecialchars($editData['beasiswa']) ?>" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="../hasil_pendaftaran.php" class="btn btn-secondary">Batal</a>
        </form>
    </body>
</html>
