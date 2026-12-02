
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/under/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<div class="auth-form-section">
  <div class="text-center">
    <div class="logo">
      <img
        src="<?= base_url() ?>assets/frontend/img/logoSPPIRT.png"
        class="img-fluid"
        alt="Unplug UI"
        width="250"
      />
    </div>
    <p><b>FORM PERMOHONAN KIRIM ULANG <br> LINK AKTIVASI AKUN</b></p>
  </div>
  <form action="<?php echo base_url('resend-verification-email'); ?>" method="POST" class="auth-form">
    <div class="form-group">
      <label for="nib" class="label">NIB <sup><font color="red">*</font></sup></label>
      <input
        type="text"
        name="nib"
        id="nib"
        class="form-control"
        placeholder="81201xxxxxxxx"
        value="<?php echo $nib ?>"
      />
    </div>
    <div class="form-group">
      <label for="email" class="label">Email <sup><font color="red">*</font></sup></label>
      <input
        type="email"
        name="email"
        id="email"
        class="form-control"
        placeholder="Masukan Email"
        value="<?php echo $email ?>"
      />
    </div>
    <button type="submit" class="btn btn-success btn-block mb-3 mt-3">
      Kirim Ulang Link Aktivasi
    </button>
  </form>
  <font color="red"><i class="small">*) Pastikan NIB dan email adalah data yang Anda inputkan pada saat registrasi akun sebelumnya.</i></font>
</div>
