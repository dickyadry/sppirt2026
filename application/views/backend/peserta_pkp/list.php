<link href="<?= base_url('assets/backend/') ?>public/vendor/pickadate/themes/default.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/backend/') ?>public/vendor/pickadate/themes/default.date.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/backend/') ?>public/vendor//bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<div class="row"> 
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-4">
                    <label>Penyelenggara</label>
                    <select name="id_penyelenggara_pkp" class="form-control" id="id_penyelenggara_pkp" <?php if($id_role==10){?> disabled <?php } ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($penyelenggara_pkp as $key => $value) { ?>
                            <option value="<?php echo $value->id; ?>" <?php if ($id_penyelenggara_pkp == $value->id) { ?> selected <?php } ?>><?php echo $value->nama_penyelenggara; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Cari Nama Kegiatan</label>
                    <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">
                </div>
                <div class="form-group col-md-3">
                    <label>Jadwal Pelatihan</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="jadwal_pelatihan" name="jadwal_pelatihan" value="<?php echo $jadwal_pelatihan; ?>">
                        <button class="btn btn-danger" type="button" style="border-radius: 0 7px 7px 0;" onclick="clearDate()">Clear</button>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
           

            </div>
        </form>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Peserta PKP</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive-md">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Penyelenggara</th>
                                <th>Nama Kegiatan</th>
                                <th>Jadwal Pelatihan</th>
                                <th>Pelaku Usaha</th>
                                <th>Kontak</th>
                                <th>Nomor Sertifikat</th>
                                <th>Link Sertifikat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $value->nama_penyelenggara; ?></td>
                                <td><?php echo $value->nama_kegiatan; ?></td>
                                <td><?php echo $value->jadwal_penyelenggaraan; ?></td>
                                <td>
                                    <?php echo $value->nama_pelaku_usaha; ?><br>
                                    <?php echo $value->nib; ?>
                                </td>
                                <td>
                                    <?php echo $value->email; ?><br>
                                    <?php echo $value->no_whatsapp; ?>
                                </td>
                                <td><?php echo $value->nomor_sertifikat; ?></td>
                                <td>
                                    <div style="width:160px"></div>
                                    <?php if(!empty($value->nomor_sertifikat)){ ?>
                                    <a href="<?php echo base_url(); ?>backend/peserta-pkp/sertifikat/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" target="_blank">
                                        <button type="button" class="btn btn-rounded btn-success">
                                            <span class="btn-icon-left text-success"><i class="fa fa-eye"></i>
                                            </span>Kunjungi
                                        </button>
                                    </a>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if(empty($value->nomor_sertifikat)){ ?>
                                        <a href="javascript:void(0)" class="btn btn-danger shadow btn sharp" onclick='deleteData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'><i class="fa fa-trash"></i></a>
                                    <?php } ?>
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


<!-- Daterangepicker -->
<!-- momment js is must -->
<script src="<?= base_url('assets/backend/') ?>public/vendor/moment/moment.min.js"></script>
<script src="<?= base_url('assets/backend/') ?>public/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- clockpicker -->
<script src="<?= base_url('assets/backend/') ?>public/vendor/clockpicker/js/bootstrap-clockpicker.min.js"></script>
<!-- asColorPicker -->
<script src="<?= base_url('assets/backend/') ?>public/vendor/jquery-asColor/jquery-asColor.min.js"></script>
<script src="<?= base_url('assets/backend/') ?>public/vendor/jquery-asGradient/jquery-asGradient.min.js"></script>
<script src="<?= base_url('assets/backend/') ?>public/vendor/jquery-asColorPicker/js/jquery-asColorPicker.min.js"></script>
<!-- Material color picker -->
<script src="<?= base_url('assets/backend/') ?>public/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- pickdate -->
<script src="<?= base_url('assets/backend/') ?>public/vendor/pickadate/picker.js"></script>
<script src="<?= base_url('assets/backend/') ?>public/vendor/pickadate/picker.time.js"></script>
<script src="<?= base_url('assets/backend/') ?>public/vendor/pickadate/picker.date.js"></script>
    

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
            window.location.href = "<?php echo base_url('backend/peserta-pkp/delete/'); ?>"+id;
        }
    })
}

$('#jadwal_pelatihan').bootstrapMaterialDatePicker({
    weekStart: 0,
    time: false
});

function clearDate(){
    $('#jadwal_pelatihan').val('');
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