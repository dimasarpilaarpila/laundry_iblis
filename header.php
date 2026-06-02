<?php

// Memulai session
session_start();

// Menampilkan error PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mengecek apakah user sudah login
if ($_SESSION['status'] != "login") {

  header("location:../index.php?pesan=belum_login");
  exit;

}

// Mengecek apakah role adalah owner
if ($_SESSION['role'] != "owner") {

  header("location:../index.php");
  exit;

}

?>

<!DOCTYPE html>
<html>

<head>

  <title>SISTEM INFORMASI LAUNDRY CIHUYYY</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Bootstrap Datepicker -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-1.12.4.min.js"
    integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>

  <!-- Bootstrap JS -->
  <script src="../assets/js/bootstrap.min.js"></script>

  <style>
    /* Tampilan body */
    body {

      background: #f0f0f0;
      font-family: 'Segoe UI', sans-serif;

    }

    /* Navbar */
    .navbar {

      border-radius: 0;
      margin-bottom: 0;
      border: none;

    }

    /* Logo */
    .navbar-brand {

      font-size: 25px;
      font-weight: bold;
      padding-top: 22px;
      color: #f1f1f1 !important;

    }

    /* Menu navbar */
    .navbar-nav>li>a {

      padding-top: 22px;
      padding-bottom: 22px;
      font-size: 16px;

    }

    /* Hover menu */
    .navbar-nav>li>a:hover {

      background: #111 !important;
      transition: 0.3s;

    }

    /* Menu aktif */
    .navbar-inverse .navbar-nav>.active>a {

      background: #000 !important;

    }

    /* Tombol logout */
    .logout-btn {

      color: #ff5c5c !important;
      font-weight: bold;

    }

    .logout-btn:hover {

      color: white !important;
      background: #c0392b !important;

    }

    /* Username kanan */
    .navbar-text {

      padding-top: 8px;
      font-size: 16px;
      color: #ddd !important;

    }

    /* Tombol mobile */
    .navbar-toggle {

      margin-top: 18px;

    }
  </style>

</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-inverse">

    <div class="container-fluid">

      <!-- Header navbar -->
      <div class="navbar-header">

        <!-- Tombol mobile -->
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbarOwner">

          <span class="sr-only">Toggle navigation</span>

          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>

        </button>

        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
          LAUNDRY CIHUYYY
        </a>

      </div>

      <!-- Isi navbar -->
      <div class="collapse navbar-collapse" id="navbarOwner">

        <!-- Menu kiri -->
        <ul class="nav navbar-nav">

          <!-- Dashboard -->
          <li class="active">

            <a href="index.php">

              <i class="glyphicon glyphicon-home"></i>
              Dashboard

            </a>

          </li>

          <!-- Laporan -->
          <li>

            <a href="laporan.php">

              <i class="glyphicon glyphicon-list-alt"></i>
              Laporan

            </a>

          </li>

          <!-- Dropdown Pengaturan -->
          <li class="dropdown">

            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
              aria-expanded="false">

              <i class="glyphicon glyphicon-wrench"></i>
              Pengaturan
              <span class="caret"></span>

            </a>

            <!-- Isi dropdown -->
            <ul class="dropdown-menu">

              <!-- Menu Ganti Password -->
              <li>
                <a href="ganti_password.php">
                  <i class="glyphicon glyphicon-lock"></i>
                  Ganti Password
                </a>
              </li>

            </ul>

          </li>

          <!-- Logout -->
          <li>

            <a href="#" class="logout-btn" data-toggle="modal" data-target="#logoutModal">

              <i class="glyphicon glyphicon-log-out"></i>
              Logout

            </a>

          </li>

        </ul>

        <!-- Username kanan -->
        <ul class="nav navbar-nav navbar-right">

          <li>

            <p class="navbar-text">

              Halo,
              <b><?php echo $_SESSION['username']; ?></b> !

            </p>

          </li>

        </ul>

      </div>

    </div>

  </nav>

  <!-- Modal Logout -->
  <div class="modal fade" id="logoutModal" tabindex="-1">

    <div class="modal-dialog">

      <div class="modal-content">

        <!-- Header modal -->
        <div class="modal-header" style="background:#e74c3c;color:white;">

          <button type="button" class="close" data-dismiss="modal">

            &times;

          </button>

          <h4 class="modal-title">

            <i class="glyphicon glyphicon-warning-sign"></i>
            Konfirmasi Logout

          </h4>

        </div>

        <!-- Body modal -->
        <div class="modal-body text-center">

          <h4>
            Apakah Anda yakin ingin logout?
          </h4>

          <p>
            Anda akan keluar dari sistem Laundry Cihuyyy.
          </p>

        </div>

        <!-- Footer modal -->
        <div class="modal-footer">

          <!-- Tombol batal -->
          <button type="button" class="btn btn-default" data-dismiss="modal">

            Batal

          </button>

          <!-- Tombol logout -->
          <a href="logout.php" class="btn btn-danger">

            <i class="glyphicon glyphicon-log-out"></i>
            Logout

          </a>

        </div>

      </div>

    </div>

  </div>