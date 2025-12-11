<?php
session_start();
include 'koneksi.php';

// Cek status login
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

// Halaman ini hanya boleh diakses oleh non-admin untuk mengajukan,
// tapi admin bisa melihatnya juga (opsional). Kita batasi saja untuk user biasa.
if ($_SESSION['role'] === 'admin') {
    die("Halaman ini hanya untuk User mengajukan pinjaman. Admin silakan ke Index.");
}


// Hanya tampilkan form jika request method bukan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Form HTML untuk pengajuan
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Ajukan Pinjaman Gadai</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Ajukan Pinjaman Gadai</h2>
        <p>Anda mengajukan pinjaman sebagai: **<?php echo htmlspecialchars($_SESSION['username']); ?>**</p>
        <form method="POST">
            <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
            
            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan (Sesuai KTP)</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
            </div>
            
            <div class="form-group">
                <label for="deskripsi_barang">Deskripsi Barang Jaminan</label>
                <textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label for="pinjaman_diajukan">Jumlah Pinjaman yang Diajukan (Rp.)</label>
                <input type="number" class="form-control" id="pinjaman_diajukan" name="pinjaman_diajukan" required>
            </div>

            <div class="form-group">
                <label for="jatuh_tempo">Tanggal Jatuh Tempo</label>
                <input type="date" class="form-control" id="jatuh_tempo" name="jatuh_tempo" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// Logika Pengiriman Form (POST)
try {
    $stmt = $koneksi->prepare("INSERT INTO gadai 
        (user_id, nama_pelanggan, deskripsi_barang, pinjaman_diajukan, jatuh_tempo, status_pengajuan) 
        VALUES (?, ?, ?, ?, ?, 'Pending')");

    $user_id = $_SESSION['user_id']; 
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $deskripsi_barang = $_POST['deskripsi_barang'];
    $pinjaman_diajukan = $_POST['pinjaman_diajukan'];
    $jatuh_tempo = $_POST['jatuh_tempo'];
    
    // Tipe data: integer, string, string, string (dikonversi di DB), string, (otomatis Pending)
    $stmt->bind_param("issss", $user_id, $nama_pelanggan, $deskripsi_barang, $pinjaman_diajukan, $jatuh_tempo);
    
    if ($stmt->execute()) {
        echo "<script>alert('Pengajuan pinjaman berhasil dikirim. Menunggu persetujuan admin.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengajukan pinjaman: " . $stmt->error . "'); window.location='ajukan_pinjaman.php';</script>";
    }

    $stmt->close();
} catch (Exception $e) {
    echo "<script>alert('Terjadi kesalahan database: " . $e->getMessage() . "'); window.location='ajukan_pinjaman.php';</script>";
}
?>