<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portofolio - Imad Ezzat Fanany</title>
    <!-- Bootstrap Asli (Bukan Tema Ungu) -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/lux/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- SweetAlert2 CDN -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;500&display=swap');

        body {
            background-color: #FAFAFA !important;
            font-family: 'Inter', sans-serif !important;
            color: #2c2c2c !important;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .editorial-text {
            font-family: 'Playfair Display', serif !important;
            color: #111 !important;
        }

        .elegant-border {
            border: 1px solid #dcdcdc !important;
        }

        .elegant-border-bottom {
            border-bottom: 1px solid #dcdcdc !important;
        }

        .elegant-border-top {
            border-top: 1px solid #dcdcdc !important;
        }

        .elegant-btn {
            background: transparent !important;
            border: 1px solid #111 !important;
            color: #111 !important;
            border-radius: 0 !important;
            text-transform: uppercase !important;
            font-size: 0.75rem !important;
            letter-spacing: 1px !important;
            padding: 8px 16px !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
            display: inline-block !important;
        }

        .elegant-btn:hover {
            background: #111 !important;
            color: #fff !important;
        }

        .table {
            --bs-table-bg: transparent !important;
            color: #2c2c2c !important;
        }

        .table th {
            font-family: 'Playfair Display', serif !important;
            font-weight: normal !important;
            font-style: italic !important;
            border-bottom: 2px solid #111 !important;
        }

        .table td {
            border-bottom: 1px solid #eaeaea !important;
            vertical-align: middle !important;
        }

        .form-control,
        .form-select {
            border-radius: 0 !important;
            border: 1px solid #ccc !important;
            background: transparent !important;
            color: #111 !important;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none !important;
            border-color: #111 !important;
        }

        .text-muted {
            color: #888 !important;
        }

        .bg-transparent {
            background-color: transparent !important;
        }

        .accordion-button {
            color: #111 !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        .accordion-button::after {
            filter: invert(1);
        }


        ::-webkit-scrollbar {
            display: none !important;
        }

        body {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12"><?php include 'header.php'; ?></div>
        </div>
        <div class="row mb-4">
            <div class="col-12"><?php include 'menu.php'; ?></div>
        </div>
        <div class="row mb-5">
            <div class="col-md-3 mb-4 mb-md-0"><?php include 'sidebar.php'; ?></div>
            <div class="col-md-9"><?php include 'main.php'; ?></div>
        </div>
        <div class="row">
            <div class="col-12"><?php include 'footer.php'; ?></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function konfirmasiHapus(urlDirektori) {
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang udah ilang nggak bisa balik lagi bray!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#111',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                border: '1px solid #111',
                customClass: {
                    popup: 'rounded-0', // Biar tetep kotak elegan
                    confirmButton: 'elegant-btn', // Pake style tombol lu
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kalau user klik 'Ya', arahin ke link hapusnya
                    window.location.href = urlDirektori;
                }
            })
        }
    </script>
</body>

</html>