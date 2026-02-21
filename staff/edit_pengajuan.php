<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data pengajuan
$sql = "SELECT * FROM pengajuan WHERE id = $id AND user_id = $user_id AND status = 'pending'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$data = $result->fetch_assoc();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = clean_input($_POST['nama_barang']);
    $jumlah = clean_input($_POST['jumlah']);
    $satuan = clean_input($_POST['satuan']);
    $harga_satuan = clean_input($_POST['harga_satuan']);
    $keterangan = clean_input($_POST['keterangan']);
    $total_harga = $jumlah * $harga_satuan;
    
    $sql_update = "UPDATE pengajuan SET 
                   nama_barang = '$nama_barang',
                   jumlah = $jumlah,
                   satuan = '$satuan',
                   harga_satuan = $harga_satuan,
                   total_harga = $total_harga,
                   keterangan = '$keterangan'
                   WHERE id = $id AND user_id = $user_id";
    
    if ($conn->query($sql_update)) {
        $_SESSION['message'] = "Pengajuan berhasil diupdate!";
        header("Location: lihat_pengajuan.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

$page_title = 'Edit Pengajuan';
include '../includes/header.php';
?>

<div class="header">
    <h1>Edit Pengajuan</h1>
    <a href="lihat_pengajuan.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<?php if ($error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: '<?php echo addslashes($error); ?>'
        });
    </script>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Form Edit Pengajuan</h2>
    </div>
    <div style="padding: 1.5rem;">
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Barang: <span class="required">*</span></label>
                <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah: <span class="required">*</span></label>
                    <input type="number" name="jumlah" value="<?php echo $data['jumlah']; ?>" min="1" required>
                </div>
                
                <div class="form-group">
                    <label>Satuan: <span class="required">*</span></label>
                    <select name="satuan" required>
                        <option value="Unit" <?php if($data['satuan']=='Unit') echo 'selected'; ?>>Unit</option>
                        <option value="Pcs" <?php if($data['satuan']=='Pcs') echo 'selected'; ?>>Pcs</option>
                        <option value="Set" <?php if($data['satuan']=='Set') echo 'selected'; ?>>Set</option>
                        <option value="Box" <?php if($data['satuan']=='Box') echo 'selected'; ?>>Box</option>
                        <option value="Lusin" <?php if($data['satuan']=='Lusin') echo 'selected'; ?>>Lusin</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Harga Satuan (Rp): <span class="required">*</span></label>
                <input type="number" name="harga_satuan" value="<?php echo $data['harga_satuan']; ?>" min="0" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label>Keterangan:</label>
                <textarea name="keterangan" rows="4"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="lihat_pengajuan.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>