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
        
        <?php $action = isset($data->id)?base_url().'user/update/'.encrypt_decrypt('encrypt', $data->id_user):base_url().'user/save'; ?>
        <form action="<?php echo $action ;?>" method="POST" onsubmit="return validateForm()">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form User</h4>
                <div class="dashboard_bar mr-2">
                    <button type="submit" class="btn btn-rounded btn-success">
                        <span class="btn-icon-left text-success"><i class="fa fa-check color-success"></i></span>Save
                    </button>
                </div>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>User Role <font color="red"><sup> *</sup></font></label>
                            <select class="form-control" id="id_role" name="id_role" onchange="selectRole()">
                                <?php foreach($user_role as $key => $value){ ?>
                                    <option value="<?php echo $value->id_role; ?>" <?php if(isset($data->id_role) && $data->id_role==$value->id_role){?> selected <?php } ?>><?php echo $value->role; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Status</label>
                            <select class="form-control" name="is_active">
                                    <option value="1" <?php if(isset($data->is_active) && $data->is_active=='1'){ ?>selected<?php } ?>>ACTIVE</option>
                                    <option value="0" <?php if(isset($data->is_active) && $data->is_active=='0'){ ?>selected<?php } ?>>INACTIVE</option>
                            </select>
                        </div>
                        
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Username <font color="red"><sup> *</sup></font></label>
                            <input type="text" class="form-control" name="username" value="<?php echo isset($data->username)?$data->username:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nama lengkap <font color="red"><sup> *</sup></font></label>
                            <input type="text" class="form-control" name="nama" value="<?php echo isset($data->nama)?$data->nama:''; ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Email</label>
                            <input type="text" class="form-control" name="email" value="<?php echo isset($data->email)?$data->email:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nomor HP <font color="red"><sup> *</sup></font></label>
                            <input type="text" class="form-control" name="no_telp" value="<?php echo isset($data->no_telp)?$data->no_telp:''; ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Mode User</label>
                            <select class="form-control" name="mode_user">
                                    <option value="FULL ACCESS" <?php if(isset($data->mode_user) && $data->mode_user=='FULL ACCESS'){ ?>selected<?php } ?>>FULL ACCESS</option>
                                    <option value="VIEW ONLY" <?php if(isset($data->mode_user) && $data->mode_user=='VIEW ONLY'){ ?>selected<?php } ?>>VIEW ONLY</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row form_pic">
                        <div class="form-group col-md-6">
                            <label>PIC</label>
                            <input type="text" class="form-control" name="pic" value="<?php echo isset($data->pic)?$data->pic:''; ?>">
                        </div>
                        <!-- <div class="form-group col-md-6">
                            <label>Pimpinan Instansi</label>
                            <input type="text" class="form-control" name="pimpinan_instansi" value="<?php echo isset($data->pimpinan_instansi)?$data->pimpinan_instansi:''; ?>">
                        </div> -->
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Password <font color="red"><sup> *</sup></font></label>
                            <input type="password" class="form-control" name="password">
                            <br>
                            <font color="red" class="label-keterangan"><i>
                                - Password harus minimal 8 karakter<br>
                                - Password minimal mengandung satu huruf besar<br>
                                - Password terdiri dari kombinsasi huruf dan angka<br>
                                - Password minimal mengandung satu spesial karakter</i>
                            </font>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Re Password <font color="red"><sup> *</sup></font></label>
                            <input type="password" class="form-control" name="re_password">
                        </div>
                    </div>

                    <hr class="form_pelaku_usaha">

                    <div class="form-row form_pelaku_usaha">
                        <div class="form-group col-md-6">
                            <label>NIB</label>
                            <input type="text" class="form-control" name="nib" value="<?php echo isset($data->nib)?$data->nib:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nama Pelaku Usaha</label>
                            <input type="text" class="form-control" name="nama_pelaku_usaha" value="<?php echo isset($data->nama_pelaku_usaha)?$data->nama_pelaku_usaha:''; ?>">
                        </div>
                    </div>
                    <div class="form-row form_pelaku_usaha">
                        <div class="form-group col-md-6">
                            <label>Nomor KTP (NIK)</label>
                            <input type="text" class="form-control" name="nik" value="<?php echo isset($data->nik)?$data->nik:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Nama Usaha</label>
                            <input type="text" class="form-control" name="nama_usaha" value="<?php echo isset($data->nama_usaha)?$data->nama_usaha:''; ?>">
                        </div>
                    </div>

                    <div class="form-row form_balai">
                        <div class="form-group col-md-6">
                            <label>Balai</label>
                            <select name="id_balai" class="form-control" id="id_balai" onchange="selectBalai()">
                                <option value="">Pilih ...</option>
                                <?php foreach ($balai as $key => $value) { ?>
                                    <option value="<?php echo $value->id; ?>" <?php if(isset($data->id_balai) && $data->id_balai==$value->id){ ?> selected <?php } ?>><?php echo $value->name; ?></option>
                                <?php } ?>
                            </select>

                        </div>
                    </div>

                    <div class="form-row form_pelaku_usaha form_dinkes">
                        <div class="form-group col-md-6">
                            <label>Provinsi</label>
                            <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()">
                                <option value="">Pilih ...</option>
                                <?php foreach ($provinsi as $key => $value) { ?>
                                    <option value="<?php echo $value->id_prov; ?>" <?php if(isset($data->id_prov) && $data->id_prov==$value->id_prov){ ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                                <?php } ?>
                            </select>

                        </div>
                        <div class="form-group col-md-6 form_pelaku_usaha box_kota">
                            <label>Kab/Kota</label>
                            <select name="id_kota" class="form-control" id="id_kab_kota">
                                <?php if(isset($data->id_kota)){?> <option value="<?php echo $data->id_kota; ?>"></option> <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row form_pelaku_usaha">
                        <div class="form-group col-md-12">
                            <label>Alamat Usaha</label>
                            <textarea class="form-control" name="alamat_usaha"><?php echo isset($data->alamat_usaha)?$data->alamat_usaha:''; ?></textarea>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </form>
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


        if($('#id_role').val()==1 || $('#id_role').val()==3 || $('#id_role').val()==4 || $('#id_role').val()==5 || $('#id_role').val()==8){
            $('.form_pic').show();
        }else{
            $('.form_pic').hide();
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