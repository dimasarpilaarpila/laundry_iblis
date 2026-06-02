<!DOCTYPE html>
<html>

<head>

    <title>SISTEM INFORMASI FAMILY LAUNDRY</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

    <script type="text/javascript" src="../assets/js/jquery.js"></script>

    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

</head>

<body>

    <?php

    session_start();

    if ($_SESSION['status'] != "login") {

        header("location:../index.php?pesan=belum_login");

    }

    include '../koneksi.php';

    ?>

    <div class="container">

        <center>

            <h2>FAMILY LAUNDRY</h2>

        </center>

        <br>
        <br>

        <?php

        if (isset($_GET['dari']) && isset($_GET['sampai'])) {

            $dari = $_GET['dari'];
            $sampai = $_GET['sampai'];

            ?>

            <h4>

                Data Laporan Laundry dari
                <b><?php echo date('d-m-Y', strtotime($dari)); ?></b>
                sampai
                <b><?php echo date('d-m-Y', strtotime($sampai)); ?></b>

            </h4>

            <table class="table table-bordered table-striped">

                <tr>

                    <th width="1%">No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Berat (Kg)</th>
                    <th>Tgl. Selesai</th>
                    <th>Harga</th>
                    <th>Status</th>

                </tr>

                <?php

                $data = mysqli_query($koneksi, "

                    SELECT * FROM pelanggan, transaksi 

                    WHERE transaksi_pelanggan = pelanggan_id 

                    AND transaksi_status='2'

                    AND date(transaksi_tgl)
                    BETWEEN '$dari' AND '$sampai'

                    ORDER BY transaksi_id DESC

                ");

                $no = 1;

                while ($d = mysqli_fetch_array($data)) {

                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td>
                            INVOICE-<?php echo $d['transaksi_id']; ?>
                        </td>

                        <td>
                            <?php echo date('d-m-Y', strtotime($d['transaksi_tgl'])); ?>
                        </td>

                        <td>
                            <?php echo $d['pelanggan_nama']; ?>
                        </td>

                        <td>
                            <?php echo $d['transaksi_berat']; ?>
                        </td>

                        <td>
                            <?php echo date('d-m-Y', strtotime($d['transaksi_tgl_selesai'])); ?>
                        </td>

                        <td>
                            Rp.
                            <?php echo number_format($d['transaksi_harga']); ?>
                            ,-
                        </td>

                        <td>

                            <div class="label label-success">
                                SELESAI
                            </div>

                        </td>

                    </tr>

                <?php } ?>

            </table>

            <?php

            $total = mysqli_query($koneksi, "

                SELECT SUM(transaksi_harga) AS total_pendapatan

                FROM transaksi

                WHERE transaksi_status='2'

                AND date(transaksi_tgl)
                BETWEEN '$dari' AND '$sampai'

            ");

            $t = mysqli_fetch_assoc($total);

            ?>

            <br>

            <h4>

                Total Pendapatan :
                <b>
                    Rp. <?php echo number_format($t['total_pendapatan']); ?> ,-
                </b>

            </h4>

        <?php } ?>

    </div>

    <script type="text/javascript">

        window.print();

    </script>

</body>

</html>