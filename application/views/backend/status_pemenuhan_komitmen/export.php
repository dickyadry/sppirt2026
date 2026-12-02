<?php
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=status-pemenuhan-komitmen.xls");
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
            <th>No.</th>
            <th>No SPPIRT</th>
            <th>Provinsi</th>
            <th>Kab/Kota</th>
            <th>Nama Pelaku Usaha</th>
            <th>Alamat Usaha</th>
            <th>Phone</th>
            <th width="9%">Terdaftar</th>
            <th>NIB</th>
            <th>Verifikasi Produk</th>
            <th>Verifikasi Label</th>
            <th>PKP</th>
            <th>CPPOB(Pemeriksanaan Sarana)</th>
            <th>Status Pememnuhan Komitmen</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($datas as $key => $value) { ?>
        <tr>
            <td style="text-align: center;"><?php echo $no++; ?></td>
            <td><?php echo $value->no_sppirt; ?></td>
            <td><?php echo $value->nama_prov; ?></td>
            <td><?php echo $value->nama_kabkot; ?></td>
            <td><?php echo $value->nama_pelaku_usaha; ?></td>
            <td><?php echo $value->alamat_usaha; ?></td>
            <td><?php echo $value->no_telp; ?></td>
            <td><?php echo date('d-m-Y',strtotime($value->created_at)); ?></td>
            <td><?php echo $value->nib; ?></td>
            <td>   
            <div class="d-flex">

                <?php if ($value->status_verifikasi_product == '1') {?>
                    <center>&#9989;</center>
                <?php }else if ($value->status_verifikasi_product == '0' && $value->status_ptsp_product != '0') {?>
                    Verifikasi Belum Lengkap
                <?php }else if (isset($value->status_ptsp_product) && $value->status_ptsp_product == '0') {?>
                    Pengajuan Pembatalan ke PTSP
                <?php }else if ($value->status_ptsp_product == '2') { ?>
                    Verifikasi Ulang
                <?php }else{ ?>
                    <center>&#10060;</center>
                <?php } ?>

            </div>
            </td>
            <td>
                <div class="d-flex">

                    <?php if ($value->status_verifikasi_label == '0') { ?>
                        Menunggu Perbaikan Pelaku Usaha
                    <?php }else if ($value->status_verifikasi_label == '1') { ?>
                        <center>&#9989;</center>
                    <?php }else if ($value->status_verifikasi_label == '2') { ?>
                        Sudah Diperbaiki oleh Pelaku Usaha<
                    <?php }else{ ?>
                        <center>&#10060;</center>
                    <?php } ?>
                </div>
            </td>
            <td>
                <div class="d-flex">
                    <?php if ($value->status_verifikasi_pkp == '0') { ?>
                        Verifikasi Belum Lengkap
                    <?php }else if ($value->status_verifikasi_pkp == '1') { ?>
                        <center>&#9989;</center>
                    <?php }else{ ?>
                        <center>&#10060;</center>
                    <?php } ?>
                </div>
            </td>
            <td>
                <div class="d-flex">
                    <?php if ($value->status_verifikasi_cara_pembuatan == '0') { ?>
                        Verifikasi Belum Lengkap
                    <?php }else if ($value->status_verifikasi_cara_pembuatan == '1') { ?>
                        <center>&#9989;</center>
                    <?php }else{ ?>
                        <center>&#10060;</center>
                    <?php } ?>
                </div>
            </td>
            <td>
                <div class="d-flex">
                    <?php if ($value->status_verifikasi_pemenuhan_komitmen == '0') { ?>
                        <center>&#10060;</center>
                    <?php }else if ($value->status_verifikasi_pemenuhan_komitmen == '1') { ?>
                        <center>&#9989;</center>
                    <?php }else{ ?>
                        <center>&#10060;</center>
                    <?php } ?>
                </div>
            </td>
      
        </tr>
            <?php } ?>

    </tbody>
</table>
