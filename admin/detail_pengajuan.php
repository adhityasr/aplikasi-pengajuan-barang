<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid.");

$page_title = "Detail Pengajuan #$id";
include '../includes/header.php';

$sql = "SELECT p.*, u.nama_lengkap as pengaju,
               a.nama_lengkap as admin_nama
        FROM pengajuan p
        JOIN users u ON p.user_id = u.id
        LEFT JOIN users a ON p.diproses_oleh = a.id
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) die("Pengajuan tidak ditemukan.");
?>

<div class="header">
    <h1><i class="fas fa-file-alt"></i> Detail Pengajuan #<?= $id ?></h1>
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="form-row">
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h2>Informasi Pengajuan</h2>
        </div>
        <div style="padding: 1.5rem;">
            <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
                <span style="font-weight: 600; color: #7f8c8d;">Diajukan oleh:</span>
                <span><?= htmlspecialchars($row['pengaju']) ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Tanggal Galat:</span>
                <span><?= date('d/m/Y H:i', strtotime($row['tanggal_pengajuan'])) ?></span>
                
                <span style="font-weight: 600; color: #7f8c8d;">Status:</span>
                <div>
                    <span class="badge badge-<?= $row['status'] ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </div>
                
                <span style="font-weight: 600; color: #7f8c8d;">Keterangan:</span>
                <span><?= !empty($row['keterangan']) ? nl2br(htmlspecialchars($row['keterangan'])) : '-' ?></span>
            </div>

            <?php if ($row['admin_nama']): ?>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px;">
                    <span style="font-weight: 600; color: #7f8c8d;">Diproses oleh:</span>
                    <span><?= htmlspecialchars($row['admin_nama']) ?></span>
                    
                    <span style="font-weight: 600; color: #7f8c8d;">Tanggal Proses:</span>
                    <span><?= date('d/m/Y H:i', strtotime($row['tanggal_diproses'])) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Daftar Barang -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h2>Barang yang Diajukan</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= $row['jumlah'] ?> <?= htmlspecialchars($row['satuan']) ?></td>
                    <td>Rp <?= number_format($row['harga_satuan'], 0, ',', '.') ?></td>
                    <td><strong>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php if ($row['status'] === 'pending'): ?>
<div class="card" style="padding: 1.5rem; text-align: center;">
    <h3 style="margin-bottom: 1rem; color: #2c3e50;">Aksi Persetujuan</h3>
    <div style="display: flex; gap: 10px; justify-content: center;">
        <a href="#"
           onclick="swalConfirm('Konfirmasi', 'Setujui pengajuan ini?', 'question', 'Ya, Setujui', () => window.location.href='kelola_pengajuan.php?id=<?= $id ?>&aksi=setuju')"
           class="btn btn-success"><i class="fas fa-check"></i> Setujui Pengajuan</a>
        <a href="#"
           onclick="swalConfirm('Konfirmasi', 'Tolak pengajuan ini?', 'warning', 'Ya, Tolak', () => window.location.href='kelola_pengajuan.php?id=<?= $id ?>&aksi=tolak')"
           class="btn btn-danger"><i class="fas fa-times"></i> Tolak Pengajuan</a>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>