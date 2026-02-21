<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: ../auth/login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_barang = clean_input($_POST['nama_barang']);
    $jumlah = clean_input($_POST['jumlah']);
    $satuan = clean_input($_POST['satuan']);
    $harga_satuan = clean_input($_POST['harga_satuan']);
    $keterangan = clean_input($_POST['keterangan']);
    $total_harga = $jumlah * $harga_satuan;
    
    $sql = "INSERT INTO pengajuan (user_id, nama_barang, jumlah, satuan, harga_satuan, total_harga, keterangan) 
            VALUES ($user_id, '$nama_barang', $jumlah, '$satuan', $harga_satuan, $total_harga, '$keterangan')";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Pengajuan berhasil ditambahkan!";
        header("Location: lihat_pengajuan.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

$page_title = 'Tambah Pengajuan';
include '../includes/header.php';
?>

<div class="header">
    <h1>Tambah Pengajuan Baru</h1>
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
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
        <h2>Form Pengajuan Barang</h2>
    </div>
    <div style="padding: 1.5rem;">
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Barang: <span class="required">*</span></label>
                <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah: <span class="required">*</span></label>
                    <input type="number" name="jumlah" min="1" placeholder="0" required>
                </div>
                
                <div class="form-group">
                    <label>Satuan: <span class="required">*</span></label>
                    <select name="satuan" required>
                        <option value="">Pilih Satuan</option>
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
                <input type="number" name="harga_satuan" min="0" step="0.01" placeholder="0" required>
            </div>
            
            <div class="form-group">
                <label>Keterangan:</label>
                <textarea name="keterangan" rows="4" placeholder="Tambahkan keterangan jika ada..."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengajuan</button>
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>