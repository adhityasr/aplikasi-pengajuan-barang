<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$page_title = 'Laporan Pengajuan';
include '../includes/header.php';

// Filter
$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : date('Y-m-01');
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-d');
$status = isset($_GET['status']) ? $_GET['status'] : 'all';

$where_clause = "WHERE DATE(p.tanggal_pengajuan) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
if ($status != 'all') {
    $where_clause .= " AND p.status = '$status'";
}

$sql = "SELECT p.*, u.nama_lengkap 
        FROM pengajuan p 
        JOIN users u ON p.user_id = u.id 
        $where_clause 
        ORDER BY p.tanggal_pengajuan DESC";
$result = $conn->query($sql);

$total_semua = 0;
?>

<div class="header">
    <h1>Laporan Pengajuan</h1>
    <div class="actions">
        <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h2>Filter Laporan</h2>
    </div>
    <div style="padding: 1.5rem;">
        <form method="GET" action="" class="filter-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Awal:</label>
                    <input type="date" name="tanggal_awal" value="<?php echo $tanggal_awal; ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Akhir:</label>
                    <input type="date" name="tanggal_akhir" value="<?php echo $tanggal_akhir; ?>">
                </div>
                <div class="form-group">
                    <label>Status:</label>
                    <select name="status">
                        <option value="all" <?php echo $status == 'all' ? 'selected' : ''; ?>>Semua Status</option>
                        <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="disetujui" <?php echo $status == 'disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                        <option value="ditolak" <?php echo $status == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                    </select>
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                <a href="laporan.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Data Pengajuan</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Staff</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while ($row = $result->fetch_assoc()): 
                    $total_semua += $row['total_harga'];
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo $row['jumlah'] . ' ' . htmlspecialchars($row['satuan']); ?></td>
                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr style="background: #f8f9fa; font-weight: bold;">
                    <td colspan="5" style="text-align: right;">TOTAL KESELURUHAN:</td>
                    <td colspan="2">Rp <?php echo number_format($total_semua, 0, ',', '.'); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
@media print {
    .sidebar, .top-navbar, .filter-section, .actions, .filter-form, .btn {
        display: none !important;
    }
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>

<?php include '../includes/footer.php'; ?>