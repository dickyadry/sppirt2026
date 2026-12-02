<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>user">
                    <button type="button" class="btn btn-rounded btn-primary">
                        <span class="btn-icon-left text-primary"><i class="fa fa-arrow-left color-primary"></i></span>Back
                    </button>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        
        <div class="row">
            <div class="col-xl-12">
                <div class="card h-auto">
                    <div class="card-body">
                        <div class="profile-tab">
                            <div class="custom-tab-1">
                                <div class="tab-content">
                                    <div id="about-me" class="tab-pane fade active show" role="tabpanel">
                                        <div class="profile-personal-info">
                                            <h4 class="text-primary mb-4">Basic Information</h4>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">User Role <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->role_name)?$data->role_name:''; ?></span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Username <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->username)?$data->username:''; ?></span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Nama Lengkap <span class="pull-right">:</span></h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->nama)?$data->nama:''; ?></span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Email <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->email)?$data->email:''; ?></span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Nomor HP <span class="pull-right">:</span></h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->no_telp)?$data->no_telp:''; ?></span>
                                                </div>
                                            </div>
                                            <?php if($data->id_role == 1 || $data->id_role == 3 || $data->id_role == 4 || $data->id_role == 5  || $data->id_role == 8){ ?>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">PIC <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->pic)?$data->pic:''; ?></span>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <?php if(($data->id_role == 3 || $data->id_role == 4 || $data->id_role == 10) && empty($data->id_balai)){ ?>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Provinsi <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->nama_provinsi)?$data->nama_provinsi:''; ?></span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Kabupaten/Kota <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-9"><span><?php echo isset($data->nama_kota)?$data->nama_kota:''; ?></span>
                                                </div>
                                            </div>
                                            <?php } ?>
                                            <div class="row mb-2">
                                                <div class="col-3">
                                                    <h5 class="f-w-500">Status <span class="pull-right">:</span></h5>
                                                </div>
                                                <div class="col-9">
                                                    <?php if(isset($data->is_active) && $data->is_active=='1'){ ?>
                                                        <span class="badge badge-success">Active</span>
                                                    <?php }else if(isset($data->is_active) && $data->is_active=='0'){ ?>
                                                        <span class="badge badge-warning">Inactive</span>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <?php if($data->id_role == 2){ ?>
                                    <div class="profile-personal-info">
                                        <h4 class="text-primary mb-4">Detail Information</h4>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">NIB <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nib)?$data->nib:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Nama Pelaku Usaha <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_pelaku_usaha)?$data->nama_pelaku_usaha:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Nomor KTP (NIK)<span class="pull-right">:</span></h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nik)?$data->nik:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Nama Usaha <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_usaha)?$data->nama_usaha:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Provinsi <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_provinsi)?$data->nama_provinsi:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Kabupaten/Kota <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_kota)?$data->nama_kota:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Alamat Usaha<span class="pull-right">:</span></h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->alamat_usaha)?$data->alamat_usaha:''; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                    <?php if(($data->id_role == 5 || $data->id_role == 8  || $data->id_role == 9) && !empty($data->id_balai)){ ?>
                                    <div class="profile-personal-info">
                                        <h4 class="text-primary mb-4">Detail Balai</h4>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Balai <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_balai)?$data->nama_balai:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Provinsi <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9"><span><?php echo isset($data->nama_provinsi)?$data->nama_provinsi:''; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-3">
                                                <h5 class="f-w-500">Kabupaten/Kota <span class="pull-right">:</span>
                                                </h5>
                                            </div>
                                            <div class="col-9">
                                                <ul>
                                                    <?php foreach ($data->balai_detail as $key => $value) { ?>
                                                        <li>- <?php echo $value->nama; ?></li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  
    </div>
</div>

<script type="text/javascript">

    function validateForm(){

        var nama =  document.getElementsByName("nama")[0].value;
        var email =  document.getElementsByName("email")[0].value;
        var no_telp =  document.getElementsByName("no_telp")[0].value;
        var password =  document.getElementsByName("password")[0].value;
        var re_password =  document.getElementsByName("re_password")[0].value;

        if(nama=="" || nama==" " || email=="" || email==" " || no_telp=="" || no_telp==" "){
            Swal({
            type: 'error',
            title: 'Oops...',
            text: "Form tidak boleh kosong",
            });
            return false;
        }

        if(password.length<6){
            Swal({
            type: 'error',
            title: 'Oops...',
            text: "Password minimal 6 karakter",
            });
            return false;
        }

        if(password!=re_password){
            Swal({
            type: 'error',
            title: 'Oops...',
            text: "Password dan Ketik Ulang Password tidak sama",
            });
            return false;
        }

        return true;

    }
    
    function selectProvinsi(){

        var id_provinsi = $('#id_provinsi').val();
        var id_kab_kota = $('#id_kab_kota').val();

        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>load-kab-kota",
            data: JSON.stringify({ id_provinsi:id_provinsi, id_kab_kota:id_kab_kota}),
            contentType: "application/json; charset=utf-8",
            dataType: 'json',
            success: function(res) {
                $('#id_kab_kota').html(res.data)
            }

        })

    }

    function selectRole(){

        if($('#id_role').val()==2){
            $('.form_pelaku_usaha').show();
            $('.form_dinkes').show();
            $('.box_kota').show();
            $('.form_balai').show();
        }else if($('#id_role').val()==3 || $('#id_role').val()==4){
            $('.form_pelaku_usaha').hide();
            $('.form_dinkes').show();
            $('.box_kota').show();
            $('.form_balai').hide();

            selectBalai();

        }else if($('#id_role').val()==5 || $('#id_role').val()==8 || $('#id_role').val()==9){
            $('.form_pelaku_usaha').hide();
            $('.form_dinkes').show();
            $('.box_kota').hide();
            $('.form_balai').show();

            selectBalai();

        }else{
            $('.form_pelaku_usaha').hide();
            $('.form_dinkes').hide();
            $('.box_kota').hide();
            $('.form_balai').hide();

        }

        

    }

    function selectBalai(){

        if($('#id_balai').val()==""){
            $('#id_balai').val('')
            $('.form_dinkes').show();
        }else{
            $('.form_dinkes').hide();
        }

    }

    setTimeout(function() {
        selectRole()
        selectProvinsi();
    }, 100);
</script>

<style type="text/css">
    .swal2-select{
        display: none !important;
    }
</style>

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