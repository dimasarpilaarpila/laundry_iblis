<?php

session_start();
include '../koneksi.php';

// Ambil username admin yang sedang login
$username = $_SESSION['username'];

// Ambil password baru lalu encrypt md5
$password_baru = md5($_POST['password_baru']);

// Update password hanya untuk akun yang login
mysqli_query($koneksi, "
    UPDATE admin 
    SET password='$password_baru'
    WHERE username='$username'
");

// Kembali ke halaman ganti password
header("location:ganti_password.php?pesan=oke");

?>