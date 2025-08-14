<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php'; // koneksi database beasiswa_db

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if (!empty($id)) {
        // Hapus data dari database
        $sql = "DELETE FROM pendaftar WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan'] = "Data berhasil dihapus.";
        } else {
            $_SESSION['pesan'] = "Gagal menghapus data: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['pesan'] = "ID tidak valid.";
    }
}

header("Location: ../hasil_pendaftaran.php");
exit;
