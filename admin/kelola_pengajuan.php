<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';
$admin_id = $_SESSION['user_id'];

if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Ambil status saat ini
$stmt_check = $conn->prepare("SELECT status FROM pengajuan WHERE id = ?");
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$current_row = $result_check->fetch_assoc();

if (!$current_row) {
    $_SESSION['error'] = "Pengajuan tidak ditemukan.";
    header("Location: dashboard.php");
    exit();
}

$current_status = $current_row['status'];

$status_baru = null;
$message = "";

switch ($aksi) {
    case 'setuju':
        if ($current_status !== 'pending' && $current_status !== 'ditolak') {
            $_SESSION['error'] = "Hanya pengajuan dengan status Menunggu atau Ditolak yang bisa disetujui.";
            header("Location: dashboard.php");
            exit();
        }
        $status_baru = 'disetujui';
        $message = "Pengajuan berhasil disetujui!";
        break;

    case 'tolak':
        if ($current_status !== 'pending') {
            $_SESSION['error'] = "Hanya pengajuan dengan status Menunggu yang bisa ditolak.";
            header("Location: dashboard.php");
            exit();
        }
        $status_baru = 'ditolak';
        $message = "Pengajuan berhasil ditolak!";
        break;

    case 'kembalikan':
        if ($current_status !== 'ditolak') {
            $_SESSION['error'] = "Hanya pengajuan yang ditolak yang bisa dikembalikan.";
            header("Location: dashboard.php");
            exit();
        }
        $status_baru = 'pending';
        $message = "Pengajuan dikembalikan ke status Menunggu — staff dapat mengedit & mengajukan ulang.";
        break;

    case 'batalkan':
        if ($current_status !== 'disetujui') {
            $_SESSION['error'] = "Hanya pengajuan yang disetujui yang bisa dibatalkan.";
            header("Location: dashboard.php");
            exit();
        }
        $status_baru = 'pending';
        $message = "Persetujuan dibatalkan — pengajuan kembali ke status Menunggu.";
        break;

    default:
        $_SESSION['error'] = "Aksi tidak valid.";
        header("Location: dashboard.php");
        exit();
}

// Update database
if ($status_baru === 'pending') {
    // Kosongkan diproses_oleh dan tanggal_diproses
    $sql = "UPDATE pengajuan 
            SET status = ?, 
                diproses_oleh = NULL, 
                tanggal_diproses = NULL 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status_baru, $id);
} else {
    // Setujui/tolak → isi diproses_oleh & tanggal_diproses
    $sql = "UPDATE pengajuan 
            SET status = ?, 
                diproses_oleh = ?, 
                tanggal_diproses = NOW() 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $status_baru, $admin_id, $id);
}

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = $message;
    } else {
        $_SESSION['error'] = "Tidak ada perubahan — mungkin data sudah diupdate sebelumnya.";
    }
} else {
    $_SESSION['error'] = "Error: " . $conn->error;
}

header("Location: dashboard.php");
exit();
?>