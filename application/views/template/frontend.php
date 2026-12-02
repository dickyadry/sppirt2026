
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $title; ?></title>
  <meta name="description" content="Aplikasi SPPIRT BPOM Terintegrasi Sistem OSS Kementerian Maritim dan Investasi" >
  <meta name="keywords" content="SPPIRT, OSS, BPOM, BKPM, Kementerian Maves, Kementerian Investasi, Badan POM">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/backend/public/') ?>/images/favicon.png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url() ?>assets/frontend/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/frontend/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/frontend/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/frontend/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/frontend/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>assets/frontend/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="<?= base_url('assets/backend/public/') ?>/vendor/toastr/css/toastr.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/backend/public/select2/css/select2.min.css">
  <link href="<?= base_url('assets/backend/public/') ?>vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" type="text/css" />
  <!-- Template Main CSS File -->
  
  <link href="<?= base_url() ?>assets/frontend/css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.27.0/dist/apexcharts.min.js"></script>


  <!-- =======================================================
  * Template Name: Eterna - v2.2.1
  * Template URL: https://bootstrapmade.com/eterna-free-multipurpose-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  <script>
    var base_url = "<?= base_url() ?>";
  </script>
  <style>
    .float{
      position:fixed;
      width:140px;
      height:50px;
      bottom:90px;
      right:40px;
      background-color:#25d366;
      color:#FFF;
      border-radius:20px;
      text-align:center;
      font-size:20px;
      box-shadow: 2px 2px 3px #999;
      z-index:100;
    }

    .my-float{
      margin-top:16px;
    }
    .img-fluid {
      border-radius: 10px;
    }

    .card-header {
      background-color: rgb(79 187 192 / 14%);
    }

    #footer .footer-top h4 {
      color: #FFCC00;
    }

    .star {
            color: gray;
            cursor: pointer;
        }
    .star.active {
        color: yellow;
    }

    #chart{
      background-color: #FFF;
      margin-right: 80px;
      border-radius: 15px;
    }


  </style>

</head>

<body>
  <script src="<?= base_url() ?>assets/frontend/vendor/jquery/jquery.min.js"></script>
  <!-- ======= Top Bar ======= -->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container d-flex">
      <div class="contact-info mr-auto">
        <i class="icofont-envelope"></i><a href="mailto:
subditp3d.pmpu@gmail.com">
          subditp3d.pmpu@gmail.com</a>
        <i class="icofont-phone"></i> (+62) 21 42878701 / 42875738
      </div>
      <!-- <div class="social-links">
        <a href="#" class="twitter"><i class="icofont-twitter"></i></a>
        <a href="#" class="facebook"><i class="icofont-facebook"></i></a>
        <a href="#" class="instagram"><i class="icofont-instagram"></i></a>
        <a href="#" class="skype"><i class="icofont-skype"></i></a>
        <a href="#" class="linkedin"><i class="icofont-linkedin"></i></i></a>
      </div> -->
    </div>
  </section>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container d-flex">

      <div class="logo mr-auto">

        <a href="<?= base_url(''); ?>">
          <img src="<?= base_url() ?>assets/frontend/img/logoSPPIRT.png" alt="" class="img-fluid">
        </a>
      </div>

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <?php $parents = getMenuFrontEnd(0) ?>
            <?php 
              $segs = $this->uri->segment_array();
              $totalSegs = count($segs);
              $link = '';
              for ($i = 1; $i <= $totalSegs; $i++) {
                  if ($segs[$i] === $segs[$totalSegs]) {
                      $link .= $segs[$i];
                  } else {
                      $link .= $segs[$i] . "/";
                  }
              }
             ?>
          <?php foreach ($parents as $parent): ?>



            <?php $childs = getMenuFrontEnd($parent['id_menu']) ?>
            <?php if ($parent['menu_flag_link'] == 1): ?>
              <li class="<?= $link == $parent['menu_url'] ? 'active' : '' ?>"><a href="<?= base_url().$parent['menu_url'] ?>"><?= $parent['nama_menu'] ?></a></li>
            <?php else: ?>
              <li class="drop-down"><a href="#"><?= $parent['nama_menu'] ?></a>
                <ul>
                  <?php foreach ($childs as $child): ?>
                    <li><a href="<?= $child['menu_url'] ?>"><?= $child['nama_menu'] ?></a></li>
                  <?php endforeach ?>
                </ul>
              </li>
            <?php endif ?>
          <?php endforeach ?>

          <!-- <li class="drop-down"><a href="#">About</a>
            <ul>
              <li><a href="about.html">About Us</a></li>
              <li><a href="team.html">Team</a></li>

              <li class="drop-down"><a href="#">Drop Down 2</a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
            </ul>
          </li> -->
<!-- 
          <li><a href="<?= base_url() ?>regulasi">Regulasi</a></li>
          <li><a href="<?= base_url() ?>panduan">Panduan</a></li>
          <li><a href="<?= base_url() ?>kontak">Kontak</a></li>
          <li><a href="<?= base_url() ?>berita">Berita</a></li>
          <li><a href="<?= base_url() ?>galeri">Galeri</a></li>
          <li><a href="<?= base_url() ?>faq">FAQ</a></li> -->
          <li><a class="btn btn-primary" 
          style="
            margin-left: 30px;
            margin-top: 4px;
            padding: 10px 30px;
            color: white;
            background-color: #FFCC00;
            border: none;" href="<?= base_url('sppirt-fe/#/login') ?>">Log In</a></li>


        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- End Header -->
  <!-- <div>
    <marquee>
      <font color="red" face="courier new"><b>&raquo; INFO PENTING:</b> Aplikasi SPPIRT akan dilakukan MAINTENANCE terkait major updating fitur pengawasan pada <b>Hari Sabtu s/d Senin, 21-23 Januari 2023</b>, sehingga layanan pada aplikasi SPPIRT akan dihentikan sementara.. Aplikasi SPPIRT dapat diakses kembali pada hari Selasa, 24 Januari 2023...</font>
    </marquee>
  </div> -->


  <?= $contents ?>

  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-links">
            <img src="<?= base_url() ?>assets/frontend/img/logo_footer.png" alt="" class="mb-3" style="width: 240px; height:auto">
            <p style="text-align: justify;">
              Aplikasi SPPIRT Badan POM Republik Indonesia telah terintegrasi dengan Sistem OSS (One Single Submission) Kementerian Perekonomian dan Investasi. NIB menjadi kunci utama agar pelaku usaha dapat mendaftarkan produknya pada aplikasi SPPIRT ini. Apabila belum memiliki NIB silahkan untuk mendaftar pada sistem OSS terlebih dahulu.
            </p>
            <hr style="color: #FFF; background-color: #FFF;">
            <?php 

              // Generate atau ambil device token
              $deviceToken = $this->input->cookie('sppirt_device_token', TRUE);

              if (!$deviceToken || !preg_match('/^[a-f0-9]{64}$/', $deviceToken)) {
                $deviceToken = bin2hex(random_bytes(32));

                $this->input->set_cookie(
                  'sppirt_device_token',
                  $deviceToken,
                  31536000,
                  '',
                  '/',
                  '',
                  is_https(),
                  TRUE
                );
              }

              // Cek apakah device sudah pernah mengisi polling
              $existingPolling = $this->db
                ->where('device_token', $deviceToken)
                ->get('tb_polling')
                ->row();

              $hasPolled = $existingPolling !== NULL;

              if ($hasPolled) {
                  ?> 
                    <h4 class="footheader">Hasil Polling</h4>
                    <ul>
                      <li>
                        <i class="bx bxs-star"></i>5
                        <div class="progress w-100 ml-2" role="progressbar" aria-label="polling rate" aria-valuenow="<?= $chartData["bintang5"]/$pollingCount*100 ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar bg-info text-dark font-weight-bold" style="width: <?= $chartData["bintang5"]/$pollingCount*100 ?>%"><?= floor($chartData["bintang5"]/$pollingCount*100) . "%" ?></div>
                        </div>
                      </li>
                       <li>
                        <i class="bx bxs-star"></i>4
                        <div class="progress w-100 ml-2" role="progressbar" aria-label="polling rate" aria-valuenow="<?= $chartData["bintang4"]/$pollingCount*100 ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar bg-info text-dark font-weight-bold" style="width: <?= $chartData["bintang4"]/$pollingCount*100 ?>%"><?= floor($chartData["bintang4"]/$pollingCount*100) . "%" ?></div>
                        </div>
                      </li>
                      <li>
                        <i class="bx bxs-star"></i>3
                        <div class="progress w-100 ml-2" role="progressbar" aria-label="polling rate" aria-valuenow="<?= $chartData["bintang3"]/$pollingCount*100 ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar bg-info text-dark font-weight-bold" style="width: <?= $chartData["bintang3"]/$pollingCount*100 ?>%"><?= floor($chartData["bintang3"]/$pollingCount*100) . "%" ?></div>
                        </div>
                      </li>
                      <li>
                        <i class="bx bxs-star"></i>2
                        <div class="progress w-100 ml-2" role="progressbar" aria-label="polling rate" aria-valuenow="<?= $chartData["bintang2"]/$pollingCount*100 ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar bg-info text-dark font-weight-bold" style="width: <?= $chartData["bintang2"]/$pollingCount*100 ?>%"><?= floor($chartData["bintang2"]/$pollingCount*100) . "%" ?></div>
                        </div>
                      </li>
                      <li>
                        <i class="bx bxs-star"></i>1
                        <div class="progress w-100 ml-2" role="progressbar" aria-label="polling rate" aria-valuenow="<?= $chartData["bintang1"]/$pollingCount*100 ?>" aria-valuemin="0" aria-valuemax="100">
                          <div class="progress-bar bg-info text-dark font-weight-bold" style="width: <?= $chartData["bintang1"]/$pollingCount*100 ?>%"><?= floor($chartData["bintang1"]/$pollingCount*100) . "%" ?></div>
                        </div>
                      </li>
                    </ul>
                    <!-- <i>*) Jumlah responden: <?php echo number_format($pollingCount + 251378, 0, ",", ".") ?> orang</i> -->
                  <?php } else { ?>
                  <div class="stars" data-input="polling">
                      <p>Menurut Anda, bagaimana tampilan, fitur, dan isi konten dari Website SPPIRT ini?</p>
                      <div id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none;">
                          <strong>Success!</strong> Selamat Anda telah mengisi survei.
                      </div>
                      <span class="star" data-value="1"><i class="fa fa-star fa-3x"></i></span>
                      <span class="star" data-value="2"><i class="fa fa-star fa-3x"></i></span>
                      <span class="star" data-value="3"><i class="fa fa-star fa-3x"></i></span>
                      <span class="star" data-value="4"><i class="fa fa-star fa-3x"></i></span>
                      <span class="star" data-value="5"><i class="fa fa-star fa-3x"></i></span>
                      <input type="hidden" name="polling" id="polling" value="0">
                  </div>
                  <input type="hidden" name="ip" id="ip" value="<?= $ip; ?>">
                  <div class="input-group mt-3">
                      <input type="email" name="email" id="email" class="form-control" placeholder="example@gmail.com" aria-label="email" aria-describedby="button-addon2" required>
                  </div>
                  <!-- <div class="input-group mt-3">
                      <textarea name="masukan" id="masukan" class="form-control" placeholder="Masukan anda untuk aplikasi ini" aria-label="masukan" aria-describedby="button-addon2" required></textarea>
                  </div> -->


                  <div class="input-group mt-3">
                      <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Catatan..." aria-label="Catatan..." aria-describedby="button-addon2" required>
                  </div>

                  <div style="margin-top: 20px; margin-bottom: 20px">
                      <?php echo $this->recaptcha->getWidget(); ?>
                      <?php echo $this->recaptcha->getScriptTag(); ?>
                  </div>

                  <div class="input-group mt-3">
                      <button class="btn btn-primary" type="button" id="kirimPenilaian">Kirim</button>
                  </div>

                  <?php } ?>
            
          </div>
          <div class="col-lg-4 col-md-6 footer-links">
            <h4 class="footheader">Informasi Terkait</h4>
            <p>
              Silahkan klik link di bawah ini apabila ingin mengetahui informasi lain yang berkaitan dengan Aplikasi SPPIRT BPOM.
            </p>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a target="_blank" href="https://pom.go.id">Website BPOM RI</a></li>
              <li><i class="bx bx-chevron-right"></i> <a target="_blank" href="https://oss.go.id">Sistem OSS</a></li>
              <li><i class="bx bx-chevron-right"></i> <a target="_blank" href="https://jdih.pom.go.id">Peraturan (JDIH BPOM RI)</a></li>  
            </ul>
            <h4 class="footheader mt-4">Statistik Pengunjung</h4>
            <ul>
              <li><i class="bx bxs-group"></i><span class="font-weight-bold mx-1"><?= number_format($totalPengunjungAll, 0, ",", "."); ?></span> Total pengunjung</li>
              <li><i class="bx bxs-user-check"></i><span class="font-weight-bold mx-1"><?= number_format($totalPengunjungToday, 0, ",", "."); ?></span> Pengunjung hari ini</li>           
              <li><i class="bx bxs-user"></i><span class="font-weight-bold mx-1"><?= number_format($totalPengunjungKemarin, 0, ",", "."); ?></span> Pengunjung kemarin</li>           
            </ul>
          </div>

          <div class="col-lg-4 col-md-6 footer-links">
            <h4 class="footheader">Statistik Pengajuan SPPIRT</h4>
            <ul>
                <li><i class="bx bxs-file"></i><span class="font-weight-bold mx-1" id="total_pengajuan">0</span>Total Pengajuan</li>
                <li><i class="bx bxs-file"></i><span class="font-weight-bold mx-1" id="total_terbit">0</span>Total SPPIRT Diterbitkan</li>           
                <li><i class="bx bxs-file"></i><span class="font-weight-bold mx-1" id="total_ditangguhkan">0</span>Total SPPIRT Dicabut </li>           
            </ul>
            <span id="data_update"></span>
            <h4 class="footheader mt-4">ALAMAT KAMI</h4>
            <p>
              Direktorat Pemberdayaan Masyarakat dan Pelaku Usaha. Badan Pengawas Obat dan Makanan Republik Indonesia, Jl. Percetakan Negara No. 23 Jakarta Pusat 10560
            </p>
            <p>
              Anda dapat menghubungi kami pada hari kerja (senin s/d jum'at) melalui beberapa kontak berikut ini.
            </p>
            <ul>
              <li><i class="bx bx-phone-call mr-1"></i><a href="tel:622142878701">(+62) 21 42878701 / 42875738</a></li>
              <li><i class="bx bx-mail-send mr-1"></i> <a href="mailto:subditp3d.pmpu@gmail.com">subditp3d.pmpu@gmail.com</a></li>
            </ul>
          </div>
          <!-- <div class="col-lg-3 col-md-6 footer-links">
            <h4>SPPIRT CENTER</h4>
            <p>
              Anda dapat menghubungi kami pada hari kerja (senin s/d jum'at) melalui beberapa kontak berikut ini.
            </p>
            <ul>
              <li><i class="bx bx-phone-call mr-1"></i>(+62) 21 42878701 / 42875738</li>
              <li><i class="bx bx-mail-send mr-1"></i> <a href="#">subditp3d.pmpu@gmail.com</a></li>
            </ul>
          </div> -->

          <!-- <div class="col-lg-4 col-md-6 footer-contact">
            <h4>ALAMAT KAMI</h4>
            <p>
              Direktorat Pemberdayaan Masyarakat dan Pelaku Usaha. Badan Pengawas Obat dan Makanan Republik Indonesia, Jl. Percetakan Negara No. 23 Jakarta Pusat 10560
            </p>
            <p>
              Anda dapat menghubungi kami pada hari kerja (senin s/d jum'at) melalui beberapa kontak berikut ini.
            </p>
            <ul>
              <li><i class="bx bx-phone-call mr-1"></i><a href="tel:622142878701">(+62) 21 42878701 / 42875738</a></li>
              <li><i class="bx bx-mail-send mr-1"></i> <a href="mailto:subditp3d.pmpu@gmail.com">subditp3d.pmpu@gmail.com</a></li>
            </ul>

          </div> -->

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        Copyright &copy; 2021 - <?= date('Y'); ?> :: <strong><span>Aplikasi SPPIRT BPOM RI Terintegrasi OSS</span></strong>. All Rights Reserved.
      </div>
      <div class="credits">
        Powered by <a href="https://www.pom.go.id">Badan POM Republik Indonesia</a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <!-- <a href="<?php echo base_url("cek-sppirt") ?>" class="btn btn-warning rounded-pill check-sppirt"><i class="icofont-search-2"></i> Cek SPPIRT</a> -->
  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <div class="floating-container">
  <div class="floating-button">+</div>
  <div class="element-container">

   
      <span class="float-element tex">
      <a href="https://wa.me/628981187000?text=Hallo Chatbot..%20Mau tanya-tanya ya.." target="_blank">
        <i class="fa fa-whatsapp"> WA Chatbot</i>
      </a>
      </span>
      <span class="float-element">
        <a href="<?php echo base_url("cek-sppirt") ?>"><i class="icofont-search-2"> Cek SPPIRT</i></a>
    </span>
    </span>
      <span class="float-element">
        <a href="<?php echo base_url("kbli") ?>"><i class="icofont-list"> Cari KBLI</i></a>
    </span>
  </div>
</div>

  <!-- Vendor JS Files -->
  <script src="<?= base_url() ?>assets/frontend/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/php-email-form/validate.js"></script>
  <script src="<?= base_url('assets/backend/public/') ?>/vendor/toastr/js/toastr.min.js" type="text/javascript"></script>
  <script src="<?= base_url('assets/backend/public/') ?>/js/plugins-init/toastr-init.js" type="text/javascript"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/jquery-sticky/jquery.sticky.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/waypoints/jquery.waypoints.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/counterup/counterup.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="<?= base_url() ?>assets/frontend/vendor/venobox/venobox.min.js"></script>

  <!-- Template Main JS File -->
  <script src="<?= base_url() ?>assets/frontend/js/main.js"></script>

  <!--Start of Tawk.to Script-->
<script type="text/javascript">

 // dioffkan dulu sementara agar tidak berat load nya         
$(document).ready(function(){
    $.ajax({
        url: '<?= base_url('loadCounterDashboard') ?>',
        type: 'GET',
        dataType: 'json',
        beforeSend: function() {
            // Set semua elemen dengan loading sebelum request berjalan
            $('#total_pengajuan, #total_terbit, #total_ditangguhkan, #data_update').html('<i class="bx bx-loader bx-spin"></i>');
        },
        success: function(response) {
            $('#total_pengajuan').html(response.total_pengajuan);
            $('#total_terbit').html(response.total_terbit);
            $('#total_ditangguhkan').html(response.total_ditangguhkan);
            $('#data_update').html(response.data_update);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', errorThrown);
            $('#total_pengajuan').html('0');
            $('#total_terbit').html('0');
            $('#total_ditangguhkan').html('0');
            $('#data_update').html('');
        }
    });
});


var Tawk_API = Tawk_API || {},
    Tawk_LoadStart = new Date();
(
    function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/5befb84c40105007f378688a/default';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    }
)
();
</script>

<script type="text/javascript">
$("#kirimPenilaian").prop('disabled', true);

$(".star").click(function () {
    var value = $(this).data("value");
    var inputName = $(this).parent().data("input");
    $(this).parent().children(".star").removeClass("active");
    for (var i = 1; i <= value; i++) {
        $(this).parent().children("[data-value='" + i + "']").addClass("active");
    }
    $("#" + inputName).val(value);

    if (value > 0 && $("#catatan").val().trim() !== '' && $("#email").val().trim() !== '') {
        $("#kirimPenilaian").prop('disabled', false);
    } else {
        $("#kirimPenilaian").prop('disabled', true);
    }
});

$("#catatan").on('input', function () {
    var polling = $("#polling").val();
    var email = $("#email").val();
    var catatan = $(this).val();

    if (polling > 0 && catatan.trim() !== '' && email.trim() !== '') {
        $("#kirimPenilaian").prop('disabled', false);
    } else {
        $("#kirimPenilaian").prop('disabled', true);
    }
});

$("#email").on('input', function () {
    var polling = $("#polling").val();
    var catatan = $("#catatan").val();
    var email = $(this).val();

    console.log(catatan.trim());
    
    if (polling > 0 && catatan.trim() !== '' && email.trim() !== '') {
        $("#kirimPenilaian").prop('disabled', false);
    } else {
        $("#kirimPenilaian").prop('disabled', true);
    }
});


$("#kirimPenilaian").click(function () {
    var polling = $("#polling").val();
    var catatan = $("#catatan").val();
    var email = $("#email").val();

    // Validasi email
    if (!isValidEmail(email)) {
        swal({
            type: 'error',
            title: "Oops...",
            text: "Format email tidak sesuai",
        });
        return false;
    }

    // Validasi rating
    if (polling <= 0) {
        swal({
            type: 'error',
            title: "Oops...",
            text: "Silakan pilih rating terlebih dahulu",
        });
        return false;
    }

    // Validasi catatan
    if (catatan.trim() === '') {
        swal({
            type: 'error',
            title: "Oops...",
            text: "Catatan wajib diisi",
        });
        return false;
    }

    // Ambil response CAPTCHA
    var captchaResponse = grecaptcha.getResponse();

    if (!captchaResponse) {
        swal({
            type: 'error',
            title: "Oops...",
            text: "Silakan verifikasi CAPTCHA terlebih dahulu",
        });
        return false;
    }

    $.ajax({
        url: '<?= base_url('home/submitPolling') ?>',
        method: 'POST',
        dataType: 'json',
        data: {
            polling: polling,
            catatan: catatan,
            email: email,
            'g-recaptcha-response': captchaResponse
        },
        beforeSend: function () {
            $("#kirimPenilaian").prop('disabled', true);
        },
        success: function (response) {
            if (response.status === 'success') {
                $(".stars .star").removeClass("active");
                $("#polling").val(0);
                $("#catatan").val('');
                $("#email").val('');

                $("#successAlert").show();

                setTimeout(function () {
                    $("#successAlert").hide();
                    window.location.reload();
                }, 4000);
            } else {
                swal({
                    type: 'error',
                    title: "Oops...",
                    text: response.message
                });

                grecaptcha.reset();
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);

            swal({
                type: 'error',
                title: "Oops...",
                text: "Terjadi kesalahan saat mengirim penilaian."
            });

            grecaptcha.reset();
        },
        complete: function () {
            $("#kirimPenilaian").prop('disabled', false);
        }
    });

    return false;
});


function isValidEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

function sukses(msg) {
        toastr.success(msg, "Berhasil dikirim", {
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
</script>
<!--End of Tawk.to Script-->
<script src="<?= base_url('assets/backend/public/') ?>/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<!-- <a href="https://wa.me/62895622134433?text=Hallo..%20Saya%20ingin%20bertanya%20tentang%20SPPIRT.." class="float" target="_blank">
<i class="fa fa-whatsapp my-float"> Chatbot</i>
</a> -->

</body>

</html>
