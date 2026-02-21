<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_POST) {
    $keterangan = trim($_POST['keterangan'] ?? '');
    $nama_barang = clean_input($_POST['nama_barang']);
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    $satuan = clean_input($_POST['satuan']);
    $harga_satuan = (float)($_POST['harga_satuan'] ?? 0);
    $total_harga = $jumlah * $harga_satuan;

    if (empty($nama_barang) || $jumlah <= 0) {
        $error = "Nama barang dan jumlah harus diisi dengan benar.";
    } else {
        $sql = "INSERT INTO pengajuan (user_id, nama_barang, jumlah, satuan, harga_satuan, total_harga, keterangan, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'disetujui')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isiddds", $_SESSION['user_id'], $nama_barang, $jumlah, $satuan, $harga_satuan, $total_harga, $keterangan);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Pengajuan (Instan) berhasil ditambahkan!";
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Gagal menyimpan data: " . $conn->error;
        }
    }
}

$page_title = 'Tambah Pengajuan';
include '../includes/header.php';
?>

<div class="header">
    <h1><i class="fas fa-plus-circle"></i> Tambah Pengajuan (Admin)</h1>
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Form Pengajuan Instan</h2>
    </div>
    <div style="padding: 1.5rem;">
        <form method="POST">
            <div class="form-group">
                <label>Nama Barang: <span class="required">*</span></label>
                <input type="text" name="nama_barang" placeholder="Nama barang" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah: <span class="required">*</span></label>
                    <input type="number" name="jumlah" placeholder="0" min="1" required>
                </div>
                <div class="form-group">
                    <label>Satuan: <span class="required">*</span></label>
                    <select name="satuan" required>
                        <option value="Unit">Unit</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Set">Set</option>
                        <option value="Box">Box</option>
                        <option value="Lusin">Lusin</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Harga Satuan (Rp): <span class="required">*</span></label>
                <input type="number" name="harga_satuan" step="0.01" placeholder="0" required>
            </div>

            <div class="form-group">
                <label>Keterangan Tambahan:</label>
                <textarea name="keterangan" placeholder="Catatan..." rows="3"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Simpan Pengajuan</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>