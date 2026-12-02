<?php
  header("Content-type:application/octet-stream/");
  header("Content-Disposition:attachment; filename=rekap-verifikasi.xls");
  header("Pragma: no-cache");
  header("Expires: 0");
?>

<style type="text/css">
    table[border="1"] {
    border-collapse:collapse;
    color:#000;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    width: 100%;
    }
    table[border="1"] th, table[border="1"] td {
    vertical-align:middle;
    padding:10px 5px;
    border:1px solid #ebebeb;
    font-size: 13px;
    background: #fff;
    color:#666 !important;
    }
    table[border="1"] th {
    background:#3FBBC0;
    color:#000;
    font-size: 13px;
    text-align: center;
    }
    table[border="0"] {
    border-collapse:collapse;
    color:#000;
    font-family: Arial, Helvetica, sans-serif
    }
    #title_report{text-transform:uppercase; font-size: 30px; font-weight: bold;}
    #address_report{font-size: 20px;}
</style>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Provinsi</th>
            <th>Kabupaten/Kota</th>
            <th>Total Pelaku Usaha</th>
            <th>Jumlah SPPIRT Terbit</th>
            <th>Jumlah yang Menceklist Halal Pada Label</th>
            <th>Jumlah Produk Diverifikasi</th>
            <th>Jumlah Label Diverifikasi</th>
            <th>Jumlah PKP Diverifikasi</th>
            <th>Jumlah Sarana Diverifikasi</th>
            <th>Jumlah Pemenuhan Komitmen</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($datas as $key => $value) : ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><?php echo $value->nama_prov; ?></td>
            <td><?php echo $value->nama_kota; ?></td>
            <td style="text-align:center;"><?php echo $value->total_pelaku_usaha; ?></td>
            <td style="text-align:center;"><?php echo $value->jumlah_sppirt_terbit; ?></td>
            <td style="text-align:center;"><?php echo $value->jumlah_halal; ?></td>
            <td style="text-align:center;"><?php echo $value->produk_diverifikasi; ?></td>
            <td style="text-align:center;"><?php echo $value->label_diverifikasi; ?></td>
            <td style="text-align:center;"><?php echo $value->pkp_diverifikasi; ?></td>
            <td style="text-align:center;"><?php echo $value->sarana_diverifikasi; ?></td>
            <td style="text-align:center;"><?php echo $value->jumlah_pemenuhan_komitmen; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
