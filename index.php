<?php

// Menghubungkan file header
// Biasanya berisi navbar, session login, dan proteksi role
include 'header.php';

// Menghubungkan database
include '../koneksi.php';

?>

<style>
    /* Background halaman */
    body {
        background: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Box/card utama */
    .card-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    /* Link pembungkus card */
    .stat-link {
        text-decoration: none;
        color: white;
        display: block;
    }

    /* Card statistik */
    .stat-card {
        padding: 20px;
        border-radius: 12px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);

        /* Animasi */
        transition: all 0.25s ease;
    }

    /* Hover animasi */
    .stat-link:hover .stat-card {

        transform: translateY(-6px);

        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.18);

        cursor: pointer;
    }

    /* Icon statistik */
    .stat-icon {
        font-size: 35px;
        opacity: 0.8;
    }

    /* Angka statistik */
    .stat-number {
        font-size: 28px;
        font-weight: bold;
    }

    /* Warna card */
    .bg-blue {
        background: #3498db;
    }

    .bg-orange {
        background: #f39c12;
    }

    .bg-cyan {
        background: #1abc9c;
    }

    .bg-green {
        background: #2ecc71;
    }

    /* Style tabel */
    .table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    /* Header tabel */
    .table th {
        background: #2c3e50;
        color: white;
        text-align: center;
    }

    /* Badge status */
    .badge-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: white;
    }

    /* Warna badge status */
    .badge-proses {
        background: #f39c12;
    }

    .badge-cuci {
        background: #3498db;
    }

    .badge-selesai {
        background: #2ecc71;
    }
</style>

<!-- Container utama -->
<div class="container-fluid" style="padding:30px">

    <!-- Card ucapan selamat datang -->
    <div class="card-box text-center">

        <h3>
            Selamat Datang di <b>Laundry Cihuyyy</b>
        </h3>

    </div>

    <!-- Baris statistik -->
    <div class="row">

        <!-- Card jumlah pelanggan -->
        <div class="col-md-3">

            <div class="stat-card bg-blue">

                <div>

                    <div class="stat-number">

                        <?php

                        $pelanggan = mysqli_query(
                            $koneksi,
                            "select * from pelanggan"
                        );

                        echo mysqli_num_rows($pelanggan);

                        ?>

                    </div>

                    <div>Jumlah Pelanggan</div>

                </div>

                <div class="stat-icon">

                    <i class="glyphicon glyphicon-user"></i>

                </div>

            </div>

        </div>

        <!-- Card proses -->
        <div class="col-md-3">

            <a href="status.php?status=0" class="stat-link">

                <div class="stat-card bg-orange">

                    <div>

                        <div class="stat-number">

                            <?php

                            $proses = mysqli_query(
                                $koneksi,
                                "select * from transaksi 
                            where transaksi_status='0'"
                            );

                            echo mysqli_num_rows($proses);

                            ?>

                        </div>

                        <div>Cucian Diproses</div>

                    </div>

                    <div class="stat-icon">

                        <i class="glyphicon glyphicon-retweet"></i>

                    </div>

                </div>

            </a>

        </div>

        <!-- Card dicuci -->
        <div class="col-md-3">

            <a href="status.php?status=1" class="stat-link">

                <div class="stat-card bg-cyan">

                    <div>

                        <div class="stat-number">

                            <?php

                            $siap = mysqli_query(
                                $koneksi,
                                "select * from transaksi 
                            where transaksi_status='1'"
                            );

                            echo mysqli_num_rows($siap);

                            ?>

                        </div>

                        <div>Dicuci</div>

                    </div>

                    <div class="stat-icon">

                        <i class="glyphicon glyphicon-info-sign"></i>

                    </div>

                </div>

            </a>

        </div>

        <!-- Card selesai -->
        <div class="col-md-3">

            <a href="status.php?status=2" class="stat-link">

                <div class="stat-card bg-green">

                    <div>

                        <div class="stat-number">

                            <?php

                            $selesai = mysqli_query(
                                $koneksi,
                                "select * from transaksi 
                            where transaksi_status='2'"
                            );

                            echo mysqli_num_rows($selesai);

                            ?>

                        </div>

                        <div>Cucian Selesai</div>

                    </div>

                    <div class="stat-icon">

                        <i class="glyphicon glyphicon-ok-circle"></i>

                    </div>

                </div>

            </a>

        </div>

    </div>

    <!-- Card tabel transaksi -->
    <div class="card-box">

        <!-- Judul tabel -->
        <h4 style="margin-bottom:20px">

            Riwayat Transaksi Terakhir

        </h4>

        <!-- Tabel transaksi -->
        <table class="table table-bordered table-hover">

            <!-- Header tabel -->
            <tr>

                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Berat</th>
                <th>Selesai</th>
                <th>Harga</th>
                <th>Status</th>

            </tr>

            <?php

            // Mengambil data transaksi terbaru
            $data = mysqli_query(
                $koneksi,
                "select * from pelanggan,transaksi 
            where transaksi_pelanggan=pelanggan_id 
            order by transaksi_id desc limit 7"
            );

            // Nomor urut tabel
            $no = 1;

            // Perulangan data transaksi
            while ($d = mysqli_fetch_array($data)) {

                ?>

                <tr>

                    <!-- Nomor -->
                    <td><?php echo $no++; ?></td>

                    <!-- Invoice -->
                    <td>
                        INV-<?php echo $d['transaksi_id']; ?>
                    </td>

                    <!-- Tanggal transaksi -->
                    <td>
                        <?php echo $d['transaksi_tgl']; ?>
                    </td>

                    <!-- Nama pelanggan -->
                    <td>
                        <?php echo $d['pelanggan_nama']; ?>
                    </td>

                    <!-- Berat cucian -->
                    <td>
                        <?php echo $d['transaksi_berat']; ?> Kg
                    </td>

                    <!-- Tanggal selesai -->
                    <td>
                        <?php echo $d['transaksi_tgl_selesai']; ?>
                    </td>

                    <!-- Harga -->
                    <td>

                        Rp
                        <?php echo number_format($d['transaksi_harga']); ?>

                    </td>

                    <!-- Status transaksi -->
                    <td>

                        <?php

                        // Jika status = 0
                        if ($d['transaksi_status'] == "0") {

                            echo "
                            <span class='badge-status badge-proses'>
                            PROSES
                            </span>";

                        }

                        // Jika status = 1
                        else if ($d['transaksi_status'] == "1") {

                            echo "
                            <span class='badge-status badge-cuci'>
                            DICUCI
                            </span>";

                        }

                        // Jika status = 2
                        else if ($d['transaksi_status'] == "2") {

                            echo "
                            <span class='badge-status badge-selesai'>
                            SELESAI
                            </span>";

                        }

                        ?>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php

// Menghubungkan footer
include 'footer.php';

?>