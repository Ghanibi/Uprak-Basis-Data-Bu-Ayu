<?php
include 'koneksi.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $koneksi->real_escape_string($_POST['username']);
    $password_raw = $_POST['password']; 
    $no_telp = $koneksi->real_escape_string($_POST['no_telp']); // Ambil input No. Telp
    
    if (empty($username) || empty($password_raw) || empty($no_telp)) {
        $error = "Semua field (Username, Password, dan No. Telp) tidak boleh kosong!";
    } else {
        $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT); 
        $role = 'user'; 

        // Cek username
        $check_sql = "SELECT username FROM users WHERE username = ?";
        $check_stmt = $koneksi->prepare($check_sql);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Username sudah digunakan. Silakan pilih username lain.";
        } else {
            // Registrasi (INSERT) - Sekarang menyertakan no_telp
            $insert_sql = "INSERT INTO users (username, no_telp, password, role) VALUES (?, ?, ?, ?)";
            $insert_stmt = $koneksi->prepare($insert_sql);
            // Binding parameter baru
            $insert_stmt->bind_param("ssss", $username, $no_telp, $password_hashed, $role); 

            if ($insert_stmt->execute()) {
                $success = "Registrasi berhasil! Anda sekarang dapat <a href='login.php'>Login</a>.";
            } else {
                $error = "Registrasi gagal (Database Error): " . $insert_stmt->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .register-container { max-width: 450px; margin-top: 50px; padding: 35px; background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
    </style>
</head>
<body>
<div class="container">
    <div class="register-container mx-auto">
        <h3 class="text-center mb-4">✍️ Registrasi Akun Pengadaian</h3>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <form method="POST" action="register.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username Baru</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="mb-3">
                <label for="no_telp" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control" id="no_telp" name="no_telp" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Daftar</button>
        </form>
        <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>
</body>
</html>