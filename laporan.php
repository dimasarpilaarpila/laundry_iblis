<?php include 'header.php'; ?>

<style>
    body {
        background: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }

    .card-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: #2c3e50;
        color: white;
        text-align: center;
    }

    .badge-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: white;
    }

    .badge-proses {
        background: #f39c12;
    }

    .badge-cuci {
        background: #3498db;
    }

    .badge-selesai {
        background: #2ecc71;
    }

    .btn {
        border-radius: 8px;
        transition: 0.2s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container-fluid" style="padding:30px">

    <div class="card-box">

        <h4 style="margin-bottom:20px">Filter Laporan</h4>

        <form action="laporan.php" method="get">

            <div class="row">

                <div class="col-md-4">
                    <label>Dari Tanggal</label>
                    <input type="text" name="tgl_dari" class="form-control tanggal" placeholder="Pilih tanggal awal">
                </div>

                <div class="col-md-4">
                    <label>Sampai Tanggal</label>
                    <input type="text" name="tgl_sampai" class="form-control tanggal" placeholder="Pilih tanggal akhir">
                </div>

                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <input type="submit" class="btn btn-primary form-control" value="Filter">
                </div>

            </div>

        </form>

    </div>

    <?php
    if (isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])) {

        $dari = $_GET['tgl_dari'];
        $sampai = $_GET['tgl_sampai'];

        ?>

        <div class="card-box">

            <h4 style="margin-bottom:20px">
                Data Laporan pelanggan yang sudah selesai dari
                <b><?php echo date('d-m-Y', strtotime($dari)); ?></b>
                sampai
                <b><?php echo date('d-m-Y', strtotime($sampai)); ?></b>
            </h4>

            <a target="_blank" href="cetak_print.php?dari=<?php echo $dari; ?>&sampai=<?php echo $sampai; ?>"
                class="btn btn-primary btn-sm">

                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <a target="_blank" href="cetak_pdf.php?dari=<?php echo $dari; ?>&sampai=<?php echo $sampai; ?>"
                class="btn btn-danger btn-sm">

                <i class="glyphicon glyphicon-file"></i> Cetak PDF
            </a>

            <br><br>

            <table class="table table-bordered table-hover text-center">

                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Berat</th>
                    <th>Tgl Selesai</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>

                <?php

                include '../koneksi.php';

                $data = mysqli_query($koneksi, "
SELECT * FROM pelanggan,transaksi
WHERE transaksi_pelanggan=pelanggan_id
AND transaksi_status='2'
AND date(transaksi_tgl) BETWEEN '$dari' AND '$sampai'
ORDER BY transaksi_id DESC
");

                $no = 1;

                while ($d = mysqli_fetch_array($data)) {
                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td>INVOICE-<?php echo $d['transaksi_id']; ?></td>

                        <td><?php echo date('d-m-Y', strtotime($d['transaksi_tgl'])); ?></td>

                        <td><?php echo $d['pelanggan_nama']; ?></td>

                        <td><?php echo $d['transaksi_berat']; ?> Kg</td>

                        <td><?php echo date('d-m-Y', strtotime($d['transaksi_tgl_selesai'])); ?></td>

                        <td>Rp <?php echo number_format($d['transaksi_harga']); ?></td>

                        <td>

                            <?php

                            if ($d['transaksi_status'] == "0") {
                                echo "<span class='badge-status badge-proses'>PROSES</span>";
                            } else if ($d['transaksi_status'] == "1") {
                                echo "<span class='badge-status badge-cuci'>DICUCI</span>";
                            } else if ($d['transaksi_status'] == "2") {
                                echo "<span class='badge-status badge-selesai'>SELESAI</span>";
                            }

                            ?>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    <?php } ?>

</div>

<?php include 'footer.php'; ?>