<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"> -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script> -->
<!-- <script src="<?= base_url('assets/backend/vendor/jquer.js') ?>" type="text/javascript"></script> -->
<!-- <link rel="stylesheet" type="text/css" href="<?= base_url('assets/backend/vendor/normalize.css') ?>"> -->
<!-- <link rel="stylesheet" type="text/css" href="<?= base_url('assets/backend/vendor/stylesheet.css') ?>"> -->
<!-- <script src="<?= base_url('assets/backend/vendor/selectize.js') ?>" type="text/javascript"></script> -->
<!-- <script src="<?= base_url('assets/backend/vendor/index.js') ?>" type="text/javascript"></script> -->
<style type="text/css" media="screen">
  .wizard-content-left {
    background-blend-mode: darken;
    background-color: rgba(0, 0, 0, 0.45);
    background-image: url("https://i.ibb.co/X292hJF/form-wizard-bg-2.jpg");
    background-position: center center;
    background-size: cover;
    height: 100vh;
    padding: 30px;
  }

  .wizard-content-left h1 {
    color: #ffffff;
    font-size: 38px;
    font-weight: 600;
    padding: 12px 20px;
    text-align: center;
  }

  .form-wizard {
    color: #888888;
    padding: 30px;
  }

  .form-wizard .wizard-form-radio {
    display: inline-block;
    margin-left: 5px;
    position: relative;
  }

  .form-wizard .wizard-form-radio input[type="radio"] {
    -webkit-appearance: none;
    -moz-appearance: none;
    -ms-appearance: none;
    -o-appearance: none;
    appearance: none;
    background-color: #dddddd;
    height: 25px;
    width: 25px;
    display: inline-block;
    vertical-align: middle;
    border-radius: 50%;
    position: relative;
    cursor: pointer;
  }

  .form-wizard .wizard-form-radio input[type="radio"]:focus {
    outline: 0;
  }

  .form-wizard .wizard-form-radio input[type="radio"]:checked {
    background-color: #fb1647;
  }

  .form-wizard .wizard-form-radio input[type="radio"]:checked::before {
    content: "";
    position: absolute;
    width: 10px;
    height: 10px;
    display: inline-block;
    background-color: #ffffff;
    border-radius: 50%;
    left: 1px;
    right: 0;
    margin: 0 auto;
    top: 8px;
  }

  .form-wizard .wizard-form-radio input[type="radio"]:checked::after {
    content: "";
    display: inline-block;
    webkit-animation: click-radio-wave 0.65s;
    -moz-animation: click-radio-wave 0.65s;
    animation: click-radio-wave 0.65s;
    background: #000000;
    content: '';
    display: block;
    position: relative;
    z-index: 100;
    border-radius: 50%;
  }

  .form-wizard .wizard-form-radio input[type="radio"]~label {
    padding-left: 10px;
    cursor: pointer;
  }

  .form-wizard .form-wizard-header {
    text-align: center;
  }

  .form-wizard .form-wizard-next-btn,
  .form-wizard .form-wizard-previous-btn,
  .form-wizard .form-wizard-draft-btn,
  .form-wizard .form-wizard-submit {
    background-color: #3a7afe;
    color: #ffffff;
    display: inline-block;
    min-width: 100px;
    min-width: 120px;
    padding: 10px;
    text-align: center;
  }

  .form-wizard .form-wizard-next-btn:hover,
  .form-wizard .form-wizard-next-btn:focus,
  .form-wizard .form-wizard-previous-btn:hover,
  .form-wizard .form-wizard-previous-btn:focus,
  .form-wizard .form-wizard-submit:hover,
  .form-wizard .form-wizard-submit:focus {
    color: #ffffff;
    opacity: 0.6;
    text-decoration: none;
  }

  .form-wizard .wizard-fieldset {
    display: none;
  }

  .form-wizard .wizard-fieldset.show {
    display: block;
  }

  .form-wizard .wizard-form-error {
    display: none;
    background-color: #d70b0b;
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 2px;
    width: 100%;
  }

  .form-wizard .form-wizard-previous-btn {
    background-color: #fb1647;
  }

  .form-wizard .form-control {
    font-weight: 300;
    height: auto !important;
    /*padding: 15px;*/
    /*color: #888888;*/
    /*background-color: #f1f1f1;*/
    /*border: none;*/
  }

  .form-wizard .form-control:focus {
    box-shadow: none;
  }

  .form-wizard .form-group {
    position: relative;
    /*margin: 25px 0;*/
  }

  .form-wizard .wizard-form-text-label {
    position: absolute;
    left: 10px;
    top: 16px;
    transition: 0.2s linear all;
  }

  .form-wizard .focus-input .wizard-form-text-label {
    color: #3a7afe;
    top: -18px;
    transition: 0.2s linear all;
    font-size: 12px;
  }

  .form-wizard .form-wizard-steps {
    margin: 30px 0;
  }

  .form-wizard .form-wizard-steps li {
    width: 20%;
    float: left;
    position: relative;
  }

  .form-wizard .form-wizard-steps li:last-child.activated::after {
    width: 50% !important;
  }

  .form-wizard .form-wizard-steps li::after {
    background-color: #f3f3f3;
    content: "";
    height: 5px;
    left: 0;
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    border-bottom: 1px solid #dddddd;
    border-top: 1px solid #dddddd;
  }

  .form-wizard .form-wizard-steps li span {
    background-color: #dddddd;
    border-radius: 50%;
    display: inline-block;
    height: 40px;
    line-height: 40px;
    position: relative;
    text-align: center;
    width: 40px;
    z-index: 1;
  }

  .form-wizard .form-wizard-steps li:last-child::after {
    width: 50%;
  }

  .form-wizard .form-wizard-steps li.active span,
  .form-wizard .form-wizard-steps li.activated span {
    background-color: #3a7afe;
    color: #ffffff;
  }

  .form-wizard .form-wizard-steps li.active::after,
  .form-wizard .form-wizard-steps li.activated::after {
    background-color: #3a7afe;
    left: 50%;
    width: 50%;
    border-color: #3a7afe;
  }

  .form-wizard .form-wizard-steps li.activated::after {
    width: 100%;
    border-color: #3a7afe;
  }

  .form-wizard .form-wizard-steps li:last-child::after {
    left: 0;
  }

  .form-wizard .wizard-password-eye {
    position: absolute;
    right: 32px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
  }

  #save-draft-loader {
    position: fixed;
    z-index: 9999;
    bottom: 0;
    right: 0;
    margin: 1.5rem;
    padding: 1rem;
    background: #efefef;
    border-radius: 0.25rem;
    display: none;
  }

  @keyframes click-radio-wave {
    0% {
      width: 25px;
      height: 25px;
      opacity: 0.35;
      position: relative;
    }

    100% {
      width: 60px;
      height: 60px;
      margin-left: -15px;
      margin-top: -15px;
      opacity: 0.0;
    }
  }

  @media screen and (max-width: 767px) {
    .wizard-content-left {
      height: auto;
    }
  }

  .fit-image {
    width: 100%;
    object-fit: cover
  }
