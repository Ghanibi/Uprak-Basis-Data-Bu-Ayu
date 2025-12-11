<?php
session_start();
include 'koneksi.php';

// Cek Otorisasi: Hanya Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak. Hanya Admin yang dapat mengedit data.");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// 1. Ambil Data Lama
$data = null;
try {
    $stmt = $koneksi->prepare("SELECT * FROM gadai WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("Data tidak ditemukan.");
    }
    $stmt->close();
} catch (Exception $e) {
    die("Error mengambil data: " . $e->getMessage());
}

// 2. Logika Update Data (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $deskripsi_barang = $_POST['deskripsi_barang'];
    $pinjaman_diajukan = $_POST['pinjaman_diajukan'];
    $pinjaman_disetujui = $_POST['pinjaman_disetujui'];
    $jatuh_tempo = $_POST['jatuh_tempo'];
    $status_pengajuan = $_POST['status_pengajuan'];
    
    // Logika: Pastikan pinjaman_disetujui 0 jika statusnya Ditolak/Pending
    if ($status_pengajuan != 'Disetujui') {
        $pinjaman_disetujui = 0;
    }

    try {
        $sql = "UPDATE gadai SET 
                    nama_pelanggan = ?, 
                    deskripsi_barang = ?, 
                    pinjaman_diajukan = ?, 
                    pinjaman_disetujui = ?, 
                    jatuh_tempo = ?, 
                    status_pengajuan = ? 
                WHERE id = ?";
        
        $stmt = $koneksi->prepare($sql);
        // Tipe data: string, string, double, double, string, string, integer
        $stmt->bind_param("ssddssi", 
            $nama_pelanggan, 
            $deskripsi_barang, 
            $pinjaman_diajukan, 
            $pinjaman_disetujui, 
            $jatuh_tempo, 
            $status_pengajuan, 
            $id
        );
        
        if ($stmt->execute()) {
            echo "<script>alert('Data transaksi berhasil diperbarui.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data: " . $stmt->error . "'); window.location='edit_gadai.php?id=$id';</script>";
        }
        $stmt->close();
        $koneksi->close();
        exit;
    } catch (Exception $e) {
        echo "<script>alert('Terjadi kesalahan database: " . $e->getMessage() . "'); window.location='edit_gadai.php?id=$id';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Transaksi #<?php echo $data['id']; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Transaksi Gadai #<?php echo $data['id']; ?></h2>
        <p>Anda sedang mengedit data milik user ID: **<?php echo $data['user_id']; ?>**</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" 
                       value="<?php echo htmlspecialchars($data['nama_pelanggan']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="deskripsi_barang">Deskripsi Barang Jaminan</label>
                <textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" rows="3" required><?php echo htmlspecialchars($data['deskripsi_barang']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="pinjaman_diajukan">Jumlah Diajukan (Rp.)</label>
                <input type="number" step="0.01" class="form-control" id="pinjaman_diajukan" name="pinjaman_diajukan" 
                       value="<?php echo htmlspecialchars($data['pinjaman_diajukan']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="pinjaman_disetujui">Jumlah Disetujui (Rp.)</label>
                <input type="number" step="0.01" class="form-control" id="pinjaman_disetujui" name="pinjaman_disetujui" 
                       value="<?php echo htmlspecialchars($data['pinjaman_disetujui']); ?>">
                <small class="form-text text-muted">Hanya diisi jika Status Pengajuan = Disetujui.</small>
            </div>

            <div class="form-group">
                <label for="jatuh_tempo">Tanggal Jatuh Tempo</label>
                <input type="date" class="form-control" id="jatuh_tempo" name="jatuh_tempo" 
                       value="<?php echo htmlspecialchars($data['jatuh_tempo']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="status_pengajuan">Status Pengajuan</label>
                <select class="form-control" id="status_pengajuan" name="status_pengajuan" required>
                    <option value="Pending" <?php echo $data['status_pengajuan'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Disetujui" <?php echo $data['status_pengajuan'] == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="Ditolak" <?php echo $data['status_pengajuan'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>