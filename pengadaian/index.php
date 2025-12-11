<?php
session_start();
include 'koneksi.php';

// Proteksi Login
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

$is_admin = $_SESSION['role'] === 'admin';
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// 1. Tentukan Query Berdasarkan Role
if ($is_admin) {
    // Admin melihat SEMUA pengajuan, JOIN untuk mengambil username dan NO_TELP
    $sql = "SELECT g.*, u.username, u.no_telp 
            FROM gadai g 
            JOIN users u ON g.user_id = u.id 
            ORDER BY g.status_pengajuan DESC, g.id DESC";
    $heading = "Data Seluruh Pengajuan Gadai (Admin View)";
} else {
    // User biasa hanya melihat pengajuan milik sendiri (JOIN tidak diperlukan jika no_telp tidak ditampilkan)
    $sql = "SELECT * FROM gadai WHERE user_id = ? ORDER BY id DESC";
    $heading = "Data Pengajuan Gadai Anda";
}

try {
    $stmt = $koneksi->prepare($sql);
    
    if (!$is_admin) {
        $stmt->bind_param("i", $user_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
} catch (Exception $e) {
    die("Error mengambil data: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?php echo $heading; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .badge-warning { background-color: #ffc107; color: #343a40; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-primary { background-color: #007bff; color: white; }
        .badge {
            display: inline-block;
            padding: .25em .4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2><?php echo $heading; ?></h2>
        <p>Halo, **<?php echo htmlspecialchars($username); ?>** (Role: <?php echo $is_admin ? 'Admin' : 'User'; ?>)</p>

        <?php if ($is_admin): ?>
            <a href="dashboard_admin.php" class="btn btn-info mb-3">Dashboard Admin</a>
        <?php else: ?>
            <a href="ajukan_pinjaman.php" class="btn btn-success mb-3">
                Ajukan Pinjaman Baru
            </a>
        <?php endif; ?>
        
        <a href="logout.php" class="btn btn-danger mb-3 float-right">Logout</a>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <?php if ($is_admin) echo "<th>Pengaju (No. Telp)</th>"; ?>
                    <th>Nama Pelanggan</th>
                    <th>Jaminan</th>
                    <th>Diajukan (Rp)</th>
                    <th>Status Pengajuan</th>
                    <th>Disetujui (Rp)</th>
                    <th>Jatuh Tempo</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <?php if ($is_admin) echo "<td>" . htmlspecialchars($row['username']) . " (<small>**" . htmlspecialchars($row['no_telp']) . "**</small>)</td>"; ?>
                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($row['deskripsi_barang']); ?></td>
                    <td><?php echo number_format($row['pinjaman_diajukan'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="badge 
                            <?php 
                                if ($row['status_pengajuan'] == 'Pending') echo 'badge-warning'; 
                                else if ($row['status_pengajuan'] == 'Disetujui') echo 'badge-success'; 
                                else echo 'badge-danger';
                            ?>">
                            <?php echo $row['status_pengajuan']; ?>
                        </span>
                    </td>
                    <td><?php echo number_format($row['pinjaman_disetujui'], 0, ',', '.'); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['jatuh_tempo'])); ?></td>
                    <td>
                        <?php 
                            if ($is_admin): 
                        ?>
                            <a href="proses_pengajuan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-<?php echo $row['status_pengajuan'] == 'Pending' ? 'primary' : 'warning'; ?>">
                                <?php echo $row['status_pengajuan'] == 'Pending' ? 'Proses' : 'Edit Status'; ?>
                            </a>
                            <a href="hapus_gadai.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php if ($result->num_rows === 0): ?>
            <div class="alert alert-info">Belum ada data pengajuan yang tersedia.</div>
        <?php endif; ?>
        
    </div>
</body>
</html>
<?php
$stmt->close();
$koneksi->close();
?>