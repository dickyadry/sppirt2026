<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Berhasil, Pengajua Disetujui</title>
    <style>
        .thead{padding-top:50px;padding-left:50px;padding-right:50px}.tbody{padding:24px 50px 50px}.tfoot{font-size:14px;padding:16px 8px}.tfoot__last td,.tfoot__network,.tfoot__network td{padding-left:8px;padding-right:8px}.tfoot__network{width:auto;padding-top:24px}.tfoot__last{padding:12px 8px 24px}.tfoot__head td{padding-left:16px;padding-right:16px}@media (max-width:600px){.copy,.tfoot__network{text-align:center}.thead{padding-top:24px;padding-left:24px;padding-right:24px}.tbody{padding:24px}.tfoot{padding:16px 0;font-size:12px}.tfoot__network{width:100%;padding-top:14px;padding-left:0;padding-right:0}.tfoot__network td{display:inline-block;padding:6px 8px}.tfoot__last{padding:6px 6px 20px;margin:auto}.tfoot__last td{padding-left:6px;padding-right:6px}}
    </style>
</head>

<body style="margin: 0; padding: 0;">
    <table align="center" width="100%" height="auto" border="0" cellspacing="0" cellpadding="0"
        style="font-family: Inter,Roboto,Montserrat,Candara,Segoe,Segoe UI,Optima,Arial,sans-serif;font-size:16px;font-weight:400;line-height:1.5;width: 100%; height: auto;border-radius: 10px;border: 1px solid #E2E2E2;"
        bgcolor="#fff" align="left">
        <thead>
            <td>
                <table align="left" width="100%" height="auto" border="0" cellspacing="0" cellpadding="0" class="thead">
                    <tr>
                        <td valign="center" align="left">
                            <a href="https://sppirt.pom.go.id" title="">
                                <img src="<?php echo base_url(); ?>assets/frontend/img/logoSPPIRT.png" alt="sppirt.pom.go.id" style="display: block; height: 40px; vertical-align:top" height="18" border="0" />
                            </a>
                        </td>
                        <td valign="center" align="right">
                            <img src="https://assets.kompas.com/data/2023/sso/images/icon-mail.png" alt=""
                                style="display: block; width: 28px; height: 29px; vertical-align:top" width="28"
                                height="29" border="0" />
                        </td>
                    </tr>
                </table>
            </td>
        </thead>
        <tbody>
            <td>
                <table align="left" width="100%" height="auto" border="0" cellspacing="0" cellpadding="0" class="tbody">
                    <tr>
                        <td>
                            <h1 style="margin-top:0;margin-bottom:0;font-size:16px;font-weight:400;line-height:1.4;color:#454545">Hallo, <strong><?php echo isset($data->nama_penyelenggara)?$data->nama_penyelenggara:''; ?>.</strong></h1>
                            <p style="margin-top:5px;margin-bottom:0;color:#757575;">Selamat pengajuan anda berhasil disetujui, silahkan login menggukan akun di bawah ini </p>
                            <p style="margin-top:24px;margin-bottom:24px;color:#757575;">
                                Url Login: <a href="<?php echo base_url(); ?>login" target="_blank"><?php echo base_url(); ?>login</a><br>
                                Email: <strong><?php echo isset($data->email)?$data->email:''; ?></strong><br>
                                Password: <?php echo $password; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p style="margin-top:24px;margin-bottom:0;color:#757575;">Terimakasih</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tbody>
        <tfoot>
            <td>
                <table align="left" width="100%" height="auto" border="0" cellspacing="0" cellpadding="0"
                    style="border-top:1px solid #E2E2E2" bgcolor="#FAFAFA" class="tfoot">
                    <tr>
                        <td class="copy" style="padding-left:16px;padding-right:16px;line-height:1.4;color:#757575;">
                            Copyright © 2021 - <?php echo date('Y'); ?> :: Aplikasi SPPIRT BPOM RI Terintegrasi OSS. All Rights Reserved. 
                        </td>
                    </tr>
                </table>
            </td>
        </tfoot>
    </table>
</body>

</html>