</style>
<div class="row">
  <div class="col-12 card">
    <div class="card-body" id="first-step" <?= $is_first == true ? '' : 'hidden' ?>>
        <div class="justify-content-center form-group row">
          <div class="col-lg-12 col-sm-12">
          <h4>Form Pemenuhan Komitmen</h4>
          <p><i><span class="text-danger">PERHATIAN: Upload form pemenuhan komitmen ini hanya dilakukan sekali oleh pelaku usaha yaitu sebelum permohonan PIRT untuk pertama kalinya. </span></i></p>
          <hr>
          <p>Salinlah atau print pernyataan berikut (bisa diketik lalu diprint, atau ditulis tangan) dengan dibubuhkan tanda tangan.</p>
          <p>Dengan ini saya menyatakan siap untuk memenuhi komitmen berupa:</p>
          <ul>
              <li>1. Mengikuti penyuluhan keamanan pangan dibuktikan dengan Sertifikat Penyuluhan Keamanan Pangan dengan nilai minimal 60.</li>
              <li>2. Memenuhi persyaratan Cara Produksi Pangan Olahan yang Baik untuk IRTP atau higiene sanitasi dan dokumentasi dibuktikan dengan hasil Pemeriksaan sarana oleh Dinas Kesehatan Kabupaten/Kota memenuhi ketentuan sesuai dengan Peraturan BPOM yang mengatur mengenai tata cara pemeriksaan sarana produksi IRTP.</li>
              <li>3. Memenuhi ketentuan label pangan olahan termasuk tidak mencantumkan klaim kesehatan, sebagai obat, kecantikan dan klaim lainnya dibuktikan dengan hasil Pemeriksaan label dan iklan pangan olahan oleh Dinas Kesehatan Kabupaten/Kota dan memenuhi ketentuan sesuai dengan Peraturan BPOM yang mengatur mengenai Label.</li>
              <li>4. Memenuhi persyaratan keamanan dan mutu pangan olahan termasuk persyaratan penggunan BTP dan persyaratan cemaran sesuai dengan ketentuan peraturan perundang-undangan dibuktikan dengan hasil verifikasi oleh Dinas Kesehatan Kabupaten/Kota terhadap data:</li>
              <li>a. Penggunaan BTP; dan</li>
              <li>b. Kemungkinan cemaran pada PIRT dan upaya pencegahannya, sesuai dengan ketentuan peraturan perundang-undangan.</li>
          </ul><br>
          <p>akan melaksanakannya dalam waktu 3 bulan.</p> <br>
          <p>
            Kabupaten/Kota, tanggal-bulan-tahun<br>
          </p>
          <p>
            ttd <br>
          </p>
          <p>Nama Jelas</p>
          </div>
        </div>
        <form id="form-komitmen">
          <div class="justify-content-center form-group row">
            <div class="col-lg-12 col-sm-12">
              <label for="file_komitmen">Upload File Pernyataan<span class="text-danger"> <i>(PDF/JPG/PNG/JPEG)</i></span></label>
              <input type="file" name="file_komitmen" class="form-control" id="file_komitmen" accept=".pdf, .jpg, .jpeg, .png">
              <!-- <a href="<?= base_url('uploads/komitmen/').$file_komitmen ?>" target="_BLANK" title="File Komitmen"><?= $file_komitmen ?></a> -->
              <!-- <br> -->
              <span class="text-danger" id="file_komitmen_error"></span>
            </div>
          </div>
          <button type="button" class="btn btn-primary float-left btn-upload-komitmen">Simpan</button>
        </form>
    </div>
    <div <?= $is_first == true ? 'hidden' : '' ?> class="card-body" id="form-wizard-irtp">
      <section class="wizard-section" style="position: relative">
        <div id="yt-wrapper" class="d-none" style="position: absolute; inset: 0; background: #fff; z-index: 2; display: flex; flex-direction: column; align-items: center;">
          <div class="mb-2 text-center">
            <h1 style="font-size: 3.25rem">Perhatian!</h1>
            <p style="font-size: 1.25rem">Sebelum melanjutkan dengan pengajuan Anda, mohon luangkan waktu untuk menonton video berikut.<br> Video ini berisi informasi penting yang harus Anda ketahui sebelum melanjutkan proses pengajuan.</p>
          </div>
          <div id="player"></div>
        </div>
        <div class="row no-gutters">
          <div class="col-lg-12 col-md-12">
            <div class="form-wizard">
              <form class="form-pengajuan-irtp" role="form">
                <div class="form-wizard-header">
                  <p><h3>Mohon semua field diisi lengkap untuk dapat melanjutkan ke tahap berikutnya</h3></p>
                  <ul class="list-unstyled form-wizard-steps clearfix">
                    <li class="active"><span>1</span></li>
                    <li><span>2</span></li>
                    <li><span>3</span></li>
                    <li><span>4</span></li>
                    <li><span>5</span></li>
                  </ul>
                </div>
                <fieldset class="wizard-fieldset show" data-wizard="1">
                  <h5>Data Pelaku Usaha</h5><br>
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Nama Pelaku Usaha<font color="red"><sup> *</sup></font></label>
                        <input type="hidden" name="id_pengajuan">
                        <input type="hidden" name="id_input_data">
                        <input type="hidden" name="id_input_label">
                        <input type="text" style="background:#ccc" readonly class="form-control wizard-required" nama="Nama Pelaku Usaha" id="nama_pelaku_usaha" name="nama_pelaku_usaha" value="<?= $user['nama_pelaku_usaha'] ?>" placeholder="" required>
                        <div class="nama_pelaku_usaha_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">NIK<font color="red"><sup> *</sup></font></label>
                        <input type="text" onkeypress="return isNumber(event)" style="background:#ccc" readonly class="form-control wizard-required" id="nik" nama="NIK" name="nik" maxlength="16" minlength="16" value="<?= $user['nik'] ?>" placeholder="" required>
                        <div class="nik_error text-danger"></div>

                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="form-group">
                        <label class="text-label">Jenis Kelamin<font color="red"><sup> *</sup></font></label>
                        <input type="text" style="background:#ccc" readonly class="form-control wizard-required" id="jenis_kelamin" nama="Jenis Kelamin" name="jenis_kelamin" value="<?= $user['jenis_kelamin'] ?>" placeholder="" required>
                        <div class="jenis_kelamin_error text-danger"></div>

                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Nama Usaha<font color="red"><sup> *</sup></font></label>
                        <input type="text" style="background:#ccc" readonly class="form-control wizard-required" nama="Nama Usaha" id="nama_usaha" name="nama_usaha" value="<?= $user['nama_usaha'] ?>" placeholder="" required>
                        <div class="nama_usaha-error"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">NIB<font color="red"><sup> *</sup></font></label>
                        <input type="text" onkeypress="return isNumber(event)" style="background:#ccc" readonly class="form-control wizard-required" id="nib" nama="NIB" name="nib" readonly value="<?= $user['nib'] ?>" placeholder="" required>
                        <div class="nib_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">No Telpon<font color="red"><sup> *</sup></font></label>
                        <input type="text" onkeypress="return isNumber(event)" name="no_telp" id="no_telp" class="form-control wizard-required" nama="No Telpon" value="<?= $user['no_telp'] ?>" placeholder="">
                        <div class="no_telp_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Email<font color="red"><sup> *</sup></font></label>
                        <input type="email" name="email" id="email" class="form-control wizard-required" nama="Email" value="<?= $user['email'] ?>">
                        <div class="email_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Provinsi<font color="red"><sup> *</sup></font></label>
                        <select name="id_prov" style="background:#ccc" id="id_prov" disabled class="form-control wizard-required" nama="Provinsi">
                          <option value="">Pilih...</option>
                          <?php foreach ($provinsi as $prov) : ?>
                            <option value="<?= $prov['id_prov'] ?>" <?= $prov['id_prov'] == $this->session->userdata('userData')['id_prov'] ? 'selected' : '' ?>><?= $prov['nama_prov'] ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_prov_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Kab/Kota<font color="red"><sup> *</sup></font></label>
                        <div id="show-kab-kota">
                          <select name="id_kota" id="id_kota" style="background:#ccc" disabled class="form-control wizard-required" nama="Kab/Kota">
                            <option value="">Pilih...</option>
                            <?php foreach ($kota as $kabkota) : ?>
                              <option value="<?= $kabkota['id_kota'] ?>" <?= $kabkota['id_kota'] == $this->session->userdata('userData')['id_kota'] ? 'selected' : '' ?>><?= $kabkota['nama_kota'] ?></option>
                            <?php endforeach ?>
                          </select>
                        </div>
                        <div class="id_kota_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Kecamatan<font color="red"><sup> *</sup></font></label>
                        <div id="show-kecamatan">
                          <select name="id_kecamatan" style="background:#ccc" id="id_kecamatan" disabled class="form-control wizard-required" nama="Kecamatan">
                            <option value="">Pilih...</option>
                            <?php foreach ($kecamatan as $kec) : ?>
                              <option value="<?= $kec['id_kecamatan'] ?>" <?= $kec['id_kecamatan'] == $this->session->userdata('userData')['id_kecamatan'] ? 'selected' : '' ?>><?= $kec['nama_kecamatan'] ?></option>
                            <?php endforeach ?>
                          </select>
                          <div class="id_kecamatan_error text-danger"></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Desa<font color="red"><sup> *</sup></font></label>
                        <div id="show-desa">
                          <select name="id_desa" id="id_desa" style="background:#ccc" disabled class="form-control wizard-required" nama="Kab/Kota">
                            <option value="">Pilih...</option>
                            <?php foreach ($desa as $des) : ?>
                              <option value="<?= $des['id_desa'] ?>" <?= $des['id_desa'] == $this->session->userdata('userData')['id_desa'] ? 'selected' : '' ?>><?= $des['nama_desa'] ?></option>
                            <?php endforeach ?>
                          </select>
                        </div>
                        <div class="id_desa_error text-danger"></div>
                      </div>
                    </div>
					<div class="col-lg-12">
                      <div class="form-group" style="margin-top: 30px">
                        <label class="text-label">Alamat Usaha<font color="red"><i><sup> *</sup>Pastikan alamat usaha sudah lengkap sampai dengan <b>kecamatan, kelurahan, RT dan RW</b>. Perubahan alamat bisa <a href="<?= base_url('account')?>"><span class="text-dark" style="background:yellow">dilengkapi di sini.</span></a></i></font></label>
                        <textarea style="background:#ccc" readonly name="alamat_lengkap" id="alamat_lengkap" nama="alamat_lengkap" class="form-control wizard-required"><?= $user['alamat_usaha'] ?></textarea>
                        <div class="alamat_lengkap_error text-danger"></div>
                      </div>
                    </div>
                    
                  </div>
                  <div class="form-group clearfix" style="margin-top:20px">
                    <span class="text-dark" style="background:yellow"><b>PASTIKAN KEMBALI</b> data <b>Alamat Usaha</b> <font color="red"><b>SUDAH LENGKAP!!</b></font> Untuk melengkapi Alamat Usaha dapat dilakukan <a href="<?= base_url('account')?>"><font color="red">di Sini</font></a> </span>
                    <div class="d-flex justify-content-end mt-2" style="gap: 1rem;">
                      <a href="javascript:;" class="form-wizard-draft-btn bg-warning text-dark">Save Draft</a>
                      <a href="javascript:;" class="form-wizard-next-btn">Next</a>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="wizard-fieldset" data-wizard="2">
                  <h5>Data Produk</h5><br>
                  <div class="row">
                    <div class="col-12">
                      <div class="form-group">
                        <label class="text-label">Kode Izin OSS <span><i>(Sesuai dengan PBUMKU yang dibuat)<font color="red"><sup> *</sup></font></i></span></label>
                        <select name="id_izin" id="id_izin" nama="Kode Izin OSS" class="form-control wizard-required">
                          <option value="" selected></option>
                          <?php foreach ($checklists as $checklist) : ?>
                            <option value="<?= $checklist->id_izin ?>" data-kd_izin="<?= $checklist->kd_izin ?>" data-id_proyek="<?= $checklist->id_proyek ?>"><?= $checklist->id_izin ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_izin_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Nama Produk Pangan <span style="background:yellow"><i><font color="red"><sup> * Tuliskan dengan identitas pangan, brand/merek, dan nama irtp</sup></font></i></span></label>
                        <input type="text" name="nama_produk_pangan" id="nama_produk_pangan" nama="Nama Produk Pangan" class="form-control wizard-required" placeholder="Contoh: Keripik Singkong Keju, Momoy, oleh Dapur Mama">
                        <div class="nama_produk_pangan_error text-danger"></div>
                      </div>
                      <div class="form-group">
                        <label class="text-label">Nama Branding Pangan<span><i><font color="red"><sup> *</sup></font></i></span></label>
                        <input type="text" name="nama_brand_pangan" id="nama_brand_pangan" nama="Nama Produk Pangan" class="form-control wizard-required" placeholder="Contoh: Dapur Mama">
                        <div class="nama_brand_pangan_error text-danger"></div>
                      </div>
                      <div class="form-group">
                        <label class="text-label">Jenis Produk Pangan<font color="red"><sup> *</sup></font></label>
                        <select name="id_kategori_jenis_pangan" id="id_kategori_jenis_pangan" nama="Jenis Produk Pangan" class="select2 form-control wizard-required">
                          <option value="">Pilih...</option>
                          <?php foreach ($kategorijenispangan as $jenis) : ?>
                            <option value="<?= $jenis['kode_kategori_jenis_pangan'] ?>"><?= '['.$jenis['kode_kategori_jenis_pangan'].'] '.$jenis['nama_kategori_jenis_pangan'] ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_kategori_jenis_pangan_error text-danger"></div>
                      </div>

                      <div class="form-group">
                        <label class="text-label">Nama Jenis Pangan<font color="red"><sup> *</sup></font></label>
                        <!-- <div id="show-jenis-pangan"> -->
                        <select name="id_jenis_pangan" id="id_jenis_pangan" nama="Nama Jenis Pangan" class="form-control select2 wizard-required">
                          <option value="">Pilih Kategori Jenis Pangan Terlebih Dahulu</option>
                        </select>
                        <!-- </div> -->
                        <div class="id_jenis_pangan_error text-danger"></div>
                      </div>
                      <div class="form-group" id="show-deskripsi-jenis-pangan">

                      </div>
                      <div class="form-group">
                        <label class="text-label">Jenis Kemasan<font color="red"><sup> *</sup></font></label>
                        <select name="id_jenis_kemasan" id="id_jenis_kemasan" nama="Jenis Kemasan" class="form-control select2 wizard-required">
                          <option value="">Pilih...</option>
                          <?php foreach ($jeniskemasan as $kemasan) : ?>
                            <option value="<?= $kemasan['id_jenis_kemasan'] ?>" data-desc="<?php echo $kemasan['keterangan'] ?>"><?= '['.$kemasan['kode_kemasan'].'] '.$kemasan['nama_kemasan'] ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_jenis_kemasan_error text-danger"></div>
                      </div>
                      <div class="form-group" id="show-deskripsi-jenis-kemasan">

                      </div>
                      <div class="form-group">
                        <label class="text-label">Isi Bersih<font color="red"><sup> *</sup></font></label>
                        <input type="text" placeholder="250 gram, 500 gram" name="isi_bersih_produk" id="isi_bersih_produk" nama="Isi Bersih Produk" class="form-control wizard-required isi_bersih_produk">
                        <!-- <input type="text" name="isi_bersih_produk" id="isi_bersih_produk" class="form-control"> -->
                        <div class="isi_bersih_produk_error text-danger"></div>
                      </div>
                      <div class="form-group">
                        <label class="text-label">Komposisi<font color="red"><sup> *</sup></font></label>
                        <textarea name="komposisi" id="komposisi" nama="komposisi" class="form-control wizard-required"></textarea>
                        <div class="komposisi_error text-danger"></div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="text-label">Proses Produksi<font color="red"><sup> *</sup></font></label>
                        <select name="id_proses_produksi" id="id_proses_produksi" nama="Proses Poduksi" class="form-control select2 wizard-required">
                          <option value="">Pilih...</option>
                          <?php foreach ($prosesproduksi as $produksi) : ?>
                            <option value="<?= $produksi['id_proses_produksi'] ?>"><?= $produksi['nama_proses_produksi'] ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_proses_produksi_error text-danger"></div>
                      </div>
                      <div class="form-group d-none" id="proses_produksi_wrapper">
                        <label for="" class="text-label">Produk Anda Berasal Dari<font color="red"><sup> *</sup></font></label>
                        <div class="form-group mb-0">
                          <label class="radio-inline" for="asal_produk_1"><input type="radio" name="asal_produk" id="asal_produk_1" value="Sarana Produksi/Produsen"> Sarana Produksi/Produsen</label>
                          <label class="radio-inline ml-3" for="asal_produk_0"><input type="radio" name="asal_produk" id="asal_produk_0" value="Toko/Sarana Penjualan"> Toko/Sarana Penjualan</label>
                        </div>
                      </div>
                      <div class="d-none" id="asal_produk_1_wrapper">
                        <div class="form-group">
                          <label for="surat_perjanjian_kerjasama" class="text-label">Surat Perjanjian Kerjasama (Format file yang diizinkan: pdf)<font color="red"><sup> *</sup></font></label>
                          <input type="file" name="surat_perjanjian_kerjasama" id="surat_perjanjian_kerjasama" class="form-control" accept=".pdf" required>
                        </div>
                        <div class="form-group row">
                          <div class="col">
                            <label for="nib_produsen" class="text-label">NIB Produsen<font color="red"><sup> *</sup></font></label>
                            <input type="text" name="nib_produsen" id="nib_produsen" maxlength="13" minlength="13" onkeypress="return isNumber(event)" class="form-control" required>
                          </div>
                          <div class="col">
                            <label for="nik_produsen" class="text-label">NIK Produsen<font color="red"><sup> *</sup></font></label>
                            <input type="text" name="nik_produsen" id="nik_produsen" maxlength="16" minlength="16" onkeypress="return isNumber(event)" class="form-control" required>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="nie_produsen" class="text-label">NIE Produsen<font color="red"><sup> *</sup></font></label>
                          <input type="text" name="nie_produsen" id="nie_produsen" maxlength="15" minlength="15" class="form-control" required>
                        </div>
                      </div>
                      <div class="d-none" id="asal_produk_2_wrapper">
                        <div class="alert alert-danger d-none mb-3" role="alert" id="import_alert">
                          Produk impor dilarang untuk melakukan pengajuan IRTP. Harap ikuti peraturan yang berlaku.
                        </div>
                        <div class="form-group">
                          <label for="asal_produk_dikemas" class="text-label">Asal Produk Yang Dikemas<font color="red"><sup> *</sup></font></label>
                          <div class="form-group mb-0">
                            <label class="radio-inline" for="asal_produk_dikemas_1"><input type="radio" name="asal_produk_dikemas" id="asal_produk_dikemas_1" value="Dalam Negeri"> Dalam Negeri</label>
                            <label class="radio-inline ml-3" for="asal_produk_dikemas_0"><input type="radio" name="asal_produk_dikemas" id="asal_produk_dikemas_0" value="Luar Negeri (Import)"> Luar Negeri (Import)</label>
                          </div>
                        </div>
                        <div class="form-group d-none" id="dokumen_keterlusuran_wrapper">
                          <label for="dokumen_keterlusuran" class="text-label">Dokumen Keterlusuran (Format file yang diizinkan: pdf)<font color="red"><sup> *</sup></font></label>
                          <input type="file" name="dokumen_keterlusuran" id="dokumen_keterlusuran" class="form-control" accept=".pdf">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="text-label">Cara Penyimpanan*</label>
                        <select name="id_penyimpanan" id="id_penyimpanan" nama="Cara Penyimpanan" class="form-control select2">
                          <option value="">Pilih...</option>
                          <?php foreach ($carapenyimpanan as $penyimpanan) : ?>
                            <option value="<?= $penyimpanan['id_penyimpanan'] ?>"><?= $penyimpanan['cara_penyimpanan'] ?></option>
                          <?php endforeach ?>
                        </select>
                        <div class="id_penyimpanan_error text-danger"></div>
                      </div>
                      <div class="row">
                        <div class="col-lg-6 mb-2">
                          <label class="text-label">Jenis Simpan*</label>
                          <div class="form-group">
                            <select name="satuan_masa_simpan" class="form-control wizard-required select2" nama="Jenis Simpan" id="satuan_masa_simpan">
                              <option value="">Pilih....</option>
                              <option value="hari">Hari</option>
                              <option value="minggu">Minggu</option>
                              <option value="bulan">Bulan</option>
                              <option value="tahun">Tahun</option>
                            </select>
                            <!-- <input type="text" name="no_telp" class="form-control wizard-required" value="<?= $this->session->userdata('userData')['phone'] ?>" placeholder=""> -->
                            <div class="satuan_masa_simpan_error text-danger"></div>
                          </div>
                        </div>
                        <div class="col-lg-6 mb-2">
                          <div class="form-group">
                            <label class="text-label">Masa Simpan*</label>
                            <input type="number" min="0" name="masa_simpan" id="masa_simpan" nama="Masa Simpan" class="form-control wizard-required">
                            <div class="masa_simpan_error text-danger"></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="text-label">Ini adalah produk IRTP Anda yang ke? (otomatis terisi oleh sistem)</label>
                        <input type="number" style="background:#ccc" readonly="readonly" min="0" value="<?= $produk_ke?>" name="produk_ke" id="produk_ke" nama="Produk Ke?" class="form-control wizard-required">
                        <div class="produk_ke_error text-danger"></div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group clearfix">
                    <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                    <div class="d-flex float-right" style="gap: 1rem;">
                      <a href="javascript:;" class="form-wizard-draft-btn bg-warning text-dark">Save Draft</a>
                      <a href="javascript:;" class="form-wizard-next-btn">Next</a>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="wizard-fieldset" data-wizard="3">
                  <div class="form-group">
                    <label for="btp" class="text-label">Apakah anda menggunakan Bahan Tambahan Pangan <font color="red"><sup>*</sup></font></label>
                    <div class="form-group mb-0">
                        <label class="radio-inline" for="btp_1"><input type="radio" name="btp" id="btp_1" value="1"> Ya</label>
                        <label class="radio-inline" for="btp_0"><input type="radio" name="btp" id="btp_0" value="0"> Tidak</label>
                      </div>
                  </div>
                  <div class="d-none" id="btp_wrapper">
                    <div class="form-group">
                      <button type="button" class="btn btn-primary btn-xs" id="add-btp-btn">Tambah</button>
                    </div>
                    <div class="form-group" id="btp-wrapper"></div>
                    <div class="alert alert-light">
                      <b>Perhatian!</b><br>
                      Sistem akan menganalisa hasil lab BTP menggunakan AI untuk memastikan produk sudah sesuai dengan aturan yang berlaku
                    </div>
                    <div class="form-group">
                      <label class="text-label">Upload hasil lab BTP (Tidak wajib diisi)</label>
                      <input type="file" name="upload_btp" id="upload_btp" class="form-control" accept="image/*" placeholder="" disabled>
                    </div>
                  </div>
                  <div class="form-group clearfix">
                    <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                    <div class="d-flex float-right" style="gap: 1rem;">
                      <a href="javascript:;" class="form-wizard-draft-btn bg-warning text-dark">Save Draft</a>
                      <a href="javascript:;" class="form-wizard-next-btn">Next</a>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="wizard-fieldset" data-wizard="4">
                  <h5>Label Produk</h5>
                  <div class="row">
                    <div class="col-12">
                      <h5>Apakah label anda telah mencantumkan informasi berikut?</h5>
                      <table class="table">
                        <tbody>
                          <tr>
                            <td class="text-left">1. Nama Produk <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="nama_produk_1"><input type="radio" name="nama_produk" id="nama_produk_1" value="1"> Ya</label>
                                <label class="radio-inline" for="nama_produk_0"><input type="radio" name="nama_produk" id="nama_produk_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">2. Komposisi <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="ket_komposisi_1"><input type="radio" name="ket_komposisi" id="ket_komposisi_1" value="1"> Ya</label>
                                <label class="radio-inline" for="ket_komposisi_0"><input type="radio" name="ket_komposisi" id="ket_komposisi_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">3. Berat bersih/isi bersih <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="isi_bersih_1"><input type="radio" name="isi_bersih" id="isi_bersih_1" value="1"> Ya</label>
                                <label class="radio-inline" for="isi_bersih_0"><input type="radio" name="isi_bersih" id="isi_bersih_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">4. Halal <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="halal_1"><input type="radio" name="halal" id="halal_1" value="1"> Ya</label>
                                <label class="radio-inline" for="halal_0"><input type="radio" name="halal" id="halal_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">5. Tanggal dan Kode Produksi <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="tgl_produksi_1"><input type="radio" name="tgl_produksi" id="tgl_produksi_1" value="1"> Ya</label>
                                <label class="radio-inline" for="tgl_produksi_0"><input type="radio" name="tgl_produksi" id="tgl_produksi_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">6. Keterangan Kedaluarsa <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="ket_kadaluarsa_1"><input type="radio" name="ket_kadaluarsa" id="ket_kadaluarsa_1" value="1"> Ya</label>
                                <label class="radio-inline" for="ket_kadaluarsa_0"><input type="radio" name="ket_kadaluarsa" id="ket_kadaluarsa_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">7. Asal usul bahan pangan tertentu <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="asal_usul_1"><input type="radio" name="asal_usul" id="asal_usul_1" value="1"> Ya</label>
                                <label class="radio-inline" for="asal_usul_0"><input type="radio" name="asal_usul" id="asal_usul_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">8. Informasi Nilai Gizi <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="informasi_nilai_gizi_1"><input type="radio" name="informasi_nilai_gizi" id="informasi_nilai_gizi_1" value="1"> Ya</label>
                                <label class="radio-inline" for="informasi_nilai_gizi_0"><input type="radio" name="informasi_nilai_gizi" id="informasi_nilai_gizi_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
						  <tr>
                            <td class="text-left">9. Nama Produsen <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="nama_produsen_1"><input type="radio" name="nama_produsen" id="nama_produsen_1" value="1"> Ya</label>
                                <label class="radio-inline" for="nama_produsen_0"><input type="radio" name="nama_produsen" id="nama_produsen_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
						  <tr>
                            <td class="text-left">10. Alamat Produsen <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="alamat_produsen_1"><input type="radio" name="alamat_produsen" id="alamat_produsen_1" value="1"> Ya</label>
                                <label class="radio-inline" for="alamat_produsen_0"><input type="radio" name="alamat_produsen" id="alamat_produsen_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">11. Keterangan Lainnya <font color="red"><sup>*</sup></font></td>
                            <td class="text-right">
                              <div class="form-group mb-0">
                                <label class="radio-inline" for="kel_lainnya_1"><input type="radio" name="kel_lainnya" id="kel_lainnya_1" value="1">
                                  Ya</label>
                                <label class="radio-inline" for="kel_lainnya_0"><input type="radio" name="kel_lainnya" id="kel_lainnya_0" value="0"> Tidak</label>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-left">
                              12. Upload Rancangan Label (Format file yang diizinkan: <b>jpg, jpeg, png</b> Ukuran Maks. 5 MB) <font color="red"><sup>*</sup></font><br>
                              <small class="text-muted">*)File akan langsung divalidasi oleh sistem. Pastikan file yang diunggah sudah sesuai dengan ketentuan yang berlaku</small>
                              <p>Lihat contoh label <a href="<?php echo base_url("assets/sample-label.png") ?>" target="_blank" class="text-primary">disini</a></p>
                              <p id="verify_label_error" class="d-none">
                                <span class="text-danger" style="font-weight: bold">Label <span id="ocr_status">belum</span> memenuhi kriteria.</span><br>
                                Berikut adalah informasi yang terdeteksi pada rancangan label anda: <span id="label_ocr_detected" class="text-danger" style="font-weight: bold"></span><br><br>
                                <div id="ocr_status_label" class="d-none">Harap pastikan rancangan label anda memuat informasi berikut: <span id="label_ocr_list" class="text-danger" style="font-weight: bold"></span></div>
                              </p>
                            </td>
                            <td class="text-right">
                              <input type="file" name="upload_rancangan" id="upload_rancangan" placeholder="" accept="image/*">
                              <input type="hidden" name="label_terdeteksi">
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2" id="self_declare_wrapper" class="border border-danger py-2 pr-2 d-none">
                              <p style="background: yellow; color: red; font-weight: bold">Apabila anda yakin rancangan label telah memenuhi kriteria, harap ceklis pernyataan berikut ini</p>
                              <div class="custom-control custom-checkbox" style="padding-left: revert-layer;">
                                <input type="checkbox" class="custom-control-input" value="1" id="is_self_declare" name="is_self_declare" required>
                                <label class="custom-control-label" for="is_self_declare">Label yang saya unggah sudah memenuhi kriteria yang berlaku</label>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="form-group clearfix">
                    <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                    <div class="d-flex float-right" style="gap: 1rem;">
                      <a href="javascript:;" class="form-wizard-draft-btn bg-warning text-dark">Save Draft</a>
                      <a href="javascript:;" class="form-wizard-next-btn">Next</a>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="wizard-fieldset" data-wizard="5">
                  <h5>Konfirmasi</h5>
                  <div class="row justify-content-center">
                    <div class="col-sm-12 col-md-12">
                      <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" value="1" id="status_konfirmasi" name="status_konfirmasi" required>
                        <label class="custom-control-label" for="status_konfirmasi">Dengan ini saya menyatakan siap untuk memenuhi komitmen berupa:</label>
                        <p></p>
                        <ul>
                          <li>1. Mengikuti penyuluhan keamanan pangan dibuktikan dengan Sertifikat Penyuluhan Keamanan Pangan dengan nilai minimal 60.</li>
                          <li>2. Memenuhi persyaratan Cara Produksi Pangan Olahan yang Baik untuk IRTP atau higiene sanitasi dan dokumentasi dibuktikan dengan hasil Pemeriksaan sarana oleh Dinas Kesehatan Kabupaten/Kota memenuhi ketentuan sesuai dengan Peraturan BPOM yang mengatur mengenai tata cara pemeriksaan sarana produksi IRTP.</li>
                          <li>3. Memenuhi ketentuan label pangan olahan termasuk tidak mencantumkan klaim kesehatan, sebagai obat, kecantikan dan klaim lainnya dibuktikan dengan hasil Pemeriksaan label dan iklan pangan olahan oleh Dinas Kesehatan Kabupaten/Kota dan memenuhi ketentuan sesuai dengan Peraturan BPOM yang mengatur mengenai Label.</li>
                          <li>4. Memenuhi persyaratan keamanan dan mutu pangan olahan termasuk persyaratan penggunan BTP dan persyaratan cemaran sesuai dengan ketentuan peraturan perundang-undangan dibuktikan dengan hasil verifikasi oleh Dinas Kesehatan Kabupaten/Kota terhadap data:</li>
                          <li>a. Penggunaan BTP; dan</li>
                          <li>b. Kemungkinan cemaran pada PIRT dan upaya pencegahannya, sesuai dengan ketentuan peraturan perundang-undangan.</li>
                        </ul><br>
                        <p>akan melaksanakannya dalam waktu 3 bulan.</p> <br>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <?php echo $widget;?>
                    <?php echo $script;?>
                  </div>
                  <div class="form-group clearfix">
                    <a href="javascript:;" class="form-wizard-previous-btn float-left">Previous</a>
                    <a href="javascript:;" class="form-wizard-submit float-right">Submit</a>
                  </div>
                </fieldset>
                <fieldset class="wizard-fieldset" data-wizard="6">
                  <h5></h5>
                  <h2 class="purple-text text-center"><strong id="status"></strong></h2> <br>
                  <div class="row justify-content-center">
                    <div class="" id="check"> </div>
                  </div> <br><br>
                  <div class="row justify-content-center">
                    <div class="col-7 text-center" id="msg">
                    </div>
                  </div>
                  <div class="button-success">
                    <br>
                    <br>
                    <div class="purple-text text-center"><b>Silahkan klik tombol dibawah ini untuk untuk mengirim/ sinkronisasi data SPPIRT ke Sistem OSS</b></div>
                    <br>
                    <input type="hidden" id="id_pengajuan" name="id_pengajuan">
                    <div class="text-center"><button type="button" class="btn btn-primary" onclick="sendData2()">SINKRONISASI DATA</button></div>
                </div>
                </fieldset>
              </form>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</div>
