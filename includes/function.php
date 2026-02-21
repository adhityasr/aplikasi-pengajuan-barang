<?php
/**
 * File berisi fungsi-fungsi helper untuk aplikasi
 */

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk format tanggal Indonesia
function formatTanggal($tanggal, $format = 'd/m/Y H:i') {
    return date($format, strtotime($tanggal));
}

// Fungsi untuk format tanggal Indonesia lengkap
function formatTanggalLengkap($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Fungsi untuk mendapatkan badge status
function getBadgeStatus($status) {
    $badges = array(
        'pending' => '<span class="badge badge-pending">Pending</span>',
        'disetujui' => '<span class="badge badge-disetujui">Disetujui</span>',
        'ditolak' => '<span class="badge badge-ditolak">Ditolak</span>'
    );
    
    return isset($badges[$status]) ? $badges[$status] : $status;
}

// Fungsi untuk validasi role
function checkRole($allowed_roles) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../auth/login.php");
        exit();
    }
}

// Fungsi untuk menampilkan alert/pesan
function showAlert($type, $message) {
    $alert_class = ($type == 'success') ? 'alert-success' : 'alert-error';
    return '<div class="alert ' . $alert_class . '">' . $message . '</div>';
}

// Fungsi untuk generate nomor pengajuan otomatis
function generateNoPengajuan() {
    global $conn;
    
    $tahun = date('Y');
    $bulan = date('m');
    
    // Ambil nomor terakhir
    $sql = "SELECT COUNT(*) as total FROM pengajuan 
            WHERE YEAR(tanggal_pengajuan) = $tahun 
            AND MONTH(tanggal_pengajuan) = $bulan";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    $nomor = $row['total'] + 1;
    $no_pengajuan = "PB/" . $tahun . $bulan . "/" . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    
    return $no_pengajuan;
}

// Fungsi untuk mendapatkan statistik
function getStatistik($user_id = null) {
    global $conn;
    
    $where = $user_id ? "WHERE user_id = $user_id" : "";
    
    $stats = array();
    $stats['total'] = $conn->query("SELECT COUNT(*) as total FROM pengajuan $where")->fetch_assoc()['total'];
    $stats['pending'] = $conn->query("SELECT COUNT(*) as total FROM pengajuan $where " . ($where ? "AND" : "WHERE") . " status = 'pending'")->fetch_assoc()['total'];
    $stats['disetujui'] = $conn->query("SELECT COUNT(*) as total FROM pengajuan $where " . ($where ? "AND" : "WHERE") . " status = 'disetujui'")->fetch_assoc()['total'];
    $stats['ditolak'] = $conn->query("SELECT COUNT(*) as total FROM pengajuan $where " . ($where ? "AND" : "WHERE") . " status = 'ditolak'")->fetch_assoc()['total'];
    
    return $stats;
}

// Fungsi untuk mendapatkan total nilai pengajuan
function getTotalNilaiPengajuan($user_id = null, $status = null) {
    global $conn;
    
    $where_conditions = array();
    
    if ($user_id) {
        $where_conditions[] = "user_id = $user_id";
    }
    
    if ($status) {
        $where_conditions[] = "status = '$status'";
    }
    
    $where = count($where_conditions) > 0 ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    $sql = "SELECT COALESCE(SUM(total_harga), 0) as total FROM pengajuan $where";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    return $row['total'];
}

// Fungsi untuk log aktivitas (opsional untuk pengembangan lebih lanjut)
function logActivity($user_id, $activity, $description = '') {
    global $conn;
    
    $activity = clean_input($activity);
    $description = clean_input($description);
    
    // Jika tabel log_aktivitas sudah dibuat
    // $sql = "INSERT INTO log_aktivitas (user_id, activity, description, created_at) 
    //         VALUES ($user_id, '$activity', '$description', NOW())";
    // $conn->query($sql);
    
    return true;
}

// Fungsi untuk cek apakah pengajuan bisa diedit
function canEditPengajuan($pengajuan_id, $user_id) {
    global $conn;
    
    $sql = "SELECT status FROM pengajuan WHERE id = $pengajuan_id AND user_id = $user_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['status'] == 'pending';
    }
    
    return false;
}

// Fungsi untuk sanitasi input array
function cleanArray($array) {
    $clean = array();
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            $clean[$key] = cleanArray($value);
        } else {
            $clean[$key] = clean_input($value);
        }
    }
    return $clean;
}

// Fungsi untuk redirect dengan pesan
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header("Location: $url");
    exit();
}

// Fungsi untuk menampilkan flash message
function showFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = isset($_SESSION['flash_type']) ? $_SESSION['flash_type'] : 'success';
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        return showAlert($type, $message);
    }
    return '';
}
?>