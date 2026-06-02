<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = "SELECT * FROM admin 
WHERE username='$username' 
AND password='$password'";

$data = mysqli_query($koneksi, $query);

$cek = mysqli_num_rows($data);

if($cek > 0){

    $d = mysqli_fetch_assoc($data);

    $_SESSION['username'] = $d['username'];
    $_SESSION['status'] = "login";
    $_SESSION['role'] = $d['role'];

    if($d['role'] == "admin"){

        header("location:admin/index.php");
        exit;

    }elseif($d['role'] == "kasir"){

        header("location:kasir/index.php");
        exit;

    }elseif($d['role'] == "owner"){

        header("location:owner/index.php");
        exit;

    }

}else{

    header("location:index.php?pesan=gagal");
    exit;

}
?>