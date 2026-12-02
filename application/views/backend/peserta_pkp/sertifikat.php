<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title></title>
</head>
<style type="text/css">
    .icon-progress{
        font-size: 18px;
        margin: 0;
        padding: 0;
    }

    @page {
        margin: 0cm 0cm;
    }

    /** Define now the real margins of every page in the PDF **/
    body {
        margin-top: 50px;
        margin-left: 50px;
        margin-right: 50px;
        margin-bottom: 20px;
     }

    /*header {
        position: fixed;
        top: <?php echo $data->margin_atas; ?>cm;
        left: <?php echo $data->margin_kiri; ?>cm;
        right: <?php echo $data->margin_kanan; ?>cm;
        height: 10px;
    }*/

    /** Define the footer rules **/
    footer {
        position: fixed; 
        bottom: 75px; 
        left: 20px; 
        right: 20px;
        height: 10px;
    }

    footer2 {
        position: fixed; 
        bottom: 125px; 
        left: 20px; 
        right: 20px;
        height: 10px;
    }
</style>

    <!-- <link href="<?php echo FCPATH; ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" /> -->
    <!-- Icons Css -->
    <!-- <link href="<?php echo FCPATH; ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" /> -->

<style type="text/css">

    .isi-surat{
        font-family: Arial, Helvetica, sans-seri;
        font-size: 12px;
        width: 100%;
    }

    /*.isi-surat p{
        margin: 0px !important;
        padding: 0px !important;
    }*/

    table[border="1"] {
        border-collapse:collapse;
        color:#000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        width: 100%;
    }
    table[border="1"] th, table[border="1"] td {
        vertical-align:top;
        padding:4px 4px;
        border:1px solid #ccc;
/*        text-align: center;*/
        font-size: 14px;
    }
    table[border="1"] th {
        background:#ebebeb;
        color:#000;
        font-size: 14px;
/*        text-align: center;*/
    }

    table[border="0"] {
        border-collapse:collapse;
        color:#000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        width: 100%;
    }
    table[border="0"] th, table[border="0"] td {
        vertical-align:top;
        padding:2px 4px;
/*        border:1px solid #ccc;*/
        text-align: left;
        font-size: 15px;
    }
    table[border="0"] th {
        background:#ebebeb;
        color:#000;
        font-size: 14px;
        text-align: left;
    }

    .table{
        vertical-alig:top;
        margin: 0px !important;
        padding: 0px !important;
    }

    .table th, .table td {
        vertical-align:top !important;
    }

    figure{
        margin: 0px !important;
        padding: 0px !important;
    }

    p{
/*        text-indent: 4em !important;*/
        text-align: justify;
        line-height: 20px;
        overflow-wrap: anywhere;
    }

    .table p{
        margin: 0px !important;
        padding: 0px !important;
    }

    .isi-surat ol li{
        line-height: 20px;
    }

    ul{
        margin: 0;
        padding: 0;
        padding-left: 20px;
    }
    ul li{
        list-style-type: lower-alpha;
        line-height: 20px;
        text-align: justify;
    }


</style>
<body>


<table border="0">
    <tr>
        <td style="text-align:center; font-size: 22px;">
            <b><u>SERTIFIKAT PENYULUHAN KEAMANAN PANGAN</u></b>
        </td>
    </tr>
    <tr>
        <td style="text-align:center; font-size: 18px;">
            <br>
            <div style="border:1px solid #000; padding: 10px; width: 500px; margin: auto;"> NOMOR : <?php echo $data->nomor_sertifikat; ?></div>
        </td>
    </tr>
</table>
<br>
<table border="0">
    <tr>
        <td>Diberikan kepada:</td>
        <td></td>
        <td></td>
    </tr>
</table>
<br>
<table border="0">
    <tr>
        <td style="width:5%;"></td>
        <td style="width:15%;">Nama</td>
        <td style="width:1%">:</td>
        <td style="width:64%"> <?php echo $data->nama_pelaku_usaha; ?></td>
    </tr>
    <tr>
        <td></td>
        <td>Jabatan</td>
        <td>:</td>
        <td><?php echo $data->jabatan; ?></td>
    </tr>
    <tr>
        <td></td>
        <td>Alamat</td>
        <td>:</td>
        <td><?php echo $data->alamat; ?></td>
    </tr>
</table>

<br>
<table border="0">
    <tr>
        <td>Yang telah mengikuti kegiatan Penyuluhan Keamanan Pangan dalam rangka Pemberian Sertifikat Produksi Pangan Industri Rumahan (SPP-IRT) yang diselenggarakan pada:</td>
        <td></td>
        <td></td>
    </tr>
</table>

<br>
<table border="0">
    <tr>
        <td style="width:29%;">Kabupaten/Kota *)</td>
        <td style="width:1%">:</td>
        <td style="width:70%"><?php echo $penyelenggara_pkp->nama_kota; ?></td>
    </tr>
    <tr>
        <td>Provinsi</td>
        <td>:</td>
        <td><?php echo $penyelenggara_pkp->nama_prov; ?></td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td><?php echo date('d/m/Y',strtotime($pelatihan_pkp->jadwal_penyelenggaraan)); ?></td>
    </tr>
    <tr>
        <td>Penyelenggara</td>
        <td>:</td>
        <td><?php echo $penyelenggara_pkp->nama_penyelenggara; ?></td>
    </tr>
    <tr>
        <td>Hasil Evaluasi</td>
        <td>:</td>
        <td><?php echo $data->hasil_evaluasi; ?></td>
    </tr>
    <?php if(isset($data->nomor_rekomendasi) && !empty($data->nomor_rekomendasi)){ ?>
    <tr>
        <td>Nomor Rekomendasi</td>
        <td>:</td>
        <td><?php echo $data->nomor_rekomendasi; ?></td>
    </tr>
    <?php } ?>
</table>

<br>
<table border="0" style="text-align:center;">
    <tr>
        <td style="width:30%"></td>
        <td style="width:40%"></td>
        <td style="width:30%;">

            <?php if($pelatihan_pkp->approved_by_role==1){ ?> 
                Jakarta
            <?php }else{ ?>
                <?php echo ucwords(strtolower($penyelenggara_pkp->nama_kota)); ?> 
            <?php } ?>
            , <?php echo date('d F Y',strtotime($pelatihan_pkp->approved_at)); ?></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td>
            <?php if($pelatihan_pkp->approved_by_role==1){ ?>
                Direktur PMPUPO BPOM
            <?php }else{ ?>
                KEPALA DINAS KESAHATAN <br><?php echo $penyelenggara_pkp->nama_kota; ?>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td><img src="<?php echo FCPATH; ?>assets/backend/public/qrcode/<?php echo encrypt_decrypt('encrypt',$data->nomor_sertifikat); ?>.png" width="120"></td>
        <td></td>
        <td style="vertical-align: middle;">Ttd.</td>
    </tr>
    <tr>
        <td>*<i>Validasi Sertifikat Bisa Scan Disini</i></td>
        <td></td>
        <td><?php echo $pelatihan_pkp->nama_pimpinan_instansi; ?><br>NIP: <?php echo $pelatihan_pkp->nip_pimpinan_instansi; ?></td>
    </tr>
</table>

</body>
</html>
