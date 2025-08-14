<?php
// config/koneksi.php

// Aktifkan error reporting untuk debugging (hapus di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi koneksi
$host     = "localhost";
$username = "root";
$password = "";
$database = "beasiswa_db";

// Koneksi ke database
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset biar aman untuk UTF-8
mysqli_set_charset($conn, "utf8mb4");
