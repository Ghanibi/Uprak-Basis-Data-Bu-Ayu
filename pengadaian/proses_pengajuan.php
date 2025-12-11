<?php
session_start();
include 'koneksi.php';

// Cek Otorisasi: Hanya Admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak. Hanya Admin yang dapat memproses pengajuan.");
}

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// 1. Ambil Data Pengajuan
$data = null;
try {
    $stmt = $koneksi->prepare("SELECT * FROM gadai WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
    $stmt->close();
} catch (Exception $e) {
    die("Error mengambil data: " . $e->getMessage());
}

if (!$data) {
    die("Data pengajuan tidak ditemukan.");
}

// 2. Logika Pemrosesan (Setelah Form di Submit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status_pengajuan'];
    // Pinjaman disetujui hanya jika statusnya Disetujui
    $disetujui = $status === 'Disetujui' ? (float)$_POST['pinjaman_disetujui'] : 0.00;
    
    // Validasi sederhana
    if ($status === 'Disetujui' && $disetujui <= 0) {
        echo "<script>alert('Jumlah pinjaman yang disetujui harus lebih dari 0.'); window.location='proses_pengajuan.php?id=$id';</script>";
        exit;
    }
    
    // --- QUERY UPDATE YANG SANGAT FOKUS ---
    // Hanya mengupdate status_pengajuan dan pinjaman_disetujui
    try {
        $sql = "UPDATE gadai SET 
                    status_pengajuan = ?, 
                    pinjaman_disetujui = ? 
                WHERE id = ?";

        $stmt = $koneksi->prepare($sql);
        // Tipe data: string, double, integer
        $stmt->bind_param("sdi", $status, $disetujui, $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Pengajuan berhasil diproses/diperbarui dengan status: $status'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal memproses pengajuan: " . $stmt->error . "'); window.location='proses_pengajuan.php?id=$id';</script>";
        }
        $stmt->close();
    } catch (Exception $e) {
        echo "<script>alert('Terjadi kesalahan: " . $e->getMessage() . "'); window.location='proses_pengajuan.php?id=$id';</script>";
    }
    $koneksi->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Proses/Edit Status Pengajuan #<?php echo $data['id']; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2><?php echo $data['status_pengajuan'] == 'Pending' ? 'Proses Pengajuan' : 'Edit Status Transaksi'; ?> #<?php echo $data['id']; ?></h2>
        <a href="index.php" class="btn btn-secondary mb-3">Kembali ke Daftar</a>

        <div class="card mb-4">
            <div class="card-header">Detail Pengajuan (Data yang Dimasukkan User)</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">**Nama Pelanggan:** <?php echo htmlspecialchars($data['nama_pelanggan']); ?></li>
                <li class="list-group-item">**Barang Jaminan:** <?php echo htmlspecialchars($data['deskripsi_barang']); ?></li>
                <li class="list-group-item">**Pinjaman Diajukan:** Rp. <?php echo number_format($data['pinjaman_diajukan'], 0, ',', '.'); ?></li>
                <li class="list-group-item">**Jatuh Tempo:** <?php echo date('d-m-Y', strtotime($data['jatuh_tempo'])); ?></li>
            </ul>
        </div>

        <h4 class="mt-4">Keputusan Admin (Status & Jumlah Disetujui)</h4>
        <form method="POST">
            
            <div class="form-group">
                <label for="status_pengajuan">Status Keputusan</label>
                <select class="form-control" id="status_pengajuan" name="status_pengajuan" required onchange="toggleJumlahDisetujui(this.value)">
                    <option value="Pending" <?php echo $data['status_pengajuan'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Disetujui" <?php echo $data['status_pengajuan'] == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="Ditolak" <?php echo $data['status_pengajuan'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                </select>
            </div>

            <div class="form-group" id="jumlah_disetujui_group">
                <label for="pinjaman_disetujui">Jumlah Pinjaman yang Disetujui (Rp.)</label>
                <input type="number" step="0.01" class="form-control" id="pinjaman_disetujui" name="pinjaman_disetujui" 
                       value="<?php echo htmlspecialchars($data['pinjaman_disetujui'] > 0 ? $data['pinjaman_disetujui'] : $data['pinjaman_diajukan']); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var selectElement = document.getElementById('status_pengajuan');
            var disetujuiGroup = document.getElementById('jumlah_disetujui_group');
            
            // Fungsi untuk menampilkan/menyembunyikan input jumlah disetujui
            window.toggleJumlahDisetujui = function(status) {
                if (status === 'Disetujui') {
                    disetujuiGroup.style.display = 'block';
                    document.getElementById('pinjaman_disetujui').setAttribute('required', 'required');
                } else {
                    disetujuiGroup.style.display = 'none';
                    document.getElementById('pinjaman_disetujui').removeAttribute('required');
                }
            };

            // Panggil saat halaman dimuat
            toggleJumlahDisetujui(selectElement.value);
        });
    </script>
</body>
</html>