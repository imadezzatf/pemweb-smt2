<?php
include_once 'koneksi.php';

// Cek apakah user sudah login
$is_login = (isset($_SESSION['status']) && $_SESSION['status'] == "login");

// Eksekusi CRUD cuma boleh kalau udah login
if ($is_login) {
    if (isset($_POST['tambah_level'])) {
        $nama = $_POST['nama_level'];
        mysqli_query($conn, "INSERT INTO level (nama) VALUES ('$nama')");
        echo "<script>window.location='index.php?page=level';</script>";
    }

    if (isset($_POST['update_level'])) {
        $id_update = $_POST['id'];
        $nama_baru = $_POST['nama_level'];
        $update = mysqli_query($conn, "UPDATE level SET nama='$nama_baru' WHERE id='$id_update'");
        if ($update) {
            echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Mantap!',
        text: 'Data berhasil disimpan bray.',
        showConfirmButton: false,
        timer: 2000
    }).then(function() {
        window.location='index.php?page=studies';
    });
</script>";
        }
    }

    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM level WHERE id='$id'");
        echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Terhapus!',
        text: 'Data udah musnah dari database.',
        showConfirmButton: false,
        timer: 2000
    }).then(function() {
        window.location='index.php?page=studies';
    });
</script>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-5 elegant-border-bottom pb-3">
    <h3 class="mb-0">Data Level</h3>
    <?php if ($is_login): ?>
        <button class="elegant-btn" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah</button>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Nama Level</th>
                <?php if ($is_login): ?>
                    <th width="25%" class="text-end">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM level ORDER BY id ASC");
            while ($row = mysqli_fetch_array($query)) {
            ?>
                <tr>
                    <td class="text-muted"><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>

                    <?php if ($is_login): ?>
                        <td class="text-end">
                            <a href="index.php?page=level_edit&id=<?= $row['id']; ?>" class="text-dark me-3 text-decoration-none small text-uppercase">Edit</a>
                            <a href="index.php?page=level&hapus=<?= $row['id']; ?>" class="text-dark text-decoration-none small text-uppercase" onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah (Cuma buat yang login) -->
<?php if ($is_login): ?>
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="w-100">
                <div class="modal-content rounded-0 elegant-border">
                    <div class="modal-header border-0 pt-4 px-4">
                        <h5 class="modal-title editorial-text">Tambah Level</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <label class="form-label small text-uppercase text-muted" style="letter-spacing:1px;">Nama Level</label>
                        <input type="text" name="nama_level" class="form-control" required>
                    </div>
                    <div class="modal-footer border-0 pb-4 px-4 pt-0">
                        <button type="submit" name="tambah_level" class="elegant-btn w-100">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>