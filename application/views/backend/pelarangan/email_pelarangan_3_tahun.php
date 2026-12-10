
<?php
$nama = htmlspecialchars(
    $user->nama_pelaku_usaha ?? 'Pengguna SPPIRT',
    ENT_QUOTES,
    'UTF-8'
);

$nib = htmlspecialchars(
    $user->nib ?? '-',
    ENT_QUOTES,
    'UTF-8'
);

$tanggal_mulai = htmlspecialchars(
    $tanggal_penangguhan,
    ENT_QUOTES,
    'UTF-8'
);

$tanggal_selesai = htmlspecialchars(
    $tanggal_berakhir,
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Pelarangan Akun SPPIRT</title>
</head>

<body style="
    margin:0;
    padding:0;
    background-color:#f3f4f6;
    font-family:Arial, Helvetica, sans-serif;
    color:#333333;
">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f3f4f6; padding:35px 15px;">

    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" border="0"
                   style="
                       max-width:600px;
                       width:100%;
                       background-color:#ffffff;
                       border-radius:12px;
                       overflow:hidden;
                   ">

                <!-- HEADER -->
                <tr>
                    <td align="center"
                        style="padding:30px 25px 25px; background-color:#ffffff;">

                        <img
                            src="https://dev-sppirt.pom.go.id/assets/frontend/img/logoSPPIRT.png"
                            alt="Logo SPPIRT BPOM"
                            width="390"
                            style="
                                display:block;
                                width:100%;
                                max-width:390px;
                                height:auto;
                                border:0;
                            "
                        >

                    </td>
                </tr>

                <!-- ACCENT -->
                <tr>
                    <td style="
                        height:5px;
                        background-color:#b91c1c;
                        font-size:0;
                        line-height:5px;
                    ">&nbsp;</td>
                </tr>

                <!-- MAIN CONTENT -->
                <tr>
                    <td style="padding:35px 35px 20px;">

                        <!-- TITLE -->
                        <p style="
                            margin:0 0 10px;
                            font-size:13px;
                            color:#b91c1c;
                            font-weight:bold;
                            letter-spacing:1px;
                            text-transform:uppercase;
                        ">
                            Pemberitahuan Resmi
                        </p>

                        <h2 style="
                            margin:0 0 25px;
                            font-size:23px;
                            line-height:1.4;
                            color:#222222;
                        ">
                            Pelarangan Selama 3 Tahun
                        </h2>

                        <!-- GREETING -->
                        <p style="
                            margin:0 0 15px;
                            font-size:14px;
                            line-height:1.8;
                        ">
                            Yth. Bapak/Ibu
                            <strong><?= $nama; ?></strong>,
                        </p>

                        <p style="
                            margin:0 0 20px;
                            font-size:14px;
                            line-height:1.8;
                            text-align:justify;
                        ">
                            Dengan hormat,
                        </p>

                        <p style="
                            margin:0 0 20px;
                            font-size:14px;
                            line-height:1.8;
                            text-align:justify;
                        ">
                            Berdasarkan hasil pemeriksaan dan ketentuan yang berlaku
                            dalam penyelenggaraan Sistem Informasi Pendaftaran Pangan
                            Olahan Industri Rumah Tangga (SPPIRT), dengan ini kami
                            sampaikan bahwa akun SPPIRT Anda dikenakan sanksi
                            <strong>
                                pelarangan pengajuan selama 3 (tiga) tahun.
                            </strong>
                        </p>

                        <!-- ACCOUNT INFORMATION -->
                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="
                                   background-color:#fff7f7;
                                   border:1px solid #fecaca;
                                   border-radius:8px;
                                   margin:25px 0;
                               ">

                            <tr>
                                <td style="padding:20px 22px;">

                                    <p style="
                                        margin:0 0 18px;
                                        font-size:15px;
                                        font-weight:bold;
                                        color:#991b1b;
                                    ">
                                        Informasi Pelarangan Pengajuan Selama 3 Tahun
                                    </p>

                                    <table width="100%" cellpadding="0"
                                           cellspacing="0" border="0">

                                        <!-- NAMA -->
                                        <tr>
                                            <td style="
                                                padding:9px 0;
                                                font-size:13px;
                                                color:#666666;
                                            ">
                                                Nama Pengguna
                                            </td>

                                            <td align="right" style="
                                                padding:9px 0;
                                                font-size:14px;
                                                font-weight:bold;
                                                color:#333333;
                                            ">
                                                <?= $nama; ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="
                                                border-top:1px solid #f3d1d1;
                                                font-size:0;
                                                line-height:0;
                                            ">&nbsp;</td>
                                        </tr>

                                        <!-- NIB -->
                                        <tr>
                                            <td style="
                                                padding:9px 0;
                                                font-size:13px;
                                                color:#666666;
                                            ">
                                                Nomor Induk Berusaha (NIB)
                                            </td>

                                            <td align="right" style="
                                                padding:9px 0;
                                                font-size:14px;
                                                font-weight:bold;
                                                color:#333333;
                                            ">
                                                <?= $nib; ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="
                                                border-top:1px solid #f3d1d1;
                                                font-size:0;
                                                line-height:0;
                                            ">&nbsp;</td>
                                        </tr>

                                        <!-- START DATE -->
                                        <tr>
                                            <td style="
                                                padding:9px 0;
                                                font-size:13px;
                                                color:#666666;
                                            ">
                                                Tanggal Mulai Pelarangan
                                            </td>

                                            <td align="right" style="
                                                padding:9px 0;
                                                font-size:14px;
                                                font-weight:bold;
                                                color:#333333;
                                            ">
                                                <?= $tanggal_mulai; ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="
                                                border-top:1px solid #f3d1d1;
                                                font-size:0;
                                                line-height:0;
                                            ">&nbsp;</td>
                                        </tr>

                                        <!-- DURATION -->
                                        <tr>
                                            <td style="
                                                padding:9px 0;
                                                font-size:13px;
                                                color:#666666;
                                            ">
                                                Durasi Pelarangan
                                            </td>

                                            <td align="right" style="
                                                padding:9px 0;
                                                font-size:14px;
                                                font-weight:bold;
                                                color:#b91c1c;
                                            ">
                                                3 (Tiga) Tahun
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2" style="
                                                border-top:1px solid #f3d1d1;
                                                font-size:0;
                                                line-height:0;
                                            ">&nbsp;</td>
                                        </tr>

                                        <!-- END DATE -->
                                        <tr>
                                            <td style="
                                                padding:9px 0;
                                                font-size:13px;
                                                color:#666666;
                                            ">
                                                Tanggal Berakhir Pelarangan
                                            </td>

                                            <td align="right" style="
                                                padding:9px 0;
                                                font-size:14px;
                                                font-weight:bold;
                                                color:#15803d;
                                            ">
                                                <?= $tanggal_selesai; ?>
                                            </td>
                                        </tr>

                                    </table>

                                </td>
                            </tr>
                        </table>

                        <!-- WARNING BOX -->
                        <table width="100%" cellpadding="0" cellspacing="0"
                               border="0"
                               style="
                                   margin:20px 0;
                                   background-color:#f9fafb;
                                   border-left:4px solid #b91c1c;
                               ">

                            <tr>
                                <td style="padding:15px 18px;">

                                    <p style="
                                        margin:0;
                                        font-size:13px;
                                        line-height:1.8;
                                        color:#444444;
                                        text-align:justify;
                                    ">
                                        Selama masa pelarangan, akun Anda
                                        <strong>
                                            tidak dapat digunakan untuk melakukan pengajuan produk pada layanan
                                            sistem SPPIRT.
                                        </strong>

                                        Akun baru dapat digunakan kembali setelah
                                        masa pelarangan selama 3 (tiga) tahun
                                        berakhir, sesuai dengan ketentuan yang berlaku.


                                    </p>

                                </td>
                            </tr>
                        </table>

                        <!-- CLOSING -->
                        <p style="
                            margin:20px 0 15px;
                            font-size:14px;
                            line-height:1.8;
                            text-align:justify;
                        ">
                            Kami mengimbau agar Bapak/Ibu memperhatikan
                            pemberitahuan ini dan memahami konsekuensi dari
                            sanksi yang telah ditetapkan.  
                            Anda tetap dapat berkoordinasi dengan Dinas Kesehatan setempat.
                        </p>

                        <p style="
                            margin:0 0 25px;
                            font-size:14px;
                            line-height:1.8;
                            text-align:justify;
                        ">
                            Demikian pemberitahuan ini kami sampaikan.
                            Atas perhatian dan pengertiannya, kami ucapkan
                            terima kasih.
                        </p>

                        <!-- SIGNATURE -->
                        <p style="
                            margin:0;
                            font-size:14px;
                            line-height:1.8;
                        ">
                            Salam hangat,
                            <br>
                            <strong>SPPIRT Center BPOM RI</strong>
                            <br>
                            Badan Pengawas Obat dan Makanan
                        </p>

                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td align="center" style="
                        padding:22px 30px;
                        background-color:#f9fafb;
                        border-top:1px solid #eeeeee;
                    ">

                        <p style="
                            margin:0 0 8px;
                            font-size:12px;
                            color:#666666;
                        ">
                            Sistem Informasi Pendaftaran Pangan Olahan
                            Industri Rumah Tangga (SPPIRT)
                        </p>

                        <p style="
                            margin:0 0 10px;
                            font-size:12px;
                        ">
                            <a
                                href="https://sppirt.pom.go.id"
                                style="
                                    color:#b91c1c;
                                    text-decoration:none;
                                    font-weight:bold;
                                "
                            >
                                https://sppirt.pom.go.id
                            </a>
                        </p>

                        <p style="
                            margin:0;
                            font-size:11px;
                            color:#999999;
                            line-height:1.6;
                        ">
                            Email ini dikirim secara otomatis oleh sistem
                            SPPIRT BPOM. Mohon tidak membalas email ini.
                        </p>

                    </td>
                </tr>

            </table>

            <!-- COPYRIGHT -->
            <p style="
                margin:20px 0 0;
                font-size:11px;
                color:#aaaaaa;
            ">
                &copy; <?= date('Y'); ?> SPPIRT BPOM. All Rights Reserved.
            </p>

        </td>
    </tr>

</table>

</body>
</html>
