<?php 

// Menghubungkan file header
include 'header.php'; 

?>

<!-- Container utama -->
<div class="container">

    <br/>
    <br/>
    <br/>

    <!-- Membuat panel di tengah -->
    <div class="col-md-5 col-md-offset-3">

        <!-- Panel utama -->
        <div class="panel">

            <!-- Heading panel -->
            <div class="panel-heading">

                <h4>Pengaturan Harga Laundry</h4>

            </div>

            <!-- Isi panel -->
            <div class="panel-body">

                <?php

                // Menghubungkan database
                include '../koneksi.php';

                // Mengambil data harga per kilo dari tabel harga
                $data = mysqli_query(
                    $koneksi,
                    "select harga_per_kilo from harga"
                );

                // Perulangan data harga
                while($d = mysqli_fetch_array($data)){

                ?>

                    <!-- Form update harga -->
                    <form method="post" action="harga_update.php">

                    <?php

                    // Mengecek apakah update berhasil
                    if(isset($_GET['pesan'])){

                        // Jika pesan berhasil
                        if($_GET['pesan'] == "berhasil"){

                            echo "
                            <div class='alert alert-info'>
                                Berhasil Update
                            </div>";

                        }

                    }

                    ?>

                        <!-- Input harga per kilo -->
                        <div class="form-group">

                            <label>Harga per kilo</label>

                            <input 
                                type="number" 
                                class="form-control" 
                                name="harga" 
                                value="<?php echo $d['harga_per_kilo']; ?>"
                            >

                        </div>

                        <br/>

                        <!-- Tombol ubah harga -->
                        <input 
                            type="submit" 
                            class="btn btn-primary" 
                            value="Ubah Harga"
                        >

                    </form>

                <?php

                }

                ?>

            </div>

        </div>

    </div>

</div>

<?php 

// Menghubungkan file footer
include 'footer.php'; 

?>