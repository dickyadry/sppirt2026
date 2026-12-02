<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>backend/pimpinan-instansi">
                    <button type="button" class="btn btn-rounded btn-primary">
                        <span class="btn-icon-left text-primary"><i class="fa fa-arrow-left color-primary"></i></span>Back
                    </button>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        
        <?php $action = isset($data->id_user)?base_url().'backend/pimpinan-instansi/update/'.encrypt_decrypt('encrypt', $data->id_user):base_url().'backend/pimpinan-instansi/save'; ?>
        <form action="<?php echo $action ;?>" method="POST" onsubmit="return validateForm()">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Pimpinan Instansi</h4>
                <div class="dashboard_bar mr-2">
                    <button type="submit" class="btn btn-rounded btn-success">
                        <span class="btn-icon-left text-success"><i class="fa fa-check color-success"></i></span>Save
                    </button>
                </div>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
         
                    <!-- <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Role</label>
                            <select name="id_role" class="form-control" id="id_role" onchange="selectRole()" <?php if($this->userlog['id_role']==3 || $this->userlog['id_role']==5 || $this->userlog['id_role']==9){ ?> disabled <?php } ?>>
                                <?php foreach ($role as $key => $value) { ?>
                                    <option value="<?php echo $value->id_role; ?>" <?php if ((isset($data->id_role) && $data->id_role == $value->id_role) || (($this->userlog['id_role'] == '3' || $this->userlog['id_role'] == '5' || $this->userlog['id_role'] == '9') && ($this->userlog['id_role']==$value->id_role))) { ?> selected <?php } ?>><?php echo $value->role; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row form_balai">
                        <div class="form-group col-md-6">
                            <label>Balai</label>
                            <select name="id_balai" class="form-control" id="id_balai" onchange="selectBalai()">
                                <option value="">Pilih ...</option>
                                <?php foreach ($balai as $key => $value) { ?>
                                    <option value="<?php echo $value->id; ?>" <?php if ((isset($data->id_balai) && $data->id_balai == $value->id_role) || (($this->userlog['id_role'] == '3' || $this->userlog['id_role'] == '5' || $this->userlog['id_role'] == '9') && ($this->userlog['id_role']==$value->id_role))) { ?> selected <?php } ?>><?php echo $value->name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row form_pelaku_usaha form_dinkes">
                        <div class="form-group col-md-6">
                            <label>Provinsi</label>
                            <select name="id_prov" class="form-control" id="id_prov" onchange="selectProvinsi()">
                                <option value="">Pilih ...</option>
                                <?php foreach ($provinsi as $key => $value) { ?>
                                    <option value="<?php echo $value->id_prov; ?>" <?php if(isset($data->id_prov) && $data->id_prov==$value->id_prov){ ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6 form_pelaku_usaha box_kota">
                            <label>Kab/Kota</label>
                            <select name="id_kota" class="form-control" id="id_kota">
                                <?php if(isset($data->id_kota)){?> <option value="<?php echo $data->id_kota; ?>"></option> <?php } ?>
                            </select>
                        </div>
                    </div> -->
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nama Pimpinan <font color="red">*</font></label>
                            <input type="text" class="form-control" name="nama" value="<?php echo isset($data->nama)?$data->nama:''; ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>NIP <font color="red">*</font></label>
                            <input type="text" class="form-control" name="nip" value="<?php echo isset($data->nip)?$data->nip:''; ?>" onkeypress="return isNumber(event)" maxlength = "18">
                        </div>
                        <div class="form-group col-md-6">
                            <label>NIK</label>
                            <input type="text" class="form-control" name="nik" value="<?php echo isset($data->nik)?$data->nik:''; ?>" onkeypress="return isNumber(event)" maxlength = "16">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" name="jabatan" value="<?php echo isset($data->jabatan)?$data->jabatan:''; ?>">
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<script type="text/javascript">

    $('#checkAll').click(function () {    
         $('input:checkbox').prop('checked', this.checked);    
     });

    function validateForm(){

        var nama =  document.getElementsByName("nama")[0].value;
        var nip =  document.getElementsByName("nip")[0].value;

        if(nama=="" || nama==" " || nip=="" || nip==" "){
            Swal({
            type: 'error',
            title: 'Oops...',
            text: "Isian wajib tidak boleh kosong",
            });
            return false;
        }
        return true;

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
    
    function selectProvinsi(){

        var id_prov = $('#id_prov').val();
        var id_kota = $('#id_kota').val();

        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>load-kab-kota",
            data: JSON.stringify({ id_provinsi:id_prov, id_kab_kota:id_kota}),
            contentType: "application/json; charset=utf-8",
            dataType: 'json',
            success: function(res) {
                $('#id_kota').html(res.data)
            }

        })

    }

    function selectRole(){

        if($('#id_role').val()==2){

            $('.form_dinkes').show();
            $('.box_kota').show();
            $('.form_balai').show();

        }else if($('#id_role').val()==3 || $('#id_role').val()==4){

            $('.form_dinkes').show();
            $('.box_kota').show();
            $('.form_balai').hide();

            selectBalai();

        }else if($('#id_role').val()==5 || $('#id_role').val()==8){

            $('.form_dinkes').show();
            $('.box_kota').show();
            $('.form_balai').hide();

            selectBalai();

        }else if($('#id_role').val()==9){

            $('.form_dinkes').hide();
            $('.box_kota').hide();
            $('.form_balai').show();

            selectBalai();

        }else{

            $('.form_dinkes').hide();
            $('.box_kota').hide();
            $('.form_balai').hide();

        }

    }

    // function selectBalai(){

    //     if($('#id_balai').val()==""){
    //         $('#id_balai').val('')
    //         $('.form_dinkes').show();
    //     }else{
    //         $('.form_dinkes').hide();
    //     }

    // }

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