<?php
session_start();
include_once 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$user' AND password=SHA1(MD5('$pass'))");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['status'] = "login";
        $_SESSION['user']   = $data['username'];
        $_SESSION['role']   = $data['role'];
        header("location:index.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portofolio - Imad Ezzat Fanany</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Font elegan balik lagi */
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;500&display=swap');
        
        body { 
            background-color: #FAFAFA !important; 
            font-family: 'Inter', sans-serif !important; 
            color: #2c2c2c !important;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand, .editorial-text {
            font-family: 'Playfair Display', serif !important;
            color: #111 !important;
        }
        
        /* Balikin garis tipis presisi */
        .elegant-border { border: 1px solid #dcdcdc !important; border-radius: 0 !important; background: transparent !important; box-shadow: none !important;}
        .elegant-border-bottom { border-bottom: 1px solid #dcdcdc !important; }
        .elegant-border-top { border-top: 1px solid #dcdcdc !important; }
        
        /* Tombol majalah klasik */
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
            font-weight: normal !important;
            box-shadow: none !important;
        }
        .elegant-btn:hover {
            background: #111 !important;
            color: #fff !important;
            transform: none !important;
        }
        
        /* Tabel & Form clean look */
        .table { --bs-table-bg: transparent !important; color: #2c2c2c !important; }
        .table th { font-family: 'Playfair Display', serif !important; font-weight: normal !important; font-style: italic !important; border-bottom: 2px solid #111 !important; text-transform: none; color: #111 !important;}
        .table td { border-bottom: 1px solid #eaeaea !important; vertical-align: middle !important; border-style: solid !important;}
        .form-control, .form-select { border-radius: 0 !important; border: 1px solid #ccc !important; background: transparent !important; color: #111 !important; box-shadow: none !important;}
        .form-control:focus, .form-select:focus { box-shadow: none !important; border-color: #111 !important; }
        .text-muted { color: #888 !important; }
        .bg-transparent { background-color: transparent !important; }
        
        /* Accordion clean */
        .accordion-button { color: #111 !important; background-color: transparent !important; box-shadow: none !important; border: none !important; border-radius: 0 !important; margin-bottom: 0; font-weight: normal !important;}
        .accordion-button:not(.collapsed) { background-color: transparent !important; color: #111 !important; transform: none; box-shadow: none !important; }
        .accordion-item { border: none !important; background: transparent !important; }
        .accordion-button::after { filter: invert(1); }
        .rounded-0 { border-radius: 0 !important; }
        
        /* Ilangin scrollbar */
        ::-webkit-scrollbar { display: none !important; }
        body { -ms-overflow-style: none !important; scrollbar-width: none !important; }
    </style>
</head>

<body class="d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card rounded-0 elegant-border bg-transparent shadow-none">
                    <div class="card-body p-5">
                        <h3 class="text-center editorial-text mb-4">Sign In</h3>
                        <?php if (isset($error)) echo "<div class='text-danger text-center small mb-3 fst-italic'>$error</div>"; ?>

                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label text-muted small text-uppercase" style="letter-spacing:1px;">Username</label>
                                <input type="text" name="username" class="form-control py-2" required>
                            </div>
                            <div class="mb-5">
                                <label class="form-label text-muted small text-uppercase" style="letter-spacing:1px;">Password</label>
                                <input type="password" name="password" class="form-control py-2" required>
                            </div>
                            <button type="submit" name="login" class="elegant-btn">Login</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="index.php" class="text-decoration-none small text-muted text-uppercase" style="letter-spacing:1px;">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>