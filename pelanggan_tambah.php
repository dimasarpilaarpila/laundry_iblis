<?php

// Menghubungkan file header
// Biasanya berisi navbar dan session login
include 'header.php';

?>

<style>
    .btn-secondary {
        background: #6c757d;
        color: white;
        border: none;
    }

    .btn-secondary:hover {
        background: #5a6268;
        color: white;
    }
</style>

<!-- Container utama -->
<div class="container">

    <br />
    <br />
    <br />

    <!-- Membuat posisi form di tengah -->
    <div class="col-md-5 col-md-offset-3">

        <!-- Panel utama -->
        <div class="panel">

            <!-- Heading panel -->
            <div class="panel-heading">

                <h4>Tambah Pelanggan Baru</h4>

            </div>

            <!-- Isi panel -->
            <div class="panel-body">

                <!-- Form tambah pelanggan -->
                <form method="post" action="pelanggan_aksi.php">

                    <!-- Input nama -->
                    <div class="form-group">

                        <label>Nama</label>

                        <input type="text" class="form-control" name="nama" placeholder="Masukkan nama ..">

                    </div>

                    <!-- Input nomor HP -->
                    <div class="form-group">

                        <label>HP</label>

                        <input type="number" class="form-control" name="hp" placeholder="Masukkan no.hp ..">

                    </div>

                    <!-- Input alamat -->
                    <div class="form-group">

                        <label>Alamat</label>

                        <input type="text" class="form-control" name="alamat" placeholder="Masukkan alamat ..">

                    </div>

                    <br />

                    <!-- Tombol simpan -->
                    <input type="submit" class="btn btn-primary" value="Simpan">

                    <!-- Tombol kembali -->
                    <a href="pelanggan.php" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php

// Menghubungkan file footer
include 'footer.php';

?>