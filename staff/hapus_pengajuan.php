<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Hapus hanya jika status pending dan milik user yang login
$sql = "DELETE FROM pengajuan WHERE id = $id AND user_id = $user_id AND status = 'pending'";

if ($conn->query($sql)) {
    if ($conn->affected_rows > 0) {
        $_SESSION['message'] = "Pengajuan berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus pengajuan. Mungkin sudah tidak pending.";
    }
} else {
    $_SESSION['error'] = "Error: " . $conn->error;
}

header("Location: dashboard.php");
exit();
?>