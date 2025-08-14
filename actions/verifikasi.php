<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php'; // koneksi ke beasiswa_db

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if (!empty($id)) {
        // Update status di database
        $sql = "UPDATE pendaftar SET status_ajuan = 'Terverifikasi' WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan'] = "Pendaftar berhasil diverifikasi.";
        } else {
            $_SESSION['pesan'] = "Gagal memverifikasi: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['pesan'] = "ID tidak valid.";
    }
}

header("Location: ../hasil_pendaftaran.php");
exit;
