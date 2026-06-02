<?php

include 'header.php';
include '../koneksi.php';

$status = $_GET['status'];

?>

<style>

body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.card-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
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

.btn-kembali{
    background:#2c3e50;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
}

.btn-kembali:hover{
    background:#1a252f;
    color:white;
    text-decoration:none;
}

</style>

<div class="container-fluid" style="padding:30px">

    <div class="card-box">

        <?php

        if($status == "0"){
            $judul = "Cucian Diproses";
            $badge = "badge-proses";
            $text = "PROSES";
        }elseif($status == "1"){
            $judul = "Sedang Dicuci";
            $badge = "badge-cuci";
            $text = "DICUCI";
        }else{
            $judul = "Cucian Selesai";
            $badge = "badge-selesai";
            $text = "SELESAI";
        }

        ?>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <h3><?php echo $judul; ?></h3>

            <a href="index.php" class="btn-kembali">
                ← Kembali
            </a>

        </div>

        <table class="table table-bordered table-hover">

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

            $data = mysqli_query(
                $koneksi,
                "select * from pelanggan, transaksi
                where transaksi_pelanggan=pelanggan_id
                and transaksi_status='$status'
                order by transaksi_id desc"
            );

            $no = 1;

            while($d = mysqli_fetch_array($data)){

            ?>

            <tr>

                <td><?php echo $no++; ?></td>

                <td>
                    INV-<?php echo $d['transaksi_id']; ?>
                </td>

                <td>
                    <?php echo $d['transaksi_tgl']; ?>
                </td>

                <td>
                    <?php echo $d['pelanggan_nama']; ?>
                </td>

                <td>
                    <?php echo $d['transaksi_berat']; ?> Kg
                </td>

                <td>
                    <?php echo $d['transaksi_tgl_selesai']; ?>
                </td>

                <td>
                    Rp <?php echo number_format($d['transaksi_harga']); ?>
                </td>

                <td>

                    <span class="badge-status <?php echo $badge; ?>">
                        <?php echo $text; ?>
                    </span>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>