<div class="modal" id="myModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Perhatian</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><b>Sebelum melakukan pengajuan, harap diingat bahwa</b></p>
        <ul>
          <li style="list-style: disc;">Produk yang dapat didaftarkan untuk mendapatkan SPPIRT hanya yang jenis pangannya ada pada aplikasi, sesuai deskripsinya, atau yang menyerupai</li>
          <li style="list-style: disc;">SPPIRT hanya bisa dimiliki oleh pelaku usaha yang memiliki lokasi produksi menyatu dengan rumah tinggal pemilik usaha serta menggunakan peralatan manual hingga semi otomatis</li>
          <li style="list-style: disc;">SPPIRT hanya bisa dimiliki oleh pelaku usaha perorangan dan badan usaha dengan Perbpom 10 tahun 2021</li>
        </ul>
        <p class="my-2"><b>Setiap produk dengan perbedaan</b></p>
        <ul>
          <li style="list-style: disc;">Jenis Pangan Olahan</li>
          <li style="list-style: disc;">Nama Jenis Pangan Olahan</li>
          <li style="list-style: disc;">Varian/Rasa</li>
          <li style="list-style: disc;">Jenis Kemasan</li>
          <li style="list-style: disc;">Rancangan Label</li>
          <li style="list-style: disc;">Nama Dagang; dan/atau nama dan/atau alamat sarana produksi di wilayah Indonesia</li>
        </ul>
        <p class="my-2"><b>Harus diajukan baru secara terpisah dari SPPIRT sebelumnnya</b></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<div id="save-draft-loader">
  <i class="fa fa-refresh fa-spin fa-lg"></i>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  var tag = document.createElement('script');

  tag.src = "https://www.youtube.com/iframe_api";
  var firstScriptTag = document.getElementsByTagName('script')[0];
  firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

  var player;
  var videoId = 'za1crpYk384';

  function onYouTubeIframeAPIReady() {
    player = new YT.Player('player', {
      height: '720',
      width: '1000',
      playerVars: {
        'playsinline': 1,
        'controls': 0
      },
      events: {
        'onReady': onPlayerReady,
        'onStateChange': onPlayerStateChange,
      }
    });

  }

  function onPlayerReady(event) {
    event.target.playVideo();

    event.target.addEventListener('keydown', function(event) {
      if (event.key === 'ArrowUp' || event.key === 'ArrowDown' || event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
      }
    })
  }

  var done = false;
  function onPlayerStateChange(event) {
    event.target.addEventListener('keydown', function(event) {
      if (event.key === 'ArrowUp' || event.key === 'ArrowDown' || event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
      }
    });

    if (event.data == YT.PlayerState.PAUSED) {
      event.target.playVideo();
    }

    if (event.data == YT.PlayerState.ENDED) {
      document.getElementById("yt-wrapper").remove();
      $('#myModal').modal({})

      var input = document.createElement("input");
      input.setAttribute("type", "hidden");
      input.setAttribute("name", "is_video_showed");
      input.setAttribute("value", 1);

      document.querySelector(".form-pengajuan-irtp").append(input);
      saveDraft();

    }
  }

  function stopVideo() {
    player.stopVideo();
  }

