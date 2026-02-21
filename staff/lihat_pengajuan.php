<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$page_title = 'Lihat Pengajuan';
include '../includes/header.php';

// Filter berdasarkan status
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$search_query = isset($_GET['search']) ? clean_input($_GET['search']) : '';

$where_clause = "WHERE user_id = $user_id";

if ($filter_status != 'all') {
    $where_clause .= " AND status = '$filter_status'";
}

if ($search_query != '') {
    $where_clause .= " AND (nama_barang LIKE '%$search_query%' OR keterangan LIKE '%$search_query%')";
}

// Ambil semua pengajuan user
$sql = "SELECT p.*, 
        (SELECT nama_lengkap FROM users WHERE id = p.diproses_oleh) as admin_name
        FROM pengajuan p 
        $where_clause 
        ORDER BY p.tanggal_pengajuan DESC";
$result = $conn->query($sql);

// Hitung total per status
$sql_pending = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'pending'";
$sql_disetujui = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'disetujui'";
$sql_ditolak = "SELECT COUNT(*) as total FROM pengajuan WHERE user_id = $user_id AND status = 'ditolak'";

$count_pending = $conn->query($sql_pending)->fetch_assoc()['total'];
$count_disetujui = $conn->query($sql_disetujui)->fetch_assoc()['total'];
$count_ditolak = $conn->query($sql_ditolak)->fetch_assoc()['total'];
?>

<div class="header">
    <h1>Daftar Pengajuan Saya</h1>
    <a href="tambah_pengajuan.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Pengajuan</a>
</div>

<!-- Filter Status -->
<div class="filter-container">
    <a href="lihat_pengajuan.php?status=all" 
       class="filter-pill status-all <?php echo $filter_status == 'all' ? 'active' : ''; ?>">
        Semua <span class="count-badge"><?php echo ($count_pending + $count_disetujui + $count_ditolak); ?></span>
    </a>
    <a href="lihat_pengajuan.php?status=pending" 
       class="filter-pill status-pending <?php echo $filter_status == 'pending' ? 'active' : ''; ?>">
        Pending <span class="count-badge"><?php echo $count_pending; ?></span>
    </a>
    <a href="lihat_pengajuan.php?status=disetujui" 
       class="filter-pill status-disetujui <?php echo $filter_status == 'disetujui' ? 'active' : ''; ?>">
        Disetujui <span class="count-badge"><?php echo $count_disetujui; ?></span>
    </a>
    <a href="lihat_pengajuan.php?status=ditolak" 
       class="filter-pill status-ditolak <?php echo $filter_status == 'ditolak' ? 'active' : ''; ?>">
        Ditolak <span class="count-badge"><?php echo $count_ditolak; ?></span>
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Diproses Oleh</th>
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
                        <td><?php echo htmlspecialchars($row['jumlah']) . ' ' . htmlspecialchars($row['satuan']); ?></td>
                        <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
                        <td>
                            <span class="badge badge-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            if ($row['admin_name']) {
                                echo htmlspecialchars($row['admin_name']) . '<br>';
                                echo '<small class="text-muted">' . date('d/m/y H:i', strtotime($row['tanggal_diproses'])) . '</small>';
                            } else {
                                echo '<span class="text-muted">-</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="detail_pengajuan.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <a href="edit_pengajuan.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="#" 
                                       onclick="swalConfirm('Hapus Pengajuan', 'Yakin ingin menghapus pengajuan ini?', 'warning', 'Ya, Hapus!', () => window.location.href='hapus_pengajuan.php?id=<?php echo $row['id']; ?>')" 
                                       class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 2rem;">
                        <p style="color: #7f8c8d;">Tidak ada pengajuan ditemukan</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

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