<?php
  header("Content-type:application/octet-stream/");
  header("Content-Disposition:attachment; filename=statistik.xls");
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
            <?php if(!empty($id_prov)){ ?>
            <th>Kabupaten/Kota</th>
            <?php } ?>
            <th>Total Pirt Terbit</th>
            <th>Total Usulan Ditolak</th>
            <th>Total Usulan Ditanggunghkan</th>
            <th>Total Usulan Dibatalkan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($datas as $key => $value) : ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><?php echo $value->provinsi; ?></td>
            <?php if(!empty($id_prov)){ ?>
            <td><?php echo $value->kota; ?></td>
            <?php } ?>
            <td style="text-align:center;"><?php echo $value->total_pirt_terbit; ?></td>
            <td style="text-align:center;"><?php echo $value->total_usulan_ditolak; ?></td>
            <td style="text-align:center;"><?php echo $value->total_usulan_ditangguhkan; ?></td>
            <td style="text-align:center;"><?php echo $value->total_usulan_dibatalkan; ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td style="text-align:left;" colspan="<?php echo (!empty($id_prov))?3:2; ?>"><b>TOTAL</b></td>
            <td style="text-align:center; font-weight: bold;"><?php echo $total_pirt_terbit_data; ?></td>
            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_ditolak_data; ?></td>
            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_ditangguhkan_data; ?></td>
            <td style="text-align:center; font-weight: bold"><?php echo $total_usulan_dibatalkan_data; ?></td>
        </tr>
    </tbody>
</table>