</script>

<script>
  var listKategoriBtp = JSON.parse(`<?php echo json_encode($kategori_btp) ?>`);
  function saveDraft() {
      $.ajax({
        url: `${base_url}saveDraft`,
        type: 'post',
        data: new FormData(document.querySelector(".form-pengajuan-irtp")),
        contentType: false,
        processData: false,
        dataType: 'json',
        beforeSend: function() { $('#save-draft-loader').show(); },
        success: function(response) {
          $('#save-draft-loader').hide();
          if (response.success === false) return error(response.msg);
        }
      })
    }

  $(".btn-upload-komitmen").click(function(d){
    d.preventDefault('submit')
    var formData = new FormData($('#form-komitmen')[0]);
    $.ajax({
      url: `${base_url}backend/Irtp/simpanKomitmen`,
      type: 'post',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success:function(response){
        if (response.error) {
          error(response.msg)
          $('#file_komitmen_error').text(response.msg)
        }else{
          sukses(response.msg)
          $('#file_komitmen_error').text('')
          $('#form-wizard-irtp').attr('hidden', false)
          $('#first-step').attr('hidden', true)
        }
      }
    })
  })

  $('#id_prov').change(function() {
    var id_prov = $(this).val();
    $.ajax({
      url: `${base_url}backend/General/getKabKota/${id_prov}`,
      dataType: 'json',
      success: function(response) {
        var data = response.data;
        var html = `
      <select name="id_kota" id="id_kota" class="form-control wizard-required" nama="Kab/Kota">
        <option value="">Pilih...</option>`;
        for (var i = 0; i < data.length; i++) {
          html += `
          <option value="${data[i].id_kota}">${data[i].nama_kota}</option>
        `
        }

        html += `</select>`

        $('#show-kab-kota').html(html);
      }
    })
  })



  jQuery(document).ready(function() {
    var isShown = true;

    function loadDraft() {
      $.ajax({
        url: `${base_url}loadLatestDraft`,
        type: 'get',
        dataType: 'json',
        beforeSend: function() { $('.box-loading').show(); },
        success: function(response) {
          $('.box-loading').hide();
          if (response.success === false) return error(response.msg);
          if (response.data == null) return;

          Swal.fire({
            title: "Draft Pengajuan Terdeteksi.",
            text: "Klik ya, untuk melanjutkan pengisian form sebelumnya",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya"
          }).then((result) => {
            if (result.isConfirmed) {
              Object.entries(response.data).map(([key, value]) => {
                if (value == null || String(value).length < 1) return;
                if (key === "is_video_showed") {
                  isShown = true;
                  return;
                }

                var el = $(`[name='${key}']`);
                
                if (el == null || key === "id_jenis_pangan") return;
                var isNeedChecked = [
                  "asal_produk",
                  "asal_produk_dikemas",
                  "btp",
                  "nama_produk",
                  "ket_komposisi",
                  "isi_bersih",
                  "halal",
                  "tgl_produksi",
                  "ket_kadaluarsa",
                  "asal_usul",
                  "informasi_nilai_gizi",
                  "nama_produsen",
                  "alamat_produsen",
                  "kel_lainnya",
                ];

                var isNeedChange = [
                  "id_kategori_jenis_pangan",
                  "id_jenis_pangan",
                  "id_jenis_kemasan",
                  "id_proses_produksi",
                  "id_penyimpanan",
                  "satuan_masa_simpan",
                ];

                if (isNeedChecked.includes(key)) {
                  $(`[name='${key}'][value='${value}']`).prop("checked", true).change();
                } else {
                  el.val(String(value));
                }

                if (key === "id_kategori_jenis_pangan") {
                  loadJenisPangan(value, () => {
                    if (!response.data.id_jenis_pangan) return;
                    $("[name='id_jenis_pangan']").val(response.data.id_jenis_pangan).change();
                  });
                }

                if (key == "list_btp" && typeof value === "string") {
                  var list2arr = value.split(",");
                  list2arr.forEach((row, index) => {
                    var col = row.split(":");
                    $("#add-btp-btn").click();
                    $(`[name='list_btp[${index}][id_kategori_btp]']`).val(col[0]).change();
                    loadBtp(col[0], index, () => {
                      $(`[name='list_btp[${index}][id_btp]']`).val(col[1]).change();
                    });
                    $(`[name='list_btp[${index}][berat]']`).val(col[2]);
                    console.log($(`[name='list_btp[${index}][id_btp]']`), col[1], list2arr, value)
                  })
                }

                if (isNeedChange.includes(key)) el.change();
              })
            }
          });
        }
      })
    }

    loadDraft();

    var btp_index = 0;
    $("#add-btp-btn").click(function() {
      var btp_wrapper = document.querySelector("#btp-wrapper");
      
      var el_wrapper = document.createElement("div");
      el_wrapper.classList.add("d-flex", "mb-2");
      el_wrapper.style.gap = "0.25rem";
      el_wrapper.dataset.rowIndex = btp_index;

      var select_kategori_btp = document.createElement("select");
      select_kategori_btp.dataset.btpIndex = btp_index;
      select_kategori_btp.classList.add("form-control", "wizard-required");
      select_kategori_btp.setAttribute("id", `"select-btp"`);
      select_kategori_btp.setAttribute("name", `list_btp[${btp_index}][id_kategori_btp]`);
      select_kategori_btp.appendChild(new Option("", "", true));
      listKategoriBtp.forEach((item) => {
        var option = new Option(item.nama_kategori, item.id_kategori_btp);
        select_kategori_btp.appendChild(option);
      })

      var select_btp = document.createElement("select");
      select_btp.classList.add("form-control", "wizard-required");
      select_btp.setAttribute("id", `list_btp_${btp_index}`);
      select_btp.setAttribute("name", `list_btp[${btp_index}][id_btp]`);
      select_btp.appendChild(new Option("", "", true));

      var weight_btp = document.createElement("input");
      weight_btp.classList.add("form-control", "wizard-required");
      weight_btp.setAttribute("name", `list_btp[${btp_index}][berat]`);
      weight_btp.setAttribute("type", `number`);
      weight_btp.setAttribute("placeholder", `mg`);

      var delete_btp = document.createElement("button");
      delete_btp.classList.add("btn", "btn-danger", "btn-xs");
      delete_btp.setAttribute("type", "button");
      delete_btp.addEventListener("click", function() { el_wrapper.remove(); });
      delete_btp.innerHTML = "<i class='fa fa-trash'></i>"

      el_wrapper.append(select_kategori_btp, select_btp, weight_btp, delete_btp);
      btp_wrapper.append(el_wrapper);

      btp_index++;
    });

    jQuery('.form-wizard-draft-btn').click(function() { saveDraft(); });

    // click on next button
    jQuery('.form-wizard-next-btn').click(function() {
      saveDraft();

      var parentFieldset = jQuery(this).parents('.wizard-fieldset');
      var currentActiveStep = jQuery(this).parents('.form-wizard').find('.form-wizard-steps .active');
      var page = $(parentFieldset).attr('data-wizard')
      // console.log(page);
      var next = jQuery(this);
      var nextWizardStep = true;
      var emailValid = true;
      var nikValid = true;
      var telpValid = true;

      if (page == 4) {
        var formData = new FormData($('.form-pengajuan-irtp')[0]);
        $.ajax({
          url: `${base_url}backend/Irtp/cekLabel`,
          type: 'post',
          data: formData,
          contentType: false,
          processData: false,
          dataType: 'json',
          async:true,
          success: function(response){
            if (response.success) {
              nextWizardStep = true
              next.parents('.wizard-fieldset').removeClass("show", "400");
              currentActiveStep.removeClass('active').addClass('activated').next().addClass('active', "400");
              next.parents('.wizard-fieldset').next('.wizard-fieldset').addClass("show", "400");
              jQuery(document).find('.wizard-fieldset').each(function() {
                if (jQuery(this).hasClass('show')) {
                  var formAtrr = jQuery(this).attr('data-tab-content');
                  jQuery(document).find('.form-wizard-steps .form-wizard-step-item').each(function() {
                    if (jQuery(this).attr('data-attr') == formAtrr) {
                      jQuery(this).addClass('active');
                      var innerWidth = jQuery(this).innerWidth();
                      var position = jQuery(this).position();
                      jQuery(document).find('.form-wizard-step-move').css({
                        "left": position.left,
                        "width": innerWidth
                      });
                    } else {
                      jQuery(this).removeClass('active');
                    }
                  });
                }
              });
            }else{
              error(response.msg)
              nextWizardStep = false
            }
          }
        });

        var asalProdukDikemas = $("[name='asal_produk_dikemas']:checked").val();
        if (asalProdukDikemas == "Luar Negeri (Import)") {
          nextWizardStep = false;
          error('Produk tidak diizinkan');
          return;
        }
      }else{
        parentFieldset.find('.wizard-required').each(function() {
          var inputName = $(this).attr('name');
          if (inputName == null) return;
          
          var inputValue = $(`#${inputName.replace('[]','')}`).val();
          if (inputValue == "") {
            $(`.${inputName.replace('[]','')}_error`).html(`<i class="fa fa-exclamation"></i> ${$(this).attr('nama')} belum diisi`).slideDown();
            nextWizardStep = false;

            return;
          } else {
            jQuery(`.${inputName.replace('[]','')}_error`).html(``).slideDown();
            nextWizardStep = true;
          }

          if (inputName == "email") {
            var rs = $('#email').val();
            var atps=rs.indexOf("@");
            var dots=rs.lastIndexOf(".");
            if (atps<1 || dots<atps+2 || dots+2>=rs.length) {
              emailValid = false;
              nextWizardStep = false;

              return;
            }
          }

          if (inputName === "nik" && String(inputValue).length !== 16) {
            nikValid = false;
            nextWizardStep = false;

            return;
          }

          if (inputName === "no_telp" && String(inputValue).length < 10) {
            telpValid = false;
            nextWizardStep = false;

            return;
          }

          if (inputName === "id_izin" && !inputValue) {
            nextWizardStep = false;

            return;
          }

          // if (inputValue == "") {
          //   var nama = $(`#${thisName.replace('[]','')}`).attr('nama');
          //   // error(nama)
          //   if (inputValue == "") $(`.${thisName.replace('[]','')}_error`).html(`<i class="fa fa-exclamation"></i> ${nama} belum diisi`).slideDown();
          //   nextWizardStep = false;
          // } else {
          //   if (thisName.replace('[]','') == 'nama_produk_pangan' && $(`.${thisName.replace('[]','')}_error`).text()) {
          //     nextWizardStep = false;

          //   }else{

          //     jQuery(`.${thisName.replace('[]','')}_error`).html(``).slideDown();
          //   }
            
          // }

          // var thisName = jQuery(this).attr('name');
          //   if (thisName != undefined) {
          //     if(thisName == 'email'){
          //       var rs = $('#email').val();
          //       var atps=rs.indexOf("@");
          //       var dots=rs.lastIndexOf(".");
          //       if (atps<1 || dots<atps+2 || dots+2>=rs.length) {
          //         emailValid = false;
          //         nextWizardStep = false;
          //       }
          //     }else{
          //         var thisValue = jQuery(`#${thisName.replace('[]','')}`).val();
          //         var hasError = false;

          //         if (["nama_produk_pangan", "komposisi"].some(item => item == thisName.replace('[]',''))) {
          //           nextWizardStep = checkForExludesWords(thisValue, thisName);
          //         }

          //         if (thisName == "nik") {
          //           if (String(thisValue).length != 16) {
          //             nikValid = false;
          //             nextWizardStep = false;
          //           }
          //         }

          //         if (thisName == "no_telp") {
          //           if (String(thisValue).length < 10) {
          //             telpValid = false;
          //             nextWizardStep = false;
          //           }
          //         }

          //         // console.log(thisName, thisValue);
          //         if (thisValue == "" || hasError) {
          //           var nama = $(`#${thisName.replace('[]','')}`).attr('nama');
          //           // error(nama)
          //           if (thisValue == "") jQuery(`.${thisName.replace('[]','')}_error`).html(`<i class="fa fa-exclamation"></i> ${nama} belum diisi`).slideDown();
          //           nextWizardStep = false;
          //         } else {
          //           if (thisName.replace('[]','') == 'nama_produk_pangan' && $(`.${thisName.replace('[]','')}_error`).text()) {
          //             nextWizardStep = false;

          //           }else{

          //             jQuery(`.${thisName.replace('[]','')}_error`).html(``).slideDown();
          //           }
                    
          //         }
          //     }
          //   }

          // // console.log(thisValue)
        });

        if (page == 2) {
          if ($("#id_izin").val() == "") {
            nextWizardStep = false;
          }

          if (nextWizardStep && !checkForExludesWords($("#nama_produk_pangan").val(), "nama_produk_pangan") || !checkForExludesWords($("#komposisi").val(), "komposisi")) {
            nextWizardStep = false;
          }
        }

        console.log(nextWizardStep)

            if (nextWizardStep) {
              if (page == 1) {
                isShown = true;
                // document.getElementById("yt-wrapper").classList.remove("d-none");
                document.getElementById("yt-wrapper").remove();
                $('#myModal').modal({})

                var input = document.createElement("input");
                input.setAttribute("type", "hidden");
                input.setAttribute("name", "is_video_showed");
                input.setAttribute("value", 1);

                document.querySelector(".form-pengajuan-irtp").append(input);
                saveDraft();
              }
              
              next.parents('.wizard-fieldset').removeClass("show", "400");
              currentActiveStep.removeClass('active').addClass('activated').next().addClass('active', "400");
              next.parents('.wizard-fieldset').next('.wizard-fieldset').addClass("show", "400");
              jQuery(document).find('.wizard-fieldset').each(function() {
                if (jQuery(this).hasClass('show')) {
                  var formAtrr = jQuery(this).attr('data-tab-content');
                  jQuery(document).find('.form-wizard-steps .form-wizard-step-item').each(function() {
                    if (jQuery(this).attr('data-attr') == formAtrr) {
                      jQuery(this).addClass('active');
                      var innerWidth = jQuery(this).innerWidth();
                      var position = jQuery(this).position();
                      jQuery(document).find('.form-wizard-step-move').css({
                        "left": position.left,
                        "width": innerWidth
                      });
                    } else {
                      jQuery(this).removeClass('active');
                    }
                  });
                }
              });
            } else {
              var ceknamaproduk = $('.nama_produk_pangan_error').text()
              ceknamaproduk = ceknamaproduk.replace('<i class="fa fa-exclamation"></i>', '')
             if(emailValid){
                if (ceknamaproduk == ' Produk Pangan Sudah Terdaftar') {
                  error('Produk Pangan Sudah Terdaftar')
                }else{
                  error('Form Belum Terisi Semua')
                }
              }else{
                error('Alamat email tidak valid.')
              }
            }

            if (!nikValid) {
              error('NIK tidak valid');
            }

            if (!telpValid) {
              error('No. Telpon tidak valid');
            }

      }


    });
    //click on previous button
    jQuery('.form-wizard-previous-btn').click(function() {
      saveDraft();
      
      var counter = parseInt(jQuery(".wizard-counter").text());;
      var prev = jQuery(this);
      var currentActiveStep = jQuery(this).parents('.form-wizard').find('.form-wizard-steps .active');
      prev.parents('.wizard-fieldset').removeClass("show", "400");
      prev.parents('.wizard-fieldset').prev('.wizard-fieldset').addClass("show", "400");
      currentActiveStep.removeClass('active').prev().removeClass('activated').addClass('active', "400");
      jQuery(document).find('.wizard-fieldset').each(function() {
        if (jQuery(this).hasClass('show')) {
          var formAtrr = jQuery(this).attr('data-tab-content');
          jQuery(document).find('.form-wizard-steps .form-wizard-step-item').each(function() {
            if (jQuery(this).attr('data-attr') == formAtrr) {
              jQuery(this).addClass('active');
              var innerWidth = jQuery(this).innerWidth();
              var position = jQuery(this).position();
              jQuery(document).find('.form-wizard-step-move').css({
                "left": position.left,
                "width": innerWidth
              });
            } else {
              jQuery(this).removeClass('active');
            }
          });
        }
      });
    });
    //click on form submit button
    jQuery('.form-wizard-submit').click(function() {

      var parentFieldset = jQuery(this).parents('.wizard-fieldset');
      var currentActiveStep = jQuery(this).parents('.form-wizard').find('.form-wizard-steps .active');
      var next = jQuery(this);
      var nextWizardStep = true;
      $('#id_prov').attr('disabled', false)
      $('#id_kota').attr('disabled', false)
      $('#id_kecamatan').attr('disabled', false)
      $('#id_desa').attr('disabled', false)

      var val = $('#status_konfirmasi:checked').val()
      if (val) {

        if ($("#nama_brand_pangan").val() == "") {
          error("Nama Brand Pangan belum diisi")
          return;
        }

        if ($("#nama_produk_pangan").val() == "") {
          error("Nama Produk Pangan belum diisi")
          return;
        }

        $('.box-loading').show();
        var formData = new FormData($('.form-pengajuan-irtp')[0]);
        formData.append("kd_izin", $("#id_izin option").filter(":selected").data("kd_izin"));
        formData.append("id_proyek", $("#id_izin option").filter(":selected").data("id_proyek"));
        
        $.ajax({
          url: `${base_url}backend/Irtp/simpanPengajuan`,
          type: 'post',
          data: formData,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {

            $('.box-loading').hide();

            if (response.error) {
              error(response.msg)
            } else {
              next.parents('.wizard-fieldset').removeClass("show", "400");
              currentActiveStep.removeClass('active').addClass('activated').next().addClass('active', "400");
              next.parents('.wizard-fieldset').next('.wizard-fieldset').addClass("show", "400");
              jQuery(document).find('.wizard-fieldset').each(function() {
                if (jQuery(this).hasClass('show')) {
                  var formAtrr = jQuery(this).attr('data-tab-content');
                  jQuery(document).find('.form-wizard-steps .form-wizard-step-item').each(function() {
                    if (jQuery(this).attr('data-attr') == formAtrr) {
                      jQuery(this).addClass('active');
                      var innerWidth = jQuery(this).innerWidth();
                      var position = jQuery(this).position();
                      jQuery(document).find('.form-wizard-step-move').css({
                        "left": position.left,
                        "width": innerWidth
                      });
                    } else {
                      jQuery(this).removeClass('active');
                    }
                  });
                }
              });
              if (response.success) {
                $('#status').text('BERHASIL')
                $('#check').html(`<i class="fa fa-check text-primary" style="font-size:15em;"></i>`)
                $('#msg').text(response.msg)
                $('#id_pengajuan').val(response.id_pengajuan);
                $('#button-success').show();
              } else {
                if (response.failed) {
                  $('#status').text('GAGAL')
                  $('#check').html(`<i class="fa fa-times text-danger" style="font-size:15em;"></i>`)
                  $('#msg').html(`<h5 class="purple-text text-center">${response.msg}</h5>`)
                  $('#button-success').hide();

                  return;
                }

                if (response.warning) {
                  $('#status').text('DITANGGUHKAN')
                  $('#check').html(`<i class="fa fa-warning text-warning" style="font-size:15em;"></i>`)
                  $('#msg').html(`<h5 class="purple-text text-center">${response.msg}</h5>`)
                  $('#button-success').hide();
                  return;
                }

                $('#status').text('DITOLAK')
                $('#check').html(`<i class="fa fa-times text-danger" style="font-size:15em;"></i>`)
                $('#msg').html(`<h5 class="purple-text text-center">${response.msg}</h5>`)
                $('#button-success').hide();
              }
            }

          }
        })
      }else{
        error('Pernyataan belum di ceklis')
      }
      
    });
    // focus on input field check empty or not
    jQuery(".form-control").on('focus', function() {
      var tmpThis = jQuery(this).val();
      if (tmpThis == '') {
        jQuery(this).parent().addClass("focus-input");
      } else if (tmpThis != '') {
        jQuery(this).parent().addClass("focus-input");
      }
    }).on('blur', function() {
      var tmpThis = jQuery(this).val();
      if (tmpThis == '') {
        jQuery(this).parent().removeClass("focus-input");
        jQuery(this).siblings('.wizard-form-error').slideDown("3000");
      } else if (tmpThis != '') {
        jQuery(this).parent().addClass("focus-input");
        jQuery(this).siblings('.wizard-form-error').slideUp("3000");
      }
    });
  });

  function loadJenisPangan(id_kategori_jenis_pangan, cb = null) {
    $.ajax({
      url: `${base_url}backend/General/getJenisPangan/` + id_kategori_jenis_pangan,
      dataType: 'json',
      success: function(response) {
        var data = response.data
        var html = `

      <option value="" data-desc="">Pilih...</option>`;
        for (i = 0; i < data.length; i++) {
          html += `<option value="${data[i].id_jenis_pangan}" data-desc="${data[i].deskripsi}">[${data[i].kode_jenis_pangan}] ${data[i].nama_jenis_pangan}</option>`;
        }
        $('#id_jenis_pangan').html(html);

        if (typeof cb === "function") cb();
      }
    })
  }

  function loadBtp(id_kategori_btp, index, cb = null) {
    $.ajax({
      url: `${base_url}backend/General/getBtp/` + id_kategori_btp,
      dataType: 'json',
      success: function(response) {
        var data = response.data
        var html = `

      <option value="" data-desc="">Pilih...</option>`;
        for (i = 0; i < data.length; i++) {
          html += `<option value="${data[i].id_btp}">${data[i].nama_btp}</option>`;
        }
        $(`#list_btp_${index}`).html(html);

        if (typeof cb === "function") cb();
      }
    })
  }

  $('#id_kategori_jenis_pangan').change(function() {
    var id_kategori_jenis_pangan = $(this).val()
    loadJenisPangan(id_kategori_jenis_pangan);
  })

  $(document).on("change", "[data-btp-index]", function() {
    var id_kategori_btp = $(this).val();
    var index = $(this).data("btp-index");
    loadBtp(id_kategori_btp, index);
  })

  $('#id_jenis_pangan').change(function() {
    const desc = $('#id_jenis_pangan option:selected').data('desc');
    $('#show-deskripsi-jenis-pangan').html(`
  <div class="alert alert-light" role="alert">
    Keterangan:<br>
    <i>${desc}</i>
  </div>
            `);
  })

  $('#id_jenis_kemasan').change(function() {
    const desc = $('#id_jenis_kemasan option:selected').data('desc');
    $('#show-deskripsi-jenis-kemasan').html(`
  <div class="alert alert-light" role="alert">
    Keterangan:<br>
    <i>${desc}</i>
  </div>
            `);
  })

  $("#id_proses_produksi").change(function() {
    var value = $(this).val();

    $("[name='asal_produk']").prop("checked", false);
    $("[name='asal_produk_dikemas']").prop("checked", false);
    $("#asal_produk_1_wrapper").addClass("d-none");
    $("#asal_produk_2_wrapper").addClass("d-none");
    $("#dokumen_keterlusuran_wrapper").addClass("d-none");
    $("#surat_perjanjian_kerjasama").val("");
    $("#dokumen_keterlusuran").val("");
    $("#nib_produsen").val("");
    $("#nik_produsen").val("");
    $("#nie_produsen").val("");
    $("#import_alert").addClass("d-none");

    $("#surat_perjanjian_kerjasama").prop("disabled", true);
    $("#dokumen_keterlusuran").prop("disabled", true);

    if (value != 12) {
      $("#proses_produksi_wrapper").addClass("d-none");
      $("[name='asal_produk']").prop("checked", false);

      return;
    }

    $("#proses_produksi_wrapper").removeClass("d-none");
  })

  $("[name='asal_produk']").change(function() {
    var value = $(this).val();
    $("#import_alert").addClass("d-none");
    $("[name='asal_produk_dikemas']").prop("checked", false);
    $("#dokumen_keterlusuran_wrapper").addClass("d-none");

    $("#surat_perjanjian_kerjasama").prop("disabled", false);
    $("#dokumen_keterlusuran").prop("disabled", false);

    if (value == "Sarana Produksi/Produsen") {
      $("#dokumen_keterlusuran").prop("disabled", true);
      $("#asal_produk_1_wrapper").removeClass("d-none");
      $("#asal_produk_2_wrapper").addClass("d-none");
      
      return;
    }
    
    $("#surat_perjanjian_kerjasama").prop("disabled", true);
    $("#asal_produk_1_wrapper").addClass("d-none");
    $("#asal_produk_2_wrapper").removeClass("d-none");

    $("#surat_perjanjian_kerjasama").val("");
    $("#nib_produsen").val("");
    $("#nik_produsen").val("");
    $("#nie_produsen").val("");
  })

  $("[name='asal_produk_dikemas']").change(function() {
    var value = $(this).val();
    $("#import_alert").addClass("d-none");

    if (value != "Dalam Negeri") {
      $("#dokumen_keterlusuran_wrapper").addClass("d-none");
      $("[name='dokumen_keterlusuran']").val("");

      if (value == "Luar Negeri (Import)") $("#import_alert").removeClass("d-none");
      return;
    }

    $("#dokumen_keterlusuran_wrapper").removeClass("d-none");
  })

  $("[name='btp']").change(function() {
    var value = $(this).val();
    $("#btp_wrapper").addClass("d-none");

    if (value == 0) {
      $("[name='upload_btp']").val("");
      $("[name='upload_btp']").prop("disabled", true);
      return;
    }

    $("#btp_wrapper").removeClass("d-none");
    $("[name='upload_btp']").prop("disabled", false);
  })

  $("#upload_rancangan").on("change", function(event) {
    if (!event.target.files[0]) return;

    var formdata = new FormData();
    formdata.append("upload_rancangan", event.target.files[0]);

    $('.box-loading').show();
    $.ajax({
      url: `${base_url}validateLabel`,
      data: formdata,
      type: "post",
      dataType: 'json',
      contentType: false,
      processData: false,
      beforeSend: function() {
        $("#verify_label_error").addClass("d-none");
        $("#ocr_status_label").addClass("d-none");
        $("#self_declare_wrapper").addClass("d-none");
        $("#ocr_status_label").addClass("text-danger").removeClass("text-success");
        $("#ocr_status").html("belum");
        $("#label_ocr_list").html("");
        $("[name='label_terdeteksi']").val("");
      },
      success:function(response){
        $('.box-loading').hide();
        $("#verify_label_error").removeClass("d-none");
        $("#label_ocr_detected").html(Array.isArray(response.detected) && response.detected.length >= 1 ? response.detected.join(", ") : "-")
        $("[name='label_terdeteksi']").val(Array.isArray(response.detected) ? response.detected.join(",") : "")

        if (response.success) {
          $("#ocr_status_label").removeClass("text-danger").addClass("text-success");
          $("#ocr_status").html("sudah");
          return success(response.msg);
        }

        if (response.upload_count && response.upload_count > 3) {
          $("#self_declare_wrapper").removeClass("d-none");
        }

        $("#ocr_status_label").removeClass("d-none");
        $("#ocr_status").html("belum");
        $("#label_ocr_list").html(response.lists.map(item => item.kata).join(", "))
      },
      error: function(error) {
        $('.box-loading').hide();
        error("Internal server error");
        console.error(error);
      }
    })
  })

  $("#upload_btp").on("change", function(event) {
    if (!event.target.files[0]) return;

    var formdata = new FormData();
    formdata.append("upload_btp", event.target.files[0]);

    $('.box-loading').show();
    $.ajax({
      url: `${base_url}validateBtp`,
      data: formdata,
      type: "post",
      dataType: 'json',
      contentType: false,
      processData: false,
      success:function(response){
        $('.box-loading').hide();
        if (response.success) return success(response.msg);

        $("#upload_btp").val("");
        error(response.msg);
      }
    })
  })


  function error(nama) {
    toastr.warning(`${nama}`, "Error", {
      timeOut: 3000,
      closeButton: !0,
      debug: !1,
      newestOnTop: !0,
      progressBar: !0,
      positionClass: "toast-top-right",
      preventDuplicates: !0,
      onclick: null,
      showDuration: "300",
      hideDuration: "1000",
      extendedTimeOut: "1000",
      showEasing: "swing",
      hideEasing: "linear",
      showMethod: "fadeIn",
      hideMethod: "fadeOut",
      tapToDismiss: !1
    })

  }

  function success(nama) {
    toastr.success(`${nama}`, "Success", {
      timeOut: 3000,
      closeButton: !0,
      debug: !1,
      newestOnTop: !0,
      progressBar: !0,
      positionClass: "toast-top-right",
      preventDuplicates: !0,
      onclick: null,
      showDuration: "300",
      hideDuration: "1000",
      extendedTimeOut: "1000",
      showEasing: "swing",
      hideEasing: "linear",
      showMethod: "fadeIn",
      hideMethod: "fadeOut",
      tapToDismiss: !1
    })

  }




  function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        if (evt.which == 32){
            return false;
        }
        return true;
    }

    $('#nama_produk_pangan').focusout(function(){
      var nama_produk = $(this).val()
      var nib = $('#nib').val()
      $.ajax({
        url:`${base_url}cekNamaProduk`,
        data:{
          'nama_produk' : nama_produk,
          'nib' : nib
        },
        type:"post",
        dataType:'json',
        success:function(response){
          if ($('.nama_produk_pangan_error').text() != "") return
          if (response.success) {
            $('.nama_produk_pangan_error').html(`${response.msg}`)
          }else{
            $('.nama_produk_pangan_error').html(`<i class="fa fa-exclamation"></i> ${response.msg}`)
          }
        }
      })
    })

    let exludesWords = [];
    let exludesWordsName = [];
    let exludesWordsComp = [];
    function fetchKataTerlarang() {
        $.ajax({
          url: "<?php echo base_url('backend/kata-terlarang/getAllKataTerlarang') ?>",
          method: "GET",
          dataType: 'json',
          beforeSend: function() {
            exludesWords = [];
            exludesWordsName = [];
            exludesWordsComp = [];
          },
          success: function(response) {
            exludesWords = response.data.filter(item => item.posisi === "ALL").map((item) => String(item.kata).toLowerCase());
            exludesWordsName = response.data.filter(item => item.posisi === "ALL" || item.posisi === "nama_produk_pangan").map((item) => String(item.kata).toLowerCase());
            exludesWordsComp = response.data.filter(item => item.posisi === "ALL" || item.posisi === "komposisi").map((item) => String(item.kata).toLowerCase());
          },
          error: function(error) {
            console.error(error);
          }
        })
      }

      function checkForExludesWords(str, formName) {
        var words = String(str).toLowerCase();

        var dictionary = exludesWordsName;
        var hasError = false;
        var findWord = "";

        if (formName === "komposisi") dictionary = exludesWordsComp;

        for (const word of dictionary) {
          // if (words.search(new RegExp('\\b' + word + '\\b', 'i')) >= 0) {
            // hasError = true;
            // findWord = word;
            // break;
          // }
        }

        if (hasError === true) {
          error('Produk tidak diizinkan!')
        }

        return hasError === false;
      }

      $(document).ready(function() {
        fetchKataTerlarang();
      })
</script>
