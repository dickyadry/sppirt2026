<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>backend/survei">
                    <button type="button" class="btn btn-rounded btn-primary">
                        <span class="btn-icon-left text-primary"><i class="fa fa-arrow-left color-primary"></i></span>Back
                    </button>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Survei</h4>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">

                    <form class="form-pengajuan-irtp" action="
                        <?php $action = isset($data->id)?base_url().'backend/survei/update/'.encrypt_decrypt('encrypt', $data->id):base_url().'backend/survei/save'; ?>
                        <?php echo $action; ?>" method="POST" onsubmit="return validateForm()">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="text-label">Nama Survei<font color="red">
                                            <sup> *</sup>
                                        </font>
                                    </label>
                                    <input type="text" name="nama_survei" id="nama_survei" class="form-control" value="<?php echo isset($data->nama_survei)?$data->nama_survei:''; ?>" required>
                                    <div class="nama_survei_error text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="text-label">Status <font color="red">
                                            <sup> *</sup>
                                        </font>
                                    </label>
                                    <select name="is_active" class="form-control">
                                        <option value="1" <?php if(isset($data->is_active) && $data->is_active==1){?> selected <?php } ?>>Active</option>
                                        <option value="0" <?php if(isset($data->is_active) && $data->is_active==0){?> selected <?php } ?>>Inactive</option>
                                    </select>
                                    <div class="is_active text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="text-label">Link <font color="red">
                                            <sup> *</sup>
                                        </font>
                                    </label>
                                    <input type="text" name="link" id="link" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link)?$data->link:''; ?>" required>
                                    <div class="link_ijazah_error text-danger"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:20px">
                            <button type="submit" class="btn btn-primary float-right">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript">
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

function isUrl(e) {

    var text = e.target.value;
    let val_1 = text.substring(0, 1); 
    let val_2 = text.substring(1, 2); 
    let val_3 = text.substring(2, 3); 
    let val_4 = text.substring(3, 4); 
    let val_5 = text.substring(4, 5); 
    let val_6 = text.substring(5, 6); 
    let val_7 = text.substring(6, 7); 

    var cek = true;

    if(val_1.toLowerCase()!='h' && val_1.toLowerCase()!=''){
      cek = false;
    }

    if(val_2.toLowerCase()!='t' && val_2.toLowerCase()!=''){
      cek = false;
    }

    if(val_3.toLowerCase()!='t' && val_3.toLowerCase()!=''){
      cek = false;
    }

    if(val_4.toLowerCase()!='p' && val_4.toLowerCase()!=''){
      cek = false;
    }

    if((val_5.toLowerCase()!=':' && val_5.toLowerCase()!='') && (val_5.toLowerCase()!='s' && val_5.toLowerCase()!='')){
      cek = false;
    }

    if((val_6.toLowerCase()!='/' && val_6.toLowerCase()!='') && (val_6.toLowerCase()!=':' && val_6.toLowerCase()!='')){
      cek = false;
    }

    if((val_7.toLowerCase()!='/' && val_7.toLowerCase()!='') && (val_7.toLowerCase()!='/' && val_7.toLowerCase()!='')){
      cek = false;
    }

    if(cek==false){
      e.target.value = "";
      Swal({
        type: 'error',
        title: 'Oops...',
        text: "url harus mengandung http:// atau https://",
      });
      return false;
    }

}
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