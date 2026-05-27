<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Cari data level berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM level WHERE id='$id'");
$data  = mysqli_fetch_array($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan bray!</div>";
    exit;
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Data Level Pendidikan</h5>
    </div>
    <div class="card-body">
        <form action="index.php?page=level" method="POST">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">
            
            <div class="mb-3">
                <label class="form-label">Nama Level</label>
                <input type="text" name="nama_level" class="form-control" value="<?= $data['nama']; ?>" required>
            </div>
            
            <div class="text-end">
                <a href="index.php?page=level" class="btn btn-secondary btn-sm">Batal</a>
                <button type="submit" name="update_level" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
// Taruh logika update di sini biar simpel satu file
if (isset($_POST['update_level'])) {
    $id_update = $_POST['id'];
    $nama_baru = $_POST['nama_level'];
    
    $update = mysqli_query($conn, "UPDATE level SET nama='$nama_baru' WHERE id='$id_update'");
    
    if ($update) {
        echo "<script>alert('Data berhasil diubah!'); window.location='index.php?page=level';</script>";
    } else {
        echo "<script>alert('Gagal update bray!');</script>";
    }
}
?>