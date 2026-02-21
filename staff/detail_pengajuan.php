<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) die("ID tidak valid.");

$user_id = $_SESSION['user_id'];
$page_title = 'Detail Pengajuan';
include '../includes/header.php';

$sql = "
    SELECT 
        p.*,
        u.nama_lengkap AS pengaju_nama,
        a.nama_lengkap AS admin_nama
    FROM pengajuan p
    LEFT JOIN users u ON p.user_id = u.id
    LEFT JOIN users a ON p.diproses_oleh = a.id
    WHERE p.id = ? AND p.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$pengajuan = $result->fetch_assoc();

if (!$pengajuan) {
    echo "<div class='alert alert-error'>Pengajuan tidak ditemukan atau bukan milik Anda.</div>";
    include '../includes/footer.php';
    exit();
}
?>

<div class="header">
    <h1>Detail Pengajuan</h1>
    <a href="lihat_pengajuan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="form-row">
    <div class="card">
        <div class="card-header">
            <h2>Informasi Pengajuan</h2>
        </div>
        <div style="padding: 1.5rem;">
            <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 5px;">
                <span style="font-weight: 600; color: #7f8c8d;">ID Pengajuan:</span>
                <span>#<?= $pengajuan['id'] ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Tanggal:</span>
                <span><?= date('d/m/Y H:i', strtotime($pengajuan['tanggal_pengajuan'])) ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Status:</span>
                <div>
                    <span class="badge badge-<?= $pengajuan['status'] ?>">
                        <?= ucfirst($pengajuan['status']) ?>
                    </span>
                </div>
                
                <span style="font-weight: 600; color: #7f8c8d;">Keterangan:</span>
                <span><?= !empty($pengajuan['keterangan']) ? nl2br(htmlspecialchars($pengajuan['keterangan'])) : '-' ?></span>
            </div>

            <?php if ($pengajuan['diproses_oleh']): ?>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px;">
                    <span style="font-weight: 600; color: #7f8c8d;">Diproses oleh:</span>
                    <span><?= htmlspecialchars($pengajuan['admin_nama']) ?></span>
                    
                    <span style="font-weight: 600; color: #7f8c8d;">Tanggal Proses:</span>
                    <span><?= date('d/m/Y H:i', strtotime($pengajuan['tanggal_diproses'])) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Rincian Barang</h2>
        </div>
        <div style="padding: 1.5rem;">
            <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 5px;">
                <span style="font-weight: 600; color: #7f8c8d;">Nama Barang:</span>
                <span><?= htmlspecialchars($pengajuan['nama_barang']) ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Jumlah:</span>
                <span><?= $pengajuan['jumlah'] ?> <?= htmlspecialchars($pengajuan['satuan']) ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Harga Satuan:</span>
                <span>Rp <?= number_format($pengajuan['harga_satuan'], 0, ',', '.') ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Total Harga:</span>
                <span style="font-size: 1.2rem; font-weight: 700; color: #2c3e50;">Rp <?= number_format($pengajuan['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>
        
        <?php if ($pengajuan['status'] == 'pending'): ?>
            <div style="padding: 1.5rem; border-top: 1px solid #eee; display: flex; gap: 10px;">
                <a href="edit_pengajuan.php?id=<?= $pengajuan['id'] ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                <a href="#" 
                   onclick="swalConfirm('Hapus Pengajuan', 'Yakin ingin menghapus pengajuan ini?', 'warning', 'Ya, Hapus!', () => window.location.href='hapus_pengajuan.php?id=<?= $pengajuan['id'] ?>')" 
                   class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>