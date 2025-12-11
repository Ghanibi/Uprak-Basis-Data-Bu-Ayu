<?php
session_start();
include 'koneksi.php';

// Cek Otorisasi Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- FUNGSI MENGAMBIL DATA RINGKASAN ---

// 1. Total Pinjaman Disetujui Aktif (yang statusnya Disetujui)
$query_pinjaman = "SELECT SUM(pinjaman_disetujui) AS total_disetujui FROM gadai WHERE status_pengajuan = 'Disetujui'";
$result_pinjaman = $koneksi->query($query_pinjaman)->fetch_assoc();
$total_disetujui = $result_pinjaman['total_disetujui'] ?? 0;

// 2. Jumlah Pengajuan Pending
$query_pending = "SELECT COUNT(id) AS jumlah_pending FROM gadai WHERE status_pengajuan = 'Pending'";
$result_pending = $koneksi->query($query_pending)->fetch_assoc();
$jumlah_pending = $result_pending['jumlah_pending'] ?? 0;

// 3. Jumlah Pengajuan Jatuh Tempo (Lewat Batas)
$hari_ini = date('Y-m-d');
$query_tempo = "SELECT COUNT(id) AS jumlah_tempo FROM gadai WHERE status_pengajuan = 'Disetujui' AND jatuh_tempo < '$hari_ini'";
$result_tempo = $koneksi->query($query_tempo)->fetch_assoc();
$jumlah_tempo = $result_tempo['jumlah_tempo'] ?? 0;

// 4. Jumlah Total Pengguna Sistem (User)
$query_users = "SELECT COUNT(id) AS total_users FROM users WHERE role = 'user'";
$result_users = $koneksi->query($query_users)->fetch_assoc();
$total_users = $result_users['total_users'] ?? 0;

$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Pengadaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-ringkasan { height: 100%; border-left: 5px solid; }
        .card-primary { border-color: #0d6efd; }
        .card-warning { border-color: #ffc107; }
        .card-danger { border-color: #dc3545; }
        .card-success { border-color: #198754; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard_admin.php">Admin Panel Gadai</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><span class="nav-link text-white me-3">Halo, **<?php echo $_SESSION['username']; ?>**</span></li>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">📊 Dashboard Administrator</h2>
    <div class="row mb-5">
        <div class="col-md-3"><div class="card card-ringkasan card-primary shadow"><div class="card-body"><div class="text-primary fw-bold mb-1">TOTAL PINJAMAN DISETEJUI</div><div class="h5 mb-0 fw-bold">Rp <?php echo number_format($total_disetujui, 0, ',', '.'); ?></div></div></div></div>
        <div class="col-md-3"><div class="card card-ringkasan card-warning shadow"><div class="card-body"><div class="text-warning fw-bold mb-1">PENGAJUAN PENDING</div><div class="h5 mb-0 fw-bold"><?php echo number_format($jumlah_pending, 0); ?> Pengajuan</div></div></div></div>
        <div class="col-md-3"><div class="card card-ringkasan card-danger shadow"><div class="card-body"><div class="text-danger fw-bold mb-1">JATUH TEMPO (LEWAT)</div><div class="h5 mb-0 fw-bold"><?php echo number_format($jumlah_tempo, 0); ?> Transaksi</div></div></div></div>
        <div class="col-md-3"><div class="card card-ringkasan card-success shadow"><div class="card-body"><div class="text-success fw-bold mb-1">TOTAL PENGGUNA TERDAFTAR</div><div class="h5 mb-0 fw-bold"><?php echo number_format($total_users, 0); ?> Orang</div></div></div></div>
    </div>
    
    <h3>Aksi Cepat</h3>
    <div class="list-group">
        <a href="index.php" class="list-group-item list-group-item-action list-group-item-info">➡️ Lihat & Proses Semua Pengajuan</a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>