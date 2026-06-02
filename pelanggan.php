<?php

// Menghubungkan file header
// Biasanya berisi navbar dan session login
include 'header.php';

?>

<style>
    /* Background halaman */
    body {
        background: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Card utama */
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

    /* Style tombol */
    .btn {
        border-radius: 8px;
        transition: 0.2s;
    }

    /* Efek hover tombol */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }
</style>

<!-- Container utama -->
<div class="container-fluid" style="padding:30px">

    <!-- Card data pelanggan -->
    <div class="card-box">

        <!-- Header card -->
        <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px">

            <!-- Judul halaman -->
            <h4 style="margin:0">

                Data Pelanggan

            </h4>

            <!-- Tombol tambah pelanggan -->
            <a href="pelanggan_tambah.php" class="btn btn-success btn-sm">

                <i class="fa-solid fa-circle-plus"></i>
                Tambah Pelanggan

            </a>

        </div>

        <!-- Tabel pelanggan -->
        <table id="tabel-pelanggan" class="table table-bordered table-hover text-center">

            <!-- Header tabel -->
            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>HP</th>
                    <th>Alamat</th>
                    <th width="15%">Opsi</th>

                </tr>

            </thead>

            <!-- Isi tabel -->
            <tbody>

                <?php

                // Menghubungkan database
                include '../koneksi.php';

                // Mengambil data pelanggan
                $data = mysqli_query(
                    $koneksi,
                    "select * from pelanggan"
                );

                // Nomor urut tabel
                $no = 1;

                // Perulangan data pelanggan
                while ($d = mysqli_fetch_array($data)) {

                    ?>

                    <tr>

                        <!-- Nomor -->
                        <td>

                            <?php echo $no++; ?>

                        </td>

                        <!-- Nama pelanggan -->
                        <td>

                            <?php
                            echo $d['pelanggan_nama'];
                            ?>

                        </td>

                        <!-- Nomor HP -->
                        <td>

                            <?php
                            echo $d['pelanggan_hp'];
                            ?>

                        </td>

                        <!-- Alamat -->
                        <td>

                            <?php
                            echo $d['pelanggan_alamat'];
                            ?>

                        </td>

                        <!-- Tombol aksi -->
                        <td>

                            <!-- Tombol edit -->
                            <a href="
                            pelanggan_edit.php?id=
                            <?php echo $d['pelanggan_id']; ?>
                            " class="btn btn-sm btn-info">

                                <i class="fa fa-edit"></i>

                            </a>

                            <!-- Tombol hapus -->
                            <a href="#" class="btn btn-sm btn-danger" data-toggle="modal"
                                data-target="#hapusModal<?php echo $d['pelanggan_id']; ?>">

                                <i class="fa fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                    <!-- Modal konfirmasi hapus -->
                    <div class="modal fade" id="hapusModal<?php echo $d['pelanggan_id']; ?>">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <!-- Header modal -->
                                <div class="modal-header">

                                    <h5 class="modal-title">
                                        apakah anda yakin ingin menghapus pelanggan <?php echo $d['pelanggan_nama']; ?> ?
                                    </h5>

                                    <button type="button" class="close" data-dismiss="modal">

                                        &times;

                                    </button>

                                </div>
                                <!-- Footer modal -->
                                <div class="modal-footer">

                                    <!-- Tombol batal -->
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">

                                        Batal

                                    </button>

                                    <!-- Tombol hapus -->
                                    <a href="pelanggan_hapus.php?id=<?php echo $d['pelanggan_id']; ?>"
                                        class="btn btn-danger">

                                        Ya, Hapus

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php

// Menghubungkan file footer
include 'footer.php';

?>