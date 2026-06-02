<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../assets/dompdf/dompdf/autoload.inc.php";

include '../koneksi.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$dari = $_GET['dari'];
$sampai = $_GET['sampai'];

$html = '
<!DOCTYPE html>
<html>

<head>

    <title>SISTEM INFORMASI FAMILY LAUNDRY</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            border-collapse: collapse;
        }

        table th{
            background: #eeeeee;
        }

        table th, table td{
            padding:8px;
        }

    </style>

</head>

<body>

    <center>

        <h2>FAMILY LAUNDRY</h2>

    </center>

    <h4>

        Data Laporan Laundry dari 
        <b>' . date("d-m-Y", strtotime($dari)) . '</b>
        sampai
        <b>' . date("d-m-Y", strtotime($sampai)) . '</b>

    </h4>

    <table border="1" width="100%">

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
';

$data = mysqli_query($koneksi, "

SELECT * FROM pelanggan,transaksi 

WHERE transaksi_pelanggan=pelanggan_id 

AND transaksi_status='2'

AND date(transaksi_tgl) 
BETWEEN '$dari' AND '$sampai'

ORDER BY transaksi_id DESC

");

$no = 1;

while ($d = mysqli_fetch_array($data)) {

    $html .= '

    <tr>

        <td>' . $no++ . '</td>

        <td>
            INVOICE-' . $d['transaksi_id'] . '
        </td>

        <td>
            ' . date("d-m-Y", strtotime($d['transaksi_tgl'])) . '
        </td>

        <td>
            ' . $d['pelanggan_nama'] . '
        </td>

        <td>
            ' . $d['transaksi_berat'] . '
        </td>

        <td>
            ' . date("d-m-Y", strtotime($d['transaksi_tgl_selesai'])) . '
        </td>

        <td>
            Rp. ' . number_format($d['transaksi_harga']) . ' ,-
        </td>

        <td>
            SELESAI
        </td>

    </tr>

    ';

}

$html .= '</table>';

$total = mysqli_query($koneksi, "

SELECT SUM(transaksi_harga) AS total_pendapatan

FROM transaksi

WHERE transaksi_status='2'

AND date(transaksi_tgl)
BETWEEN '$dari' AND '$sampai'

");

$t = mysqli_fetch_assoc($total);

$html .= '

<br>

<h3>

    Total Pendapatan :
    Rp. ' . number_format($t['total_pendapatan']) . ' ,-

</h3>

';

$html .= '

</body>
</html>

';

$dompdf->set_paper('A4', 'landscape');

$dompdf->load_html($html);

$dompdf->render();

$dompdf->stream(
    "laporan_dari_" . $dari . "_sampai_" . $sampai . ".pdf"
);

?>