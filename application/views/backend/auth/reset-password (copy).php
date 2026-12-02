<!DOCTYPE html>
<html lang="en" class="h-100">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Reset Password</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/images/favicon.png">
    <link href="<?php echo base_url(); ?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    
</head>

<body class="h-100" style="background: url('<?php echo base_url(); ?>assets/images/background-login.png');">
    <div style="margin-top: 150px;">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content" style="background: #FFF; color: #333 !important;">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h4 class="text-center mb-4" style="color: #666;">Silahkan masuk password baru anda</h4>

                                    <form method="post" action="<?php echo base_url('action-reset-password'); ?>/<?php echo $token; ?>">
                                        <div class="form-group">
                                            <label class="mb-1" style="color: #666;"><strong>Password</strong></label>
                                            <input type="text" name="password" class="form-control" placeholder="Password">
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1" style="color: #666;"><strong>Ketik Ulang Password</strong></label>
                                            <input type="text" name="re_password" class="form-control" placeholder="Ketik Ulang Password">
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn bg-primary text-white btn-block">Reset Password</button>
                                        </div>
                                    </form>

                                    <div class="new-account mt-3">
                                        <p style="color: #666;">Sudah punya akun? <a class="text-green" href="<?php echo base_url(); ?>login">Login disini</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->



    <!-- Required vendors -->
    <script src="<?php echo base_url(); ?>assets/vendor/global/global.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/vendor/sweetalert2/dist/sweetalert2.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/custom.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/deznav-init.js"></script>

    <?php if($this->session->flashdata('error')){ ?>
    <script language='JavaScript'>
        swal({
          type: 'error',
          title: 'Oops...',
          text: "<?php echo $this->session->flashdata('error'); ?>",
        });
    </script>
    <?php }else if($this->session->flashdata('success')){ ?>
    <script language='JavaScript'>
        swal({
          type: 'success',
          title: 'Success',
          text: "<?php echo $this->session->flashdata('success'); ?>",
        });
    </script>
    <?php } ?>

</body>


</html>