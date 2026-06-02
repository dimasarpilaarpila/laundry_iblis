<?php include 'header.php'; ?>

<style>
    /* Mengatur tampilan body */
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

    /* Badge status transaksi */
    .badge-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        color: white;
    }

    /* Warna status proses */
    .badge-proses {
        background: #f39c12;
    }

    /* Warna status dicuci */
    .badge-cuci {
        background: #3498db;
    }

    /* Warna status selesai */
    .badge-selesai {
        background: #2ecc71;
    }

    /* Style tombol */
    .btn {
        border-radius: 8px;
        transition: 0.2s;
    }

    /* Efek hover tombol */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container-fluid" style="padding:30px">

    <!-- Card utama -->
    <div class="card-box">

        <!-- Header halaman -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <h4 style="margin:0">Data Transaksi Laundry</h4>

            <!-- Tombol tambah transaksi -->
            <a href="transaksi_tambah.php" class="btn btn-sm btn-primary">
                <i class="fa fa-plus"></i> Transaksi Baru
            </a>

        </div>

        <!-- Input search -->
        <div style="margin-bottom:15px">

            <input type="text" id="searchTransaksi" class="form-control" placeholder="Cari invoice / pelanggan...">

        </div>

        <!-- Tabel transaksi -->
        <table class="table table-bordered table-hover text-center">

            <!-- Header tabel -->
            <thead>

                <tr>

                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal Masuk</th>
                    <th>Pelanggan</th>
                    <th>Berat</th>
                    <th>Tgl. Selesai</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Opsi</th>

                </tr>

            </thead>

            <!-- Isi tabel -->
            <tbody>

                <?php

                // Menghubungkan ke database
                include '../koneksi.php';

                // Mengambil data transaksi dan pelanggan
                $data = mysqli_query(
                    $koneksi,
                    "select * from pelanggan,transaksi
             where transaksi_pelanggan=pelanggan_id
             order by transaksi_id desc"
                );

                // Nomor urut tabel
                $no = 1;

                // Menyimpan semua modal
                $modal = "";

                // Perulangan data transaksi
                while ($d = mysqli_fetch_array($data)) {

                    ?>

                    <tr>

                        <!-- Nomor -->
                        <td><?php echo $no++; ?></td>

                        <!-- Invoice -->
                        <td>
                            INVOICE-<?php echo $d['transaksi_id']; ?>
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

                        <!-- Harga transaksi -->
                        <td>
                            Rp <?php echo number_format($d['transaksi_harga']); ?>
                        </td>

                        <!-- Status transaksi -->
                        <td>

                            <?php

                            // Jika status = proses
                            if ($d['transaksi_status'] == "0") {

                                echo "
                        <span class='badge-status badge-proses'>
                            PROSES
                        </span>";

                            }

                            // Jika status = dicuci
                            else if ($d['transaksi_status'] == "1") {

                                echo "
                        <span class='badge-status badge-cuci'>
                            DICUCI
                        </span>";

                            }

                            // Jika status = selesai
                            else if ($d['transaksi_status'] == "2") {

                                echo "
                        <span class='badge-status badge-selesai'>
                            SELESAI
                        </span>";

                            }

                            ?>

                        </td>

                        <!-- Tombol aksi -->
                        <td>

                            <!-- Tombol invoice -->
                            <a href="transaksi_invoice.php?id=<?php echo $d['transaksi_id']; ?>" target="_blank"
                                class="btn btn-sm btn-warning">

                                <i class="fa fa-file-invoice"></i>

                            </a>

                            <!-- Tombol cetak struk -->
                            <a href="transaksi_struk.php?id=<?php echo $d['transaksi_id']; ?>" target="_blank"
                                class="btn btn-sm btn-success">

                                <i class="fa fa-receipt"></i>

                            </a>

                            <!-- Tombol edit -->
                            <a href="transaksi_edit.php?id=<?php echo $d['transaksi_id']; ?>" class="btn btn-sm btn-info">

                                <i class="fa fa-edit"></i>

                            </a>

                            <!-- Tombol hapus -->
                            <a href="#" class="btn btn-sm btn-danger" data-toggle="modal"
                                data-target="#hapusModal<?php echo $d['transaksi_id']; ?>">

                                <i class="fa fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                    <?php

                    // Menyimpan modal ke variabel
                    $modal .= '

            <div class="modal fade" id="hapusModal' . $d['transaksi_id'] . '">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title">
                                Konfirmasi Hapus
                            </h5>

                            <button type="button" class="close" data-dismiss="modal">

                                &times;

                            </button>

                        </div>

                        <div class="modal-body">

                            Yakin mau hapus transaksi

                            <b>
                                ' . $d['pelanggan_nama'] . '
                            </b>

                            atau INVOICE-

                            <b>
                                ' . $d['transaksi_id'] . '
                            </b> ?

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-dismiss="modal">

                                Batal

                            </button>

                            <a href="transaksi_hapus.php?id=' . $d['transaksi_id'] . '" class="btn btn-danger">

                                Ya, Hapus

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            ';

                } ?>

            </tbody>

        </table>

        <!-- Semua modal ditampilkan di luar tabel -->
        <?php echo $modal; ?>

        <script>

            $(document).ready(function () {

                // Search realtime tabel transaksi
                $("#searchTransaksi").on("keyup", function () {

                    var value = $(this).val().toLowerCase();

                    $("tbody tr").filter(function () {

                        $(this).toggle(
                            $(this).text().toLowerCase().indexOf(value) > -1
                        );

                    });

                });

            });

        </script>