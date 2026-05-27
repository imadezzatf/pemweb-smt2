<div class="bg-transparent h-100">
    <?php
    include 'koneksi.php';
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';

    if ($page == 'home') {
        echo '
        <div class="card mb-3 bg-transparent border-0 shadow-none">
            <div class="row g-0 align-items-center h-100 py-3">
                <div class="col-md-5 text-center text-md-start mb-4 mb-md-0">
                    <img src="img/aku.jpg" class="img-fluid elegant-border p-2" alt="Foto Profil" style="max-width: 100%; aspect-ratio: 1/1; object-fit: cover;">
                </div>
                <div class="col-md-7 px-md-4">
                    <div class="card-body px-0">
                        <h2 class="mb-3">Imad Ezzat Fanany</h2>
                        <h6 class="text-uppercase mb-4" style="letter-spacing: 2px; font-size: 0.8rem; color: #666;">Informatics Engineering</h6>
                        <p class="lh-lg mb-0 card-text" style="font-size: 0.95rem; font-weight: 300;">Halo. Saya adalah mahasiswa STT Terpadu Nurul Fikri dengan fokus pada arsitektur web modern . Pendekatan saya menggabungkan kode yang bersih dengan pemecahan masalah yang efisien di bidang Full-Stack Web Development.</p>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($page == 'about') {
        echo '
        <h3 class="mb-5 elegant-border-bottom pb-3">About</h3>
        <div class="accordion accordion-flush" id="accordionAbout">
            <div class="accordion-item bg-transparent">
                <h2 class="accordion-header">
                    <button class="accordion-button bg-transparent px-0 editorial-text fs-5 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">Hobi & Minat</button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
                    <div class="accordion-body px-0 pt-0 pb-4 fw-light">Eksplorasi arsitektur perangkat lunak, literatur teknologi, dan Mendengar podcast.</div>
                </div>
            </div>
            <div class="accordion-item bg-transparent">
                <h2 class="accordion-header">
                    <button class="accordion-button bg-transparent px-0 editorial-text fs-5 shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">Menu Favorit</button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                    <div class="accordion-body px-0 pt-0 pb-4 fw-light">Mie Ayam & Vanilla Latte.</div>
                </div>
            </div>
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button bg-transparent px-0 editorial-text fs-5 shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">Pengalaman Organisasi</button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                    <div class="accordion-body px-0 pt-0 pb-4 fw-light">
                        <p class="mb-2">Presiden RI (2023-2024)</p>
                        <p class="mb-2">Ketua MBG (2024-2025)</p>
                        <p class="mb-0">Mentri Keagamaan (2025-2026)</p>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($page == 'contact') {
        echo '
<h3 class="mb-5 elegant-border-bottom pb-3">Contact</h3>
<div class="card-group">
    <div class="card bg-transparent elegant-border rounded-0 text-center p-4">
        <div class="card-body p-0">
            <i class="fa-brands fa-instagram fa-2x mb-3" style="color: #111;"></i>
            <h6 class="editorial-text">Instagram</h6>
            <p class="small text-muted mb-4 fw-light">Jepret bebas.</p>
            <a href="https://www.instagram.com/imadezzatf" target="_blank" rel="noopener noreferrer" class="elegant-btn w-100">Visit</a>
        </div>
    </div>
    <div class="card bg-transparent elegant-border rounded-0 text-center p-4" style="border-left: none !important; border-right: none !important;">
        <div class="card-body p-0">
            <i class="fa-brands fa-github fa-2x mb-3" style="color: #111;"></i>
            <h6 class="editorial-text">GitHub</h6>
            <p class="small text-muted mb-4 fw-light">Kode & proyek</p>
            <a href="https://github.com/imadezzatf" target="_blank" rel="noopener noreferrer" class="elegant-btn w-100">Explore</a>
        </div>
    </div>
    <div class="card bg-transparent elegant-border rounded-0 text-center p-4">
        <div class="card-body p-0">
            <i class="fa-brands fa-whatsapp fa-2x mb-3" style="color: #111;"></i>
            <h6 class="editorial-text">Inquiries</h6>
            <p class="small text-muted mb-4 fw-light">Kolaborasi & pesan santai</p>
            <a href="https://wa.me/6285775692380" target="_blank" rel="noopener noreferrer" class="elegant-btn w-100">Message</a>
        </div>
    </div>
</div>';
    } elseif ($page == 'level' || $page == 'studies') {
        // Bebas akses tanpa perlu login 
        if ($page == 'level') include 'level_view.php';
        elseif ($page == 'studies') include 'studies_view.php';
    } elseif ($page == 'level_edit' || $page == 'studies_edit') {
        //  Halaman Edit WAJIB Login 
        if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
            echo "<script>alert('Akses ditolak! Silahkan login untuk mengedit data.'); window.location='login.php';</script>";
            exit;
        }
        if ($page == 'level_edit') include 'level_edit.php';
        elseif ($page == 'studies_edit') include 'studies_edit.php';
    } else {
        echo "<div class='text-center py-5'><h1 class='editorial-text text-muted'>404</h1><p class='fw-light'>Halaman tidak ditemukan.</p></div>";
    }
    ?>
</div>