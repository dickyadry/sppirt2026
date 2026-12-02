<div class="row"> 
    <?php if($id_role!='10'){ ?>   
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                
                <div class="form-group col-md-2">

                    <label>Cari Nama Penyelenggara PKP</label>
                    <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">

                </div>
                <div class="form-group col-md-2">
                    <?php
                        $readonlyprov = '';
                        $readonly = '';

                        if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
                            $readonlyprov = 'disabled';
                            $readonly = 'disabled';
                            $prov = $this->userlog['id_prov'];
                            $kota = $this->userlog['id_kota'];
                        }else if ($this->userlog['id_role'] == '5') {
                            $readonlyprov = 'disabled';
                            $prov = $this->userlog['id_prov'];
                        }
                    ?>
                    <label>Provinsi</label>
                    <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($id_prov == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Kab/Kota</label>
                    <select name="id_kota" class="form-control" id="id_kab_kota" <?php echo $readonly; ?>>
                        <option value="">Pilih ...</option> 
                        <?php if (isset($id_kota)){ ?> <option value="<?php echo  $id_kota; ?>" selected><?php echo  $id_kota; ?></option> <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control" id="status">
                        <option value="">Pilih ...</option> 
                        <?php $status_arr = array('PENDING','APPROVED','REJECTED');
                            foreach ($status_arr as $key => $value) { ?>
                            <option value="<?php echo $value; ?>" <?php if ($status == $value) { ?> selected <?php } ?>><?php echo $value; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
           
                <!-- <div class="form-group col-md-2"> -->
                    <!-- <label>&nbsp;</label> -->
                    <!-- <a href="<?php echo base_url(); ?>backend/balai/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-plus" style="margin-right: 6px;"></i> Add Data</button>
                    </a> -->
                <!-- </div> -->

            </div>
        </form>
    </div>
    <?php } ?>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Penyelenggara PKP</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Penyelenggara PKP</th>
                                <th>Wilayah</th>
                                <th>Status Hukum</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value->nama_penyelenggara; ?></td>
                                <td>
                                    Provinsi: <b><?php echo $value->nama_prov; ?></b><br>
                                    Kabupaten/Kota: <b><?php echo $value->nama_kota; ?></b>
                                </td>
                                <td><?php echo $value->status_hukum; ?></td>
                                <td><?php echo $value->no_whatsapp; ?><br><?php echo $value->email; ?></td>
                                <td>
                                    <?php if($value->status=='PENDING'){ ?>
                                        <button type="button" class="badge badge-warning"><?php echo $value->status; ?></button>
                                    <?php }else if($value->status=='APPROVED'){ ?>
                                        <button type="button" class="badge badge-success"><?php echo $value->status; ?></button>
                                    <?php }else if($value->status=='REJECTED'){ ?>
                                        <button type="button" class="badge badge-danger"><?php echo $value->status; ?></button>
                                        <p><?php echo $value->alasan_penolakan; ?></p>
                                    <?php } ?>
                                </td>
                                <td style="text-align:center;">
                                    <?php echo date('d-m-Y H:i',strtotime($value->created_at)); ?><br>
                                        
                                </td>
                                <td>

                                    <?php if($id_role=='1' || $id_role=='3' || $id_role=='5'){ ?>
                                    <?php if($value->status=='PENDING'){ ?>
                                    <a href="javascript:void(0)" class="btn btn-success shadow btn sharp" onclick='approveData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")' >
                                        <i type="button" ><i class="fa fa-check"></i></i>
                                    </a>

                                    <a href="javascript:void(0)" class="btn btn-warning shadow btn sharp" onclick='penolakanData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")' >
                                        <i type="button" ><i class="fa fa-close"></i></i>
                                    </a>
                                    <?php } ?>
                                    <?php } ?>
                                    <a href="<?php echo base_url(); ?>backend/penyelenggara-pkp/view/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-info shadow btn sharp"><i class="fa fa-eye"></i></a>

                                    <?php if($value->status=='REJECTED'){ ?>

                                        <a href="<?php echo base_url(); ?>backend/penyelenggara-pkp/perbaikan/<?php echo encrypt_decrypt('encrypt', $value->id); ?>?redirect=penyelenggara-pkp-all" class="btn btn-primary shadow btn sharp"><i class="fa fa-pencil"></i></a>

                                    <?php }else{ ?>

                                        <a href="<?php echo base_url(); ?>backend/penyelenggara-pkp/edit/<?php echo encrypt_decrypt('encrypt', $value->id); ?>?redirect=penyelenggara-pkp-all" class="btn btn-primary shadow btn sharp"><i class="fa fa-pencil"></i></a>

                                    <?php } ?>
                                    
                                    <!-- <a href="javascript:void(0)" class="btn btn-danger shadow btn sharp" onclick='deleteData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'><i class="fa fa-trash"></i></a> -->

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

<div class="modal fade" id="modal-form-penolakan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/penyelenggara-pkp/cancel?redirect=penyelenggara-pkp-all'; ?>">
                    <div class="col-md-12">
                        <label class="form-label">Alasan Penolakan</label>
                        <input type="hidden" name="id_penyelenggara_pkp" id="id_penyelenggara_pkp">
                        <textarea class="form-control" name="alasan_penolakan" id="alasan_penolakan" style="height: 300px;"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label"></label>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Submit</button>
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" >

function penolakanData(id){

    $('#modal-form-penolakan').modal('show');
    $('#id_penyelenggara_pkp').val(id);
    $('#alasan_penolakan').val('');

}

function closeModal(){
    $('#modal-form-penolakan').modal('hide');
    $('#id_penyelenggara_pkp').val('');
    $('#alasan_penolakan').val('');
}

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
            window.location.href = "<?php echo base_url('backend/penyelenggara-pkp/delete/'); ?>"+id+"?redirect=penyelenggara-pkp-all";;
        }
    })
}

function approveData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menyetujui data ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/penyelenggara-pkp/approve/'); ?>"+id+"?redirect=penyelenggara-pkp-all";
        }
    })
}

function rejectData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menolak data ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/penyelenggara-pkp/cancel/'); ?>"+id+"?redirect=penyelenggara-pkp-all";
        }
    })
}

function selectProvinsi() {

    var id_provinsi = $('#id_provinsi').val();
    var id_kab_kota = $('#id_kab_kota').val();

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
selectProvinsi();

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