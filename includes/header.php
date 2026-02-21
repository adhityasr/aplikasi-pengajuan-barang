<?php
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil informasi user
$current_user = $_SESSION['nama_lengkap'];
$current_role = $_SESSION['role'];
$current_username = $_SESSION['username'];

// Get first letter for avatar
$avatar_letter = strtoupper(substr($current_user, 0, 1));

// Determine active page
$current_page = basename($_SERVER['PHP_SELF']);

// Calculate base path for assets more robustly
$script_name = strtolower($_SERVER['SCRIPT_NAME']);
$base_path = "";
if (stripos($script_name, '/admin/') !== false || stripos($script_name, '/staff/') !== false || stripos($script_name, '/auth/') !== false) {
    $base_path = "../";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Sistem Pengajuan Pembelian'; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2><i class="fas fa-box"></i> SPP</h2>
            <p>Sistem Pengajuan Pembelian</p>
        </div>
        
        <div class="sidebar-menu">
            <?php if ($current_role == 'admin'): ?>
                <a href="<?php echo $base_path; ?>admin/dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo $base_path; ?>admin/laporan.php" class="<?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            <?php else: ?>
                <a href="<?php echo $base_path; ?>staff/dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo $base_path; ?>staff/lihat_pengajuan.php" class="<?php echo ($current_page == 'lihat_pengajuan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> Lihat Pengajuan
                </a>
                <a href="<?php echo $base_path; ?>staff/tambah_pengajuan.php" class="<?php echo ($current_page == 'tambah_pengajuan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i> Tambah Pengajuan
                </a>
            <?php endif; ?>
            <a href="<?php echo $base_path; ?>auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <div class="sidebar-user">
            <p><?php echo htmlspecialchars($current_user); ?></p>
            <span><?php echo ucfirst($current_role); ?></span>
        </div>
    </div>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="hamburger" onclick="toggleSidebar()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <div class="navbar-search">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari data..." onkeyup="searchTable()">
        </div>
        
        <div class="navbar-actions">
            <div class="navbar-notification">
                <i class="fas fa-bell"></i>
                <span class="badge-dot"></span>
            </div>
            
            <div class="navbar-user">
                <div class="navbar-user-avatar"><?php echo $avatar_letter; ?></div>
                <div class="navbar-user-info">
                    <div class="navbar-user-name"><?php echo htmlspecialchars($current_user); ?></div>
                    <div class="navbar-user-role"><?php echo ucfirst($current_role); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">