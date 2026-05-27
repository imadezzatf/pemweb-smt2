<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$query = mysqli_query($conn, "SELECT * FROM studies WHERE id='$id'");
$data  = mysqli_fetch_array($query);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Riwayat Pendidikan</h5>
    </div>
    <div class="card-body">
        <form action="index.php?page=studies" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <div class="mb-3">
                <label>Tingkatan</label>
                <select name="idlevel" class="form-select" required>
                    <?php
                    $lv = mysqli_query($conn, "SELECT * FROM level ");
                    while ($l = mysqli_fetch_array($lv)) {
                        $sel = ($l['id'] == $data['idlevel']) ? 'selected' : '';
                        echo "<option value='" . $l['id'] . "' $sel>" . $l['nama'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Sekolah</label>
                <input type="text" name="nama_sekolah" class="form-control" value="<?= $data['nama']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"><?= $data['keterangan']; ?></textarea>
            </div>

            <div class="mb-3">
                <label>Tahun Lulus</label>
                <!-- UBAH: type="number" jadi type="text" biar bisa diisi kata "Sekarang" -->
                <input type="text" name="tahun_lulus" class="form-control" value="<?= $data['tahun_lulus']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Foto Sekolah (Kosongkan jika tidak diganti)</label><br>
                <img src="img/<?= $data['foto_sekolah']; ?>" width="80" class="mb-2 rounded border"><br>
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="text-end">
                <a href="index.php?page=studies" class="btn btn-secondary btn-sm">Batal</a>
                <button type="submit" name="update_studies" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>