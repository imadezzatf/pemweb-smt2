<?php 
session_start();
session_destroy(); // Hapus session
// Arahkan ke index.php (Halaman Home), bukan login.php
header("location:index.php"); 
?>