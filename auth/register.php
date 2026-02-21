<?php
session_start();
require_once '../config/database.php';

// Jika sudah login, redirect
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: ../$role/dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $role = clean_input($_POST['role']);
    
    // Validasi
    if (empty($username) || empty($password) || empty($password_confirm) || empty($nama_lengkap) || empty($role)) {
        $error = "Semua field harus diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $password_confirm) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (!in_array($role, ['admin', 'staff'])) {
        $error = "Role tidak valid!";
    } else {
        // Cek apakah username sudah ada
        $sql_check = "SELECT id FROM users WHERE username = '$username'";
        $result_check = $conn->query($sql_check);
        
        if ($result_check->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $sql_insert = "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$password_hash', '$nama_lengkap', '$role')";
            
            if ($conn->query($sql_insert)) {
                $success = "Registrasi berhasil! Silahkan login.";
                // Clear form
                $username = $nama_lengkap = $role = '';
            } else {
                $error = "Terjadi kesalahan: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Pengajuan Pembelian</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card" style="width: 550px;">
            <h2>Register</h2>
            <p class="subtitle">Buat akun Sistem Pengajuan Pembelian</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Username</label>
                        <input type="text" name="username" value="<?php echo isset($username) ? $username : ''; ?>" placeholder="username" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="<?php echo isset($nama_lengkap) ? $nama_lengkap : ''; ?>" placeholder="Nama lengkap" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password</label>
                        <input type="password" name="password" placeholder="••••••" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-shield-alt"></i> Konfirmasi</label>
                        <input type="password" name="password_confirm" placeholder="••••••" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-user-tag"></i> Pilih Role</label>
                    <select name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" <?php echo (isset($role) && $role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="staff" <?php echo (isset($role) && $role == 'staff') ? 'selected' : ''; ?>>Staff</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Daftar Sekarang <i class="fas fa-user-plus"></i></button>
            </form>
            
            <div class="auth-footer">
                Sudah punya akun? <a href="login.php">Login Sekarang</a>
            </div>
        </div>
    </div>
</body>
</html>
