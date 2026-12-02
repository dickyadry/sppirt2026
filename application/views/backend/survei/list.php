<style>
/* Base Container */
.radio-modern {
  display: flex;
  align-items: center;
  gap: 10px;
  font-family: Arial, sans-serif;
  cursor: pointer;
  position: relative;
  padding: 6px 0;
  user-select: none;
}

/* Hide default radio */
.radio-modern input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

/* Radio circle */
.radio-check {
  width: 26px;
  height: 26px;
  border: 3px solid #ccc; /* default border */
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  box-sizing: border-box;
  transition: border-color 0.25s ease;
}

/* Inner dot (default hidden) */
.radio-check::after {
  content: "";
  width: 14px;
  height: 14px;
  border-radius: 50%;
  background: transparent;
  transform: scale(0);
  transition: transform 0.25s ease, background 0.25s ease;
}

/* ================= COLOR VARIANTS ================= */

/* RED */
.radio-red .radio-check {
  border-color: #e53935;
}
.radio-red input:checked ~ .radio-check {
  border-color: #e53935;
}
.radio-red input:checked ~ .radio-check::after {
  background: #e53935;
  transform: scale(1);
}

/* GREEN */
.radio-green .radio-check {
  border-color: #2ecc71;
}
.radio-green input:checked ~ .radio-check {
  border-color: #2ecc71;
}
.radio-green input:checked ~ .radio-check::after {
  background: #2ecc71;
  transform: scale(1);
}

/* BLUE (opsional) */
.radio-blue .radio-check {
  border-color: #2980b9;
}
.radio-blue input:checked ~ .radio-check {
  border-color: #2980b9;
}
.radio-blue input:checked ~ .radio-check::after {
  background: #2980b9;
  transform: scale(1);
}



</style>
<div class="row"> 
     
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-4">
                    <label>&nbsp;</label>
                    <input type="text" class="form-control" name="q" value="<?php echo !empty($q)?$q:''; ?>" placeholder="Serach...">
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
                <div class="form-group col-md-4">
                    <label>&nbsp;</label>
                </div>
           
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/survei/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-plus" style="margin-right: 6px;"></i> Add Link Survei</button>
                    </a>
                </div>

            </div>
        </form>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Link Survei</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Survei</th>
                                <th>Status</th>
                                <th>Link</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value->nama_survei; ?></td>
                                <td>

                                    <label class="radio-modern <?php if($value->is_active=='1'){ ?>radio-green<?php }else{ ?>radio-red<?php } ?>">
                                        <input id="radio_box_id_<?php echo encrypt_decrypt('encrypt',$value->id); ?>" type="radio" name="status[<?php echo encrypt_decrypt('encrypt',$value->id); ?>]" value="1" <?php  echo $value->is_active == 1 ? 'checked' : '' ?> onchange='selectStatus("<?php echo encrypt_decrypt('encrypt',$value->id); ?>")'>
                                        <span class="radio-check"></span> 
                                        <?php if($value->is_active=='1'){ ?>
                                            Active
                                        <?php }else if($value->is_active=='0'){ ?>
                                            Inactive
                                        <?php } ?>
                                    </label>

                                </td>
                                <td>
                                    <div style="width:160px"></div>
                                    <?php if(!empty($value->link)){ ?>
                                    <a href="<?php echo $value->link; ?>" target="_blank">
                                        <button type="button" class="btn btn-rounded btn-success">
                                            <span class="btn-icon-left text-success"><i class="fa fa-eye"></i>
                                            </span>Kunjungi
                                        </button>
                                    </a>
                                    <?php } ?>
                                </td>
                            
                                <td><?php echo $value->created_at; ?></td>
                                <td>

                                    <a href="<?php echo base_url(); ?>backend/survei/edit/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-primary shadow btn sharp"><i class="fa fa-pencil"></i></a>

                                    <a href="javascript:void(0)" class="btn btn-danger shadow btn sharp" onclick='deleteData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'><i class="fa fa-trash"></i></a>

                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="btn-group mt-2 text-right">
                                    Showing <?php echo ($start+1); ?> to <?php echo $start + count($datas); ?> of <?php echo $total_data; ?> entries
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <style type="text/css">
                                    .pagination{
                                        justify-content: flex-end !important;
                                    }
                                </style>
                                <?php if($pagination!=""){ ?>
                                    <?php echo $pagination; ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript" >

function deleteData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menghapus data ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/survei/delete/'); ?>"+id;
        }
    })
}

function selectStatus(id){
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan mengaktifkan link survei ini?",
        type: 'info',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/survei/update-status/'); ?>"+id;
        }else{
            document.getElementById('radio_box_id_'+id).checked = false;
        }
    })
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