<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "select * from pelanggan,transaksi where transaksi_pelanggan=pelanggan_id and transaksi_id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Struk Laundry</title>
</head>

<body onload="window.print()">

    <center>
        <h2>FAMILY LAUNDRY</h2>
        <hr />
    </center>

    <table width="100%">
        <tr>
            <td>Invoice</td>
            <td>: INVOICE-
                <?php echo $d['transaksi_id']; ?>
            </td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td>:
                <?php echo $d['pelanggan_nama']; ?>
            </td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>:
                <?php echo $d['transaksi_tgl']; ?>
            </td>
        </tr>

        <tr>
            <td>Berat</td>
            <td>:
                <?php echo $d['transaksi_berat']; ?> Kg
            </td>
        </tr>

        <tr>
            <td>Tanggal Selesai</td>
            <td>:
                <?php echo $d['transaksi_tgl_selesai']; ?>
            </td>
        </tr>

        <tr>
            <td>Total</td>
            <td>: Rp
                <?php echo number_format($d['transaksi_harga']); ?>
            </td>
        </tr>

        <tr>
            <td>Status</td>
            <td>: LUNAS</td>
        </tr>

    </table>

    <br>
    <center>
        Terima kasih telah menggunakan jasa kami
    </center>

</body>

</html>