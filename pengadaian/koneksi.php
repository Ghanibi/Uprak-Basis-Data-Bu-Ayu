<?php
// Konfigurasi Koneksi Database XAMPP
$host = "localhost";
$user = "root"; // Default user XAMPP
$pass = "";     // Default password XAMPP (kosong)
$db = "db_pengadaian"; // Nama database yang telah dibuat

// Buat Koneksi
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek Koneksi
if ($koneksi->connect_error) {
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// Set Timezone (opsional, tapi disarankan)
date_default_timezone_set('Asia/Jakarta');
?>