<link href="<?= base_url('assets/backend/public/') ?>vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<style type="text/css" media="screen">
  .form-isian {
    padding-top: 3px;
    padding-bottom: 3px;
    margin-top: 5px;
  }

  .label-keterangan {
    font-size: small;
  }
</style>

<main id="main">

  <!-- ======= Breadcrumbs ======= -->
  <section id="breadcrumbs" class="breadcrumbs">
    <div class="container">

      <ol>
        <li><a href="index.html">Home</a></li>
        <li>Registrasi</li>
      </ol>
      <h2>Registrasi Akun SPPIRT</h2>

    </div>
  </section><!-- End Breadcrumbs -->

  <!-- ======= Team Section ======= -->
  <section id="team" class="team">
    <div class="container" id="register">
      <div class="alert alert-success">
        <strong>Success! NIB TERVERIFIKASI.</strong> Data yang tampil di bawah ini adalah data berbasis NIB yang tersinkronasi dengan data dari sistem OSS. Mohon diisi dengan lengkap form ini untuk memudahkan Dinas Kesehatan dan PTSP dalam upaya koordinasi ke depannya.
      </div>

      <?php
      $message = $this->session->flashdata('message');
      if (isset($message)) {
      ?>
        <div class="alert alert-danger" role="alert">
          <?php echo $message; ?>
        </div>
      <?php } ?>
      <br>
      <form id="register-form" action="<?php echo base_url('action-register/' . $token); ?>" method="POST" class="auth-form">
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">NIB</label>
              <input type="text" name="nib" class="form-control form-isian" placeholder="NIB" value="<?php echo isset($data->nib) ? $data->nib : ''; ?>" readonly>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Nama Pelaku Usaha</label>
              <input type="text" name="nama_pelaku_usaha" readonly class="form-control form-isian" placeholder="Nama Pelaku Usaha" value="<?php echo isset($data->nama_penanggung_jwb) ? $data->nama_penanggung_jwb : ''; ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">NIK (Nomor KTP)</label>
              <input type="text" name="nik" readonly class="form-control form-isian" placeholder="Nomor KTP (NIK)" onchange="checkNIK()" value="<?php echo isset($data->nik_penanggung_jwb) ? $data->nik_penanggung_jwb : ''; ?>">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-control form-isian">
                <option value="">Pilih</option>
                <option value="L">Laki - Laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Nama Usaha <font color="red" class="label-keterangan"><i><sup>*</sup>Nama usaha perorangan sesuai dengan nama pelaku usaha</i></font></label>
              <input type="text" name="nama_usaha" class="form-control form-isian" placeholder="Nama" value="<?php echo isset($data->nama_perseroan) ? $data->nama_perseroan : ''; ?>" readonly>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">No. Whatsapp <font color="red" class="label-keterangan"><i><sup>*</sup>Gunakan nomor whatsapp yang aktif untuk verifikasi secara sistem</i></font></label>
              <input type="text" name="no_telp" class="form-control form-isian numeric" placeholder="Contoh: 08123456789" maxlength="13" value="<?php echo isset($phone) ? $phone : ''; ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Email <font color="red" class="label-keterangan"><i><sup>*</sup>Pastikan email aktif dan valid</i></font></label>
              <input type="text" name="email" class="form-control form-isian" placeholder="Email" value="<?php echo isset($data->email_user_proses) ? $data->email_user_proses : ''; ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Provinsi <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
              <select name="id_prov" class="form-control form-isian" id="id_provinsi" onchange="selectProvinsi()" required>
                <option value="">Pilih ...</option>
                <?php foreach ($provinsi as $key => $value) { ?>
                  <option value="<?php echo $value->id_prov; ?>" <?php if (isset($id_provinsi) && $id_provinsi == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Kabupaten/Kota <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
              <select name="id_kota" class="form-control form-isian" id="id_kab_kota" onchange="selectKota()">
                <option value="">Pilih ...</option>
                <?php if (isset($id_kota)) { ?> <option value="<?php echo $id_kota; ?>" selected><?php echo $id_kota; ?></option> <?php } ?>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Kecamatan <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
              <select name="id_kecamatan" class="form-control form-isian" id="id_kecamatan" onchange="selectKecamatan()">
                <option value="">Pilih ...</option>
                <?php if (isset($id_kecamatan)) { ?> <option value="<?php echo $id_kecamatan; ?>" selected><?php echo $id_kecamatan; ?></option> <?php } ?>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Desa <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
              <select name="id_desa" class="form-control form-isian" id="id_desa">
                <option value="">Pilih ...</option>
                <?php if (isset($id_desa)) { ?> <option value="<?php echo $id_desa; ?>" selected><?php echo $id_desa; ?></option> <?php } ?>
              </select>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="label">Alamat Usaha <font color="red" class="label-keterangan"><i style="background-color:yellow"><sup>*</sup>Mohon alamat dilengkapi detail sampai dengan kecamatan, kelurahan, RT dan RW untuk memudahkan petugas Dinas Kesehatan/ PTSP</i></font></label>
          <textarea name="alamat_usaha" class="form-control form-isian" rows="5" style="line-height: 1.3em;"><?php echo isset($data->alamat_penanggung_jwb) ? $data->alamat_penanggung_jwb : ''; ?></textarea>
        </div>
        <div class="form-group">
          <label class="label">Username <font color="red" class="label-keterangan"><i><sup>*</sup>NIB akan otomatis sebagai username</i></font></label>
          <input type="text" name="username" class="form-control" placeholder="Nama" value="<?php echo isset($data->nib) ? $data->nib : ''; ?>" readonly>
        </div>
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Password <font color="red" class="label-keterangan"><i><sup>*</sup>Password harus minimal 8 karakter, minimal mengandung satu huruf besar, terdiri dari kombinsasi huruf dan angka, minimal mengandung satu spesial karakter</i></font></label>
              <input type="password" name="password" class="form-control form-isian">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label class="label">Retype Password <font color="red" class="label-keterangan"><i><sup>*</sup><br>Ulangi isian password harus sama</i></font></label>
              <input type="password" name="re_password" class="form-control form-isian">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group">
              <br>
              <label class="label"><input type="checkbox" name="ceklist" id="ceklist" value="1"> 
                <font color="red" class="label-keterangan"><i><sup>*</sup></i></font>
                <font color="black" class="label-keterangan"><i>Saya menyatakan bahwa seluruh data yang saya berikan adalah benar, sesuai dengan kondisi sebenarnya, dan dapat dipertanggungjawabkan.</i></font></label>
            </div>
          </div>
        </div>
        <div class="mt-2 mb-2" id="error-recaptcha"></div>
        <div style="margin-top: 20px; margin-bottom: 20px">
          <?php echo $widget; ?>
          <?php echo $script; ?>
        </div>



        <button id="register" type="button" class="btn btn-success btn-block mb-6 mt-6" style="padding:10px;">
          Register
        </button>

      </form>
      <label for="username" class="bawah form-isian" style="margin-top: 20px;">Sudah punya akun? <a href="<?= base_url() ?>login">Login Disini</a></label>

    </div>
  </section><!-- End Team Section -->

</main><!-- End #main -->
<style>
  .input-error {
    border: 2px solid red;
    /* Warna border merah */
  }

  .input-error:focus {
    outline: none;
    /* Menghilangkan outline default */
    box-shadow: 0 0 5px red;
    /* Efek fokus */
  }
</style>
<script src="<?= base_url('assets/backend/public/') ?>vendor/sweetalert2/dist/sweetalert2.min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('.numeric').on('keypress', function(e) {
      // Allow only numbers (0-9)
      if (e.which < 48 || e.which > 57) {
        e.preventDefault(); // Prevent the keypress event if not a number
      }
    });


    $('#register').on('click', function() {
      const data = $('#register-form').serializeArray();
      var act = $('#register-form').attr('action');

      const checkbox = document.getElementById('ceklist');
      if (!checkbox.checked) {

        swal({
          type: 'error',
          title: 'Oops...',
          text: "Anda harus menyetujui pernyataan kebenaran data terlebih dahulu.",
        });
        return false;
      }
      
      $.ajax({
        type: "POST",
        url: act,
        data: data,
        dataType: "JSON",
        success: function(res) {
          // Hapus semua pesan kesalahan sebelumnya
          $('.form-group').find('.error').remove();
          $('.form-group').find('input, select, textarea').removeClass('input-error'); // Hapus kelas error dari semua field
          $('.g-recaptcha').find('.error').remove(); // Hapus kesalahan reCAPTCHA sebelumnya

          if (res.status === false) {
            // Flag untuk memastikan hanya satu pesan kesalahan reCAPTCHA ditambahkan
            var recaptchaErrorAdded = false;
            if (res.errors != null) {
              // Tampilkan pesan kesalahan di bawah field yang bermasalah
              $.each(res.errors, function(key, val) {
                if (val) {
                  var field = $('[name="' + key + '"]');
                  if (key === 'g-recaptcha-response' && !recaptchaErrorAdded) {
                    // Tampilkan kesalahan reCAPTCHA di bawah widget reCAPTCHA
                    $('.g-recaptcha').append('<div class="error" style="color:red;">' + val + '</div>');
                    recaptchaErrorAdded = true; // Tandai bahwa kesalahan reCAPTCHA telah ditambahkan
                  } else if (field.length) {
                    field.closest('.form-group').append('<div class="error" style="color:red;">' + val + '</div>');
                    field.addClass('input-error'); // Tambahkan kelas error
                  }
                }
              });
            } else {
              swal({
                type: 'error',
                title: 'Oops...',
                text: res.message,
              });
            }
          } else {
            console.log(res)
            // Lakukan tindakan jika registrasi berhasil
            swal({
              type: 'success',
              title: 'Success',
              text: res.message,
            });
            window.location.href = res.redirect;
          }
        }
      });
    });
  });




  function selectProvinsi() {

    var id_provinsi = $('#id_provinsi').val();
    var id_kab_kota = $('#id_kab_kota').val();

    selectKota();
    selectKecamatan();

    $.ajax({
      type: "POST",
      url: "<?php echo base_url(); ?>load-kab-kota",
      data: JSON.stringify({
        id_provinsi: id_provinsi,
        id_kab_kota: id_kab_kota
      }),
      contentType: "application/json; charset=utf-8",
      dataType: 'json',
      success: function(res) {
        $('#id_kab_kota').html(res.data)
      }

    })

  }

  function selectKota() {

    var id_kab_kota = $('#id_kab_kota').val();
    var id_kecamatan = $('#id_kecamatan').val();

    $.ajax({
      type: "POST",
      url: "<?php echo base_url(); ?>load-kecamatan",
      data: JSON.stringify({
        id_kab_kota: id_kab_kota,
        id_kecamatan: id_kecamatan
      }),
      contentType: "application/json; charset=utf-8",
      dataType: 'json',
      success: function(res) {
        $('#id_kecamatan').html(res.data)
      }

    })

  }

  function selectKecamatan() {

    var id_kecamatan = $('#id_kecamatan').val();
    var id_desa = $('#id_desa').val();

    $.ajax({
      type: "POST",
      url: "<?php echo base_url(); ?>load-desa",
      data: JSON.stringify({
        id_kecamatan: id_kecamatan,
        id_desa: id_desa
      }),
      contentType: "application/json; charset=utf-8",
      dataType: 'json',
      success: function(res) {
        $('#id_desa').html(res.data)
      }

    })

  }
  setTimeout(function() {
    selectProvinsi();
    // selectKota();
    // selectKecamatan();
  }, 100);
</script>

<?php if ($this->session->flashdata('error')) { ?>
  <script language='JavaScript'>
    swal({
      type: 'error',
      title: 'Oops...',
      text: "<?php echo $this->session->flashdata('error'); ?>",
    });
  </script>
<?php } else if ($this->session->flashdata('success')) { ?>
  <script language='JavaScript'>
    swal({
      type: 'success',
      title: 'Success',
      text: "<?php echo $this->session->flashdata('success'); ?>",
    });
  </script>
<?php } ?>