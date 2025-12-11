<?php
session_start();
include 'koneksi.php';

// Proteksi Role: Hanya Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak! Hanya Administrator yang dapat menambah data.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pelanggan = $koneksi->real_escape_string($_POST['nama_pelanggan']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi_barang']);
    $taksiran = (float)$_POST['nilai_taksiran'];
    $pinjaman = (float)$_POST['pinjaman_diberikan'];
    $tgl_gadai = $_POST['tanggal_gadai'];
    $tgl_tempo = $_POST['jatuh_tempo'];
    
    $sql = "INSERT INTO gadai (nama_pelanggan, deskripsi_barang, nilai_taksiran, pinjaman_diberikan, tanggal_gadai, jatuh_tempo) 
            VALUES (?, ?, ?, ?, ?, ?)";
            
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssidds", $pelanggan, $deskripsi, $taksiran, $pinjaman, $tgl_gadai, $tgl_tempo);

    if ($stmt->execute()) {
        header("Location: index.php"); 
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $koneksi->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi Gadai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">➕ Tambah Transaksi Gadai Baru</h2>
    <form method="POST" action="tambah_gadai.php">
        <div class="mb-3"><label for="nama_pelanggan" class="form-label">Nama Pelanggan</label><input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required></div>
        <div class="mb-3"><label for="deskripsi_barang" class="form-label">Deskripsi Barang Gadai</label><textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" rows="3" required></textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label for="nilai_taksiran" class="form-label">Nilai Taksiran (Rp)</label><input type="number" step="0.01" class="form-control" id="nilai_taksiran" name="nilai_taksiran" required></div>
            <div class="col-md-6 mb-3"><label for="pinjaman_diberikan" class="form-label">Pinjaman Diberikan (Rp)</label><input type="number" step="0.01" class="form-control" id="pinjaman_diberikan" name="pinjaman_diberikan" required></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label for="tanggal_gadai" class="form-label">Tanggal Gadai</label><input type="date" class="form-control" id="tanggal_gadai" name="tanggal_gadai" value="<?php echo date('Y-m-d'); ?>" required></div>
            <div class="col-md-6 mb-3"><label for="jatuh_tempo" class="form-label">Tanggal Jatuh Tempo</label><input type="date" class="form-control" id="jatuh_tempo" name="jatuh_tempo" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required></div>
        </div>
        <button type="submit" class="btn btn-success">Simpan Transaksi</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>