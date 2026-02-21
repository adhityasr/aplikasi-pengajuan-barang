<?php
session_start();
require_once '../config/database.php';
$page_title = 'Dashboard Admin';
include '../includes/header.php';

// Ambil statistik
$sql_total = "SELECT COUNT(*) as total FROM pengajuan";
$sql_pending = "SELECT COUNT(*) as total FROM pengajuan WHERE status = 'pending'";
$sql_disetujui = "SELECT COUNT(*) as total FROM pengajuan WHERE status = 'disetujui'";
$sql_ditolak = "SELECT COUNT(*) as total FROM pengajuan WHERE status = 'ditolak'";
$total = $conn->query($sql_total)->fetch_assoc()['total'];
$pending = $conn->query($sql_pending)->fetch_assoc()['total'];
$disetujui = $conn->query($sql_disetujui)->fetch_assoc()['total'];
$ditolak = $conn->query($sql_ditolak)->fetch_assoc()['total'];

// Ambil semua pengajuan
$sql = "SELECT p.*, u.nama_lengkap
        FROM pengajuan p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.tanggal_pengajuan DESC";
$result = $conn->query($sql);
?>

<div class="header">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
</div>

<!-- Filter Status -->
<div class="filter-container">
    <a href="#" class="filter-pill status-all active" onclick="filterByStatus('all', this, event); return false;">
        Semua <span class="count-badge"><?php echo $total; ?></span>
    </a>
    <a href="#" class="filter-pill status-pending" onclick="filterByStatus('pending', this, event); return false;">
        Pending <span class="count-badge"><?php echo $pending; ?></span>
    </a>
    <a href="#" class="filter-pill status-disetujui" onclick="filterByStatus('disetujui', this, event); return false;">
        Disetujui <span class="count-badge"><?php echo $disetujui; ?></span>
    </a>
    <a href="#" class="filter-pill status-ditolak" onclick="filterByStatus('ditolak', this, event); return false;">
        Ditolak <span class="count-badge"><?php echo $ditolak; ?></span>
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3><?php echo $total; ?></h3>
        <p>Total Pengajuan</p>
    </div>
    <div class="stat-card pending">
        <h3><?php echo $pending; ?></h3>
        <p>Menunggu Persetujuan</p>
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
        <h2>Semua Pengajuan</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Staff</th>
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
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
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
                            <a href="#" 
                               onclick="swalConfirm('Konfirmasi', 'Setujui pengajuan ini?', 'question', 'Ya, Setujui', () => window.location.href='kelola_pengajuan.php?id=<?php echo $row['id']; ?>&aksi=setuju')"
                               class="btn btn-sm btn-success" title="Setuju"><i class="fas fa-check"></i></a>
                            <a href="#" 
                               onclick="swalConfirm('Konfirmasi', 'Tolak pengajuan ini?', 'warning', 'Ya, Tolak', () => window.location.href='kelola_pengajuan.php?id=<?php echo $row['id']; ?>&aksi=tolak')"
                               class="btn btn-sm btn-danger" title="Tolak"><i class="fas fa-times"></i></a>
                        <?php endif; ?>
                        <a href="detail_pengajuan.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center;">Belum ada pengajuan</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Flash Message with SweetAlert2 (Premium) -->
<?php if (isset($_SESSION['message'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?php echo addslashes($_SESSION['message']); ?>',
            timer: 3000,
            showConfirmButton: false,
            customClass: {
                popup: 'premium-swal'
            }
        });
    </script>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo addslashes($_SESSION['error']); ?>',
            customClass: {
                popup: 'premium-swal'
            }
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>