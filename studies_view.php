<?php
include_once 'koneksi.php';

// Cek apakah user sudah login
$is_login = (isset($_SESSION['status']) && $_SESSION['status'] == "login");

// Eksekusi CRUD cuma boleh kalau udah login
if ($is_login) {
    if (isset($_POST['update_studies'])) {
        $id_update  = $_POST['id'];
        $idlevel   = $_POST['idlevel'];
        $nama       = addslashes($_POST['nama_sekolah']);
        $ket        = addslashes($_POST['keterangan']);
        $tahun      = addslashes($_POST['tahun_lulus']);

        $foto_baru  = $_FILES['foto']['name'];
        $tmp        = $_FILES['foto']['tmp_name'];

        if ($foto_baru != "") {
            $lama = mysqli_fetch_array(mysqli_query($conn, "SELECT foto_sekolah FROM studies WHERE id='$id_update'"));
            move_uploaded_file($tmp, "img/" . $foto_baru);
            $query = "UPDATE studies SET idlevel='$idlevel', nama='$nama', keterangan='$ket', tahun_lulus='$tahun', foto_sekolah='$foto_baru' WHERE id='$id_update'";
        } else {
            $query = "UPDATE studies SET idlevel='$idlevel', nama='$nama', keterangan='$ket', tahun_lulus='$tahun' WHERE id='$id_update'";
        }

        if (mysqli_query($conn, $query)) {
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
        } else {
            echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Gagal update bray!',
        showConfirmButton: false,
        timer: 2000
    });
</script>";
        }
    }
// Proses tambah data
    if (isset($_POST['tambah_studies'])) {
        $idlevel    = $_POST['idlevel'];
        $nama        = addslashes($_POST['nama_sekolah']);
        $ket         = addslashes($_POST['keterangan']);
        $tahun       = addslashes($_POST['tahun_lulus']);
        $foto        = $_FILES['foto']['name'];
        $tmp         = $_FILES['foto']['tmp_name'];
        $path        = "img/" . $foto;

        if (move_uploaded_file($tmp, $path)) {
            $query = "INSERT INTO studies (idlevel, nama, keterangan, tahun_lulus, foto_sekolah) 
                      VALUES ('$idlevel', '$nama', '$ket', '$tahun', '$foto')";
            mysqli_query($conn, $query);
            echo "<script>window.location='index.php?page=studies';</script>";
        }
    }
    
// Proses hapus data
    if (isset($_GET['hapus_study'])) {
        $id = $_GET['hapus_study'];
        $data = mysqli_fetch_array(mysqli_query($conn, "SELECT foto_sekolah FROM studies WHERE id='$id'"));
        if ($data['foto_sekolah'] != "") unlink("img/" . $data['foto_sekolah']);
        mysqli_query($conn, "DELETE FROM studies WHERE id='$id'");
        echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Mantap!',
        text: 'Data berhasil dihapus bray.',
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
    <h3 class="mb-0">Riwayat Studi</h3>
    <?php if ($is_login): ?>
        <button class="elegant-btn" data-bs-toggle="modal" data-bs-target="#modalStudy">Tambah</button>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th width="15%">Level</th>
                <th>Instansi</th>
                <th width="15%">Lulus</th>
                <!-- Aksi sekarang muncul buat semua orang -->
                <th width="20%" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT studies.*, level.nama AS nama_level 
                    FROM studies 
                    JOIN level ON studies.idlevel = level.id 
                    ORDER BY level.id ASC";
            $query = mysqli_query($conn, $sql);

            while ($d = mysqli_fetch_array($query)) {
            ?>
                <tr>
                    <td class="text-muted small text-uppercase" style="letter-spacing:1px;"><?= $d['nama_level']; ?></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="img/<?= $d['foto_sekolah']; ?>" class="elegant-border me-3" style="width: 40px; height: 40px; object-fit: cover;">
                            <?= $d['nama']; ?>
                        </div>
                    </td>
                    <td class="fw-light"><?= $d['tahun_lulus']; ?></td>

                    <td class="text-end">
                        <!-- Tombol Mata (Detail) bisa dilihat semua orang -->
                        <button class="btn btn-link text-dark p-0 me-3 text-decoration-none" data-bs-toggle="modal" data-bs-target="#detailStudies<?= $d['id']; ?>">
                            <i class="fa fa-eye"></i> Detail
                        </button>

                        <!-- Tombol Edit & Hapus Cuma Muncul Kalau Login -->
                        <?php if ($is_login): ?>
                            <a href="index.php?page=studies_edit&id=<?= $d['id']; ?>" class="text-dark me-3 text-decoration-none small text-uppercase">Edit</a>
                            <a href="javascript:void(0)"
                                onclick="konfirmasiHapus('index.php?page=studies&hapus_study=<?= $d['id']; ?>')"
                                class="text-dark text-decoration-none small text-uppercase">
                                Hapus 
                            </a> <?php endif; ?>
                    </td>
                </tr>

                <div class="modal fade" id="detailStudies<?= $d['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-0 elegant-border" style="background-color: #FAFAFA !important;">
                            <div class="modal-header border-0 pt-4 px-4 text-start">
                                <h5 class="modal-title editorial-text">Detail Riwayat</h5>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body px-4 pt-0 pb-4 text-center">
                                <img src="img/<?= $d['foto_sekolah']; ?>" class="elegant-border p-3 mb-4" style="width: 100%; height: 200px; object-fit: contain; background-color: #fff;">
                                <h4 class="editorial-text mb-2"><?= $d['nama']; ?></h4>
                                <p class="small text-muted text-uppercase mb-4" style="letter-spacing:1px;">Jenjang <?= $d['nama_level']; ?> &mdash; Lulus <?= $d['tahun_lulus']; ?></p>

                                <div class="text-start fw-light lh-lg border-top elegant-border-top pt-3">
                                    <?= nl2br($d['keterangan']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal Detail -->

            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah (Cuma buat yang login) -->
<?php if ($is_login): ?>
    <div class="modal fade" id="modalStudy" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" enctype="multipart/form-data" class="w-100">
                <div class="modal-content rounded-0 elegant-border">
                    <div class="modal-header border-0 pt-4 px-4">
                        <h5 class="modal-title editorial-text">Tambah Riwayat</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 py-2">
                        <div class="mb-3">
                            <label class="form-label small text-uppercase text-muted">Level</label>
                            <select name="idlevel" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <?php
                                $lv = mysqli_query($conn, "SELECT * FROM level");
                                while ($l = mysqli_fetch_array($lv)) {
                                    echo "<option value='" . $l['id'] . "'>" . $l['nama'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-uppercase text-muted">Instansi</label>
                            <input type="text" name="nama_sekolah" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-uppercase text-muted">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-uppercase text-muted">Tahun</label>
                                <input type="text" name="tahun_lulus" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-uppercase text-muted">Foto</label>
                                <input type="file" name="foto" class="form-control border-0 px-0" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4 px-4 pt-0">
                        <button type="submit" name="tambah_studies" class="elegant-btn w-100">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>