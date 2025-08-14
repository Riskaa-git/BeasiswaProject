<?php
session_start();

// koneksi database
require_once __DIR__ . '/../config/koneksi.php';

// Folder upload (naik satu folder dari actions ke uploads di root)
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

function respondError($msg) {
    echo '<p style="color:red;">Error: ' . htmlspecialchars($msg) . '</p>';
    echo '<p><a href="../form_pendaftaran.php">Kembali</a></p>';
    exit;
}

// Ambil data POST
$nama      = trim($_POST['nama']);
$email     = trim($_POST['email']);
$hp        = trim($_POST['hp']);
$semester  = intval($_POST['semester']);
$ipk       = floatval($_POST['ipk']);
$beasiswa  = trim($_POST['beasiswa']);

// Validasi data
if ($nama=='' || $email=='' || $hp=='' || $semester==0) {
    respondError('Data wajib belum lengkap');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respondError('Format email tidak valid');
}
if (!preg_match('/^\d+$/', $hp)) {
    respondError('Nomor HP harus berupa angka');
}
if ($semester < 1 || $semester > 8) {
    respondError('Semester tidak valid');
}
if ($ipk < 3) {
    respondError('IPK di bawah 3, tidak bisa melanjutkan pendaftaran');
}

// Upload file
$uploadedFileName = '';
if (isset($_FILES['file_berkas']) && $_FILES['file_berkas']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['file_berkas']['tmp_name'];
    $origName = basename($_FILES['file_berkas']['name']);
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    $allowed = ['pdf','jpg','jpeg','zip','png'];

    if (!in_array($ext, $allowed)) {
        respondError('Format berkas tidak diizinkan');
    }

    $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $origName);
    $dest = $uploadDir . $newName;

    if (!move_uploaded_file($tmpName, $dest)) {
        respondError('Gagal memindahkan berkas');
    }

    $uploadedFileName = $newName;

} else {
    respondError('Berkas harus diupload');
}

// Simpan ke database
$sql = "INSERT INTO pendaftar 
        (nama, email, hp, semester, ipk, beasiswa, berkas, status_ajuan) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'belum diverifikasi')";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Gagal mempersiapkan statement: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssidss",
    $nama, 
    $email, 
    $hp, 
    $semester, 
    $ipk, 
    $beasiswa, 
    $uploadedFileName
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../hasil_pendaftaran.php");
    exit;
} else {
    echo "Error saat insert data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
