<?php
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekap-verifikasi.xls");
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
            <th colspan="9">
                Rekap Verifikasi Produk SPPIRT<br>
                Periode : <?php echo $date_start; ?> - <?php echo $date_end; ?>
            </th>
        </tr>
        <tr>
            <th>No.</th>
            <th>Nama Provinsi</th>
            <th>Nama Kota</th>
            <th>Jumlah Pelaku Usaha</th>
            <th>Jumlah SPPIRT Terbit</th>
            <th>Produk Diverifikasi</th>
            <th>Label Diverifikasi</th>
            <th>PKP Diverifikasi</th>
            <th>Sarana Diverifikasi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($datas as $key => $value) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $value["nama_prov"]; ?></td>
            <td><?php echo $value["nama_kota"]; ?></td>
            <td><?php echo $value["jumlah_pelaku_usaha"]; ?></td>
            <td><?php echo $value["jumlah_sppirt_terbit"]; ?></td>
            <td><?php echo $value["produk_diverifikasi"]; ?></td>
            <td><?php echo $value["label_diverifikasi"]; ?></td>
            <td><?php echo $value["pkp_diverifikasi"]; ?></td>
            <td><?php echo $value["sarana_diverifikasi"]; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
