<?php
session_start();
require_once '../config/database.php';
$page_title = 'Dashboard Staff';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Ambil statistik
$sql_total = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id";
$sql_pending = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'pending'";
$sql_disetujui = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'disetujui'";
$sql_ditolak = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'ditolak'";

$total = $conn->query($sql_total)->fetch_assoc()['total'];
$pending = $conn->query($sql_pending)->fetch_assoc()['total'];
$disetujui = $conn->query($sql_disetujui)->fetch_assoc()['total'];
$ditolak = $conn->query($sql_ditolak)->fetch_assoc()['total'];

// Ambil pengajuan terbaru
$sql = "SELECT * FROM pengajuan WHERE user_id = $user_id ORDER BY tanggal_pengajuan DESC LIMIT 10";
$result = $conn->query($sql);
?>

<div class="header">
    <h1>Dashboard Staff</h1>
    <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?php echo $total; ?></h3>
        <p>Total Pengajuan</p>
    </div>
    <div class="stat-card pending">
        <h3><?php echo $pending; ?></h3>
        <p>Pending</p>
    </div>
    <div class="stat-card approved">
        <h3><?php echo $disetujui; ?></h3>
        <p>Disetujui</p>
    </div>
    <div class="stat-card rejected">
        <h3><?php echo $ditolak; ?></h3>
        <p>Ditolak</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Pengajuan Terbaru</h2>
        <a href="tambah_pengajuan.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pengajuan</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_pengajuan'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo $row['jumlah'] . ' ' . htmlspecialchars($row['satuan']); ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <?php if ($row['status'] == 'pending'): ?>
                                    <a href="edit_pengajuan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="#" 
                                       onclick="swalConfirm('Hapus Pengajuan', 'Yakin ingin menghapus?', 'warning', 'Ya, Hapus!', () => window.location.href='hapus_pengajuan.php?id=<?php echo $row['id']; ?>')" 
                                       class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                                <a href="detail_pengajuan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada pengajuan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>