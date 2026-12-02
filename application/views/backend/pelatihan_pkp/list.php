<link href="<?= base_url('assets/backend/') ?>public/vendor/pickadate/themes/default.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/backend/') ?>public/vendor/pickadate/themes/default.date.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/backend/') ?>public/vendor//bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<div class="row"> 
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-2">
                    <label>Penyelenggara</label>
                    <select name="id_penyelenggara_pkp" class="form-control" id="id_penyelenggara_pkp" <?php if($id_role==10){?> disabled <?php } ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($penyelenggara_pkp as $key => $value) { ?>
                            <option value="<?php echo $value->id; ?>" <?php if ($id_penyelenggara_pkp == $value->id) { ?> selected <?php } ?>><?php echo $value->nama_penyelenggara; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Cari Nama Kegiatan</label>
                    <input type="text" class="form-control" name="q" value="<?php echo $q; ?>">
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
                    <label>Jadwal Penyelenggaraan</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="jadwal_pelatihan" name="jadwal_pelatihan" value="<?php echo $jadwal_pelatihan; ?>">
                        <button class="btn btn-danger" type="button" style="border-radius: 0 7px 7px 0;" onclick="clearDate()">Clear</button>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <a href="<?php echo base_url(); ?>backend/pelatihan-pkp/add">
                        <button type="button" class="btn btn-block btn-success" name="search" value="true"> <i class="fa fa-plus" style="margin-right: 6px;"></i> Add Pelatihan</button>
                    </a>
                </div>

            </div>
        </form>
    </div>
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
                                <th>Penyelenggara</th>
                                <th>Nama Kegiatan</th>
                                <th>Jadwal</th>
                                <th>Data Dukung</th>
                                <th>Tenaga Pengajar</th>
                                <th>Status</th>
                                <th>Laporan Penyelenggaran PKP</th>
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
                                    <div style="width:160px"></div>

                                    <input type="hidden" id="link_kurikulum_<?php echo encrypt_decrypt('encrypt', $value->id); ?>" value="<?php echo $value->link_kurikulum; ?>">
                                    <input type="hidden" id="link_perangkat_penilaian_<?php echo encrypt_decrypt('encrypt', $value->id); ?>"  value="<?php echo $value->link_perangkat_penilaian; ?>">
                                    <input type="hidden" id="link_sarana_<?php echo encrypt_decrypt('encrypt', $value->id); ?>"  value="<?php echo $value->link_sarana; ?>">
                                    <input type="hidden" id="link_surat_pernyataan_<?php echo encrypt_decrypt('encrypt', $value->id); ?>"  value="<?php echo $value->link_surat_pernyataan; ?>">

                                    <button type="button" class="btn btn-rounded btn-success" onclick='dataDukungData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'>
                                        <span class="btn-icon-left text-success"><i class="fa fa-eye"></i>
                                        </span>Data Dukung
                                    </button>

                                </td>
                                <td>
                                    <div style="width:160px"></div>

                                    <button type="button" class="btn btn-rounded btn-info" onclick='pengajarData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'>
                                        <span class="btn-icon-left text-primary"><i class="fa fa-plus"></i>
                                        </span><?php echo $value->total_pengajar; ?> Pengajar
                                    </button>

                                </td>
                                
                                <td>
                                    <?php if($value->status_pelatihan=='PENDING'){ ?>
                                        <button type="button" class="badge badge-warning"><?php echo $value->status_pelatihan; ?></button>
                                    <?php }else if($value->status_pelatihan=='APPROVED'){ ?>
                                        <button type="button" class="badge badge-success"><?php echo $value->status_pelatihan; ?></button>
                                    <?php }else if($value->status_pelatihan=='REJECTED'){ ?>
                                        <button type="button" class="badge badge-danger"><?php echo $value->status_pelatihan; ?></button><br>
                                        <span>Alasan: <b><i><?php echo $value->alasan_penolakan; ?></i></b></span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if($value->status_pelatihan=='APPROVED'){ ?>
                                        <div style="width:160px"></div>

                                        <button type="button" class="btn btn-rounded btn-info" onclick='pesertaData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")'><span class="btn-icon-left text-primary"><i class="fa fa-file"></i>
                                        </span>Pelaporan</button>
                                    <?php } ?>
                                </td>
                                <td>

                                    <?php if($id_role=='1' || $id_role=='3' || $id_role=='5'){ ?>
                                    <?php if($value->status_pelatihan=='PENDING'){ ?>
                                    <!-- <a href="javascript:void(0)" class="btn btn-success shadow btn sharp" onclick='approveData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")' >
                                        <i type="button" ><i class="fa fa-check"></i></i>
                                    </a>

                                    <a href="javascript:void(0)" class="btn btn-warning shadow btn sharp" onclick='penolakanData("<?php echo encrypt_decrypt('encrypt', $value->id); ?>")' >
                                        <i type="button" ><i class="fa fa-close"></i></i>
                                    </a> -->
                                    <?php } ?>
                                    <?php } ?>

                                    <a href="<?php echo base_url(); ?>backend/pelatihan-pkp/view/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-info shadow btn sharp"><i class="fa fa-eye"></i></a>

                                    <?php if($value->status_pelatihan=='REJECTED'){ ?>
                                    <a href="<?php echo base_url(); ?>backend/pelatihan-pkp/perbaikan/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-secondary shadow btn sharp"><i class="fa fa-pencil"></i></a>
                                    <?php }else{ ?>
                                    <a href="<?php echo base_url(); ?>backend/pelatihan-pkp/edit/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" class="btn btn-primary shadow btn sharp"><i class="fa fa-pencil"></i></a>
                                    <?php } ?>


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

<div class="modal fade" id="modal-form-penolakan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/pelatihan-pkp/cancel'; ?>">
                    <div class="col-md-12">
                        <label class="form-label">Alasan Penolakan</label>
                        <input type="hidden" name="id_pelatihan_pkp" id="id_pelatihan_pkp">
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

<div class="modal fade" id="modal-form-pengajar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/pelatihan-pkp/update-pengajar'; ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Tenaga Pengajar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                    <input type="hidden" name="id_pelatihan_pkp" id="id_pelatihan_pkp2">
                    <table class="table table-responsive-md">
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th>
                            <th><label>Nama Pengajar</label></th>
                            <th><label>Pendidikan</label></th>
                        </tr>
                        <tbody id="list_pengajar">
                        </tbody>
                    </table>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModalPengajar()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-peserta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Pelaporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                    <form id="form-data-peserta" class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/pelatihan-pkp/update-peserta'; ?>">
                    <input type="hidden" name="id_pelatihan_pkp" id="id_pelatihan_pkp3">

                    <div class="row" style="width:100%">
                        <div class="form-group col-md-12">
                            <label>Metode Penyampaian Materi *</label>
                            <input type="text" name="metode_penyampaian_materi"  id="metode_penyampaian_materi" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Materi Wajib *</label>
                            <input type="text" name="link_materi_wajib"  id="link_materi_wajib" class="form-control" required  onkeyup="return isUrl(event)" placeholder="https://drive.google.com/drive/folders/12345">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Materi Tambahan (Optional)</label>
                            <input type="text" name="link_materi_tambahan"  id="link_materi_tambahan" class="form-control" onkeyup="return isUrl(event)" placeholder="https://drive.google.com/drive/folders/12345">
                        </div>

                    </div>

                    <div class="row" style="width:100%">
                        <div class="form-group col-md-3">

                            <a href="<?php echo base_url(); ?>backend/download-template-peserta/peserta-pkp" target="_blank">
                                <button type="button" class="btn btn-block btn-warning" style="margin-top: 29px;float:left" name="export" value="true"> <i class="fa fa-download"></i> Download Template</button>
                            </a>

                        </div>
                        <div class="form-group col-md-6">
                            <label>Import Peserta Pelatihan</label>
                            <input type="file" name="file"  id="file_peserta" class="form-control" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

                        </div>
                        <div class="form-group col-md-3">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-block btn-success" name="search" value="true"  onclick="importPeserta()"> <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i> Import</button>
                        </div>

                    </div>
                    <br>

                    <table class="table table-responsive-md">
                        <tr>
                            <th><input type="checkbox" id="checkAll2"></th>
                            <th><label>NIB</label></th>
                            <th><label>Nama Pelaku Usaha</label></th>
                            <th><label>Email</label></th>
                            <th><label>No. Whatsapp</label></th>
                            <th><label>Jabatan</label></th>
                            <th><label>Alamat</label></th>
                            <th><label>Hasil Evaluasi</label></th>
                            <th><label>Nomor Rekomendasi</label></th>
                        </tr>
                        <tbody id="list_peserta">
                        </tbody>
                    </table>

                    </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="button_save" style="display:none;" onclick="document.getElementById('form-data-peserta').submit();">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModalPeserta()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-data-dukung" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Data Dukung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <table class="table table-responsive-md">
                    <tr>
                        <th style="width:2%;"><label>NO</label></th>
                        <th><label>FILE</label></th>
                        <th style="width:20%;"><label>LINK</label></th>
                    </tr>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Kurikulum</td>
                            <td><a href="" id="link_kurikulum" class="btn btn-warning shadow btn sharp" target="_blank"><i class="fa fa-eye"></i></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Perangkat Penilaian</td>
                            <td><a href="" id="link_perangkat_penilaian" class="btn btn-warning shadow btn sharp" target="_blank"><i class="fa fa-eye"></i></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Sarana</td>
                            <td><a href="" id="link_sarana" class="btn btn-warning shadow btn sharp" target="_blank"><i class="fa fa-eye"></i></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Surat Pernyataan</td>
                            <td><a href="" id="link_surat_pernyataan" class="btn btn-warning shadow btn sharp" target="_blank"><i class="fa fa-eye"></i></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModalDataDukung()">Close</button>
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

$('#jadwal_pelatihan').bootstrapMaterialDatePicker({
    weekStart: 0,
    time: false
});

function clearDate(){
    $('#jadwal_pelatihan').val('');
}


$('#checkAll').click(function () {    
     $('input:checkbox').prop('checked', this.checked);    
 });

$('#checkAll2').click(function () {    
     $('input:checkbox').prop('checked', this.checked);   

     cek_total_psesert(); 
 });

function penolakanData(id){

    $('#modal-form-penolakan').modal('show');
    $('#id_pelatihan_pkp').val(id);
    $('#alasan_penolakan').val('');

}

function closeModal(){
    $('#modal-form-penolakan').modal('hide');
    $('#id_pelatihan_pkp').val('');
    $('#alasan_penolakan').val('');
}

function pengajarData(id){

    $('#modal-form-pengajar').modal('show');
    $('#id_pelatihan_pkp2').val(id);

    $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>backend/pelatihan-pkp/load-pengajar/"+id,
        contentType: "application/json; charset=utf-8",
        dataType: 'json',
        success: function(res) {

            res.data.length;

            var html = '';
            var ids_pengajar = res.data.ids_pengajar;

            for (var i = 0; i < res.data.length; i++) {
                res.data[i].id;
                res.data[i].nama_pengajar;
                res.data[i].pendidikan_pengajar;

                html += `<tr>
                    <td width="3%"> <input type="checkbox" name="id_pengajar[]" value="`+res.data[i].id+`" `+res.data[i].checked+`> </td>
                    <td>`+res.data[i].nama_pengajar+`</td>
                    <td>`+res.data[i].pendidikan_pengajar+`</td>
                </tr>`;

            }

            $('#list_pengajar').html(html)
        }

    })

}

function closeModalPengajar(){
    $('#modal-form-pengajar').modal('hide');
    $('#id_penyelenggara_pkp2').val('');
}

function pesertaData(id){

    $('#modal-form-peserta').modal('show');
    $('#id_pelatihan_pkp3').val(id);

    $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>backend/pelatihan-pkp/load-peserta/"+id,
        contentType: "application/json; charset=utf-8",
        dataType: 'json',
        success: function(res) {

            res.data.length;

            var html = '';
            for (var i = 0; i < res.data.length; i++) {

                var jabatan_option = '';
                if(res.data[i].jabatan=='Pemilik'){
                    jabatan_option = `<option selected>Pemilik</option><option>Penanggungjawab</option>`;
                }else if(res.data[i].jabatan=='Penanggungjawab'){
                    jabatan_option = `<option>Pemilik</option><option selected>Penanggungjawab</option>`;
                }else{
                    jabatan_option = `<option>Pemilik</option><option>Penanggungjawab</option>`;
                }
                
                html += `<tr>
                    <td width="3%"> <input type="checkbox" name="id_user[]" value="`+res.data[i].id_user+`" `+res.data[i].checked+`  onchange="cek_total_psesert()"> </td>
                    <td>`+res.data[i].nib+`</td>
                    <td><input type="text" class="form-control" name="nama_pelaku_usaha[]" value="`+res.data[i].nama_pelaku_usaha+`" ></td>
                    <td><input type="text" class="form-control" name="email[]" value="`+res.data[i].email+`" ></td>
                    <td><input type="text" class="form-control" name="no_whatsapp[]" value="`+res.data[i].no_whatsapp+`" ></td>
                    <td>

                        <select name="jabatan[]" class="form-control">
                            `+jabatan_option+`
                        </select>

                    </td>
                    <td><input placeholder="alamat" type="text" class="form-control" name="alamat[]" value="`+res.data[i].alamat+`" ></td>
                    <td><input placeholder="Hasil Evaluasi" type="text" class="form-control" name="hasil_evaluasi[]" value="`+res.data[i].hasil_evaluasi+`" ></td>
                    <td><input placeholder="Nomor Rekomendasi" type="text" class="form-control" name="nomor_rekomendasi[]" value="`+res.data[i].nomor_rekomendasi+`" ></td>
                </tr>
                `;

            }

            $('#list_peserta').html(html)

            $('#metode_penyampaian_materi').val(res.pelatihan_pkp.metode_penyampaian_materi);
            $('#link_materi_wajib').val(res.pelatihan_pkp.link_materi_wajib);
            $('#link_materi_tambahan').val(res.pelatihan_pkp.link_materi_tambahan);
            
            cek_total_psesert();

        }

    })

}

function importPeserta(){

    var id = $('#id_pelatihan_pkp3').val();

    var formData = new FormData();
    var uploadFiles = document.getElementById('file_peserta').files;

    if(uploadFiles[0]==undefined){

        swal({
          type: 'error',
          title: 'Oops...',
          text: "File tidak boleh kosong",
        });

        return false;
    }
    formData.append("file", uploadFiles[0])

    $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>backend/pelatihan-pkp/import-peserta/"+id,
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(res) {

            if(res.status=='success'){

                res.data.length;

                var html = '';
                for (var i = 0; i < res.data.length; i++) {

                    var jabatan_option = '';
                    if(res.data[i].jabatan=='Pemilik'){
                        jabatan_option = `<option selected>Pemilik</option><option>Penanggungjawab</option>`;
                    }else if(res.data[i].jabatan=='Penanggungjawab'){
                        jabatan_option = `<option>Pemilik</option><option selected>Penanggungjawab</option>`;
                    }else{
                        jabatan_option = `<option>Pemilik</option><option>Penanggungjawab</option>`;
                    }
                    
                    html += `<tr>
                        <td width="3%"> <input type="checkbox" name="id_user[]" value="`+res.data[i].id_user+`" `+res.data[i].checked+`  onchange="cek_total_psesert()"> </td>
                        <td>`+res.data[i].nib+`</td>
                        <td><input type="text" class="form-control" name="nama_pelaku_usaha[]" value="`+res.data[i].nama_pelaku_usaha+`" ></td>
                        <td><input type="text" class="form-control" name="email[]" value="`+res.data[i].email+`" ></td>
                        <td><input type="text" class="form-control" name="no_whatsapp[]" value="`+res.data[i].no_whatsapp+`" ></td>
                        <td>

                            <select name="jabatan[]" class="form-control">
                                `+jabatan_option+`
                            </select>

                        </td>
                        <td><input placeholder="alamat" type="text" class="form-control" name="alamat[]" value="`+res.data[i].alamat+`" ></td>
                        <td><input placeholder="Hasil Evaluasi" type="text" class="form-control" name="hasil_evaluasi[]" value="`+res.data[i].hasil_evaluasi+`" ></td>
                    <td><input placeholder="Nomor Rekomendasi" type="text" class="form-control" name="nomor_rekomendasi[]" value="`+res.data[i].nomor_rekomendasi+`" ></td>
                    </tr>
                    `;

                }

                $('#list_peserta').html(html)
                cek_total_psesert();

            }else{

                swal({
                  type: 'error',
                  title: 'Oops...',
                  text: res.msg,
                });

                return false;

            }

        }

    })

}

function cek_total_psesert(){

    var total_peserta = $('input[name="id_user[]"]:checked').length;
    if(total_peserta>0){
        $('#button_save').show()
    }else{
        $('#button_save').hide()

    }
}


function closeModalPeserta(){
    $('#modal-form-peserta').modal('hide');
    $('#id_penyelenggara_pkp3').val('');
}

function dataDukungData(id){
    $('#modal-form-data-dukung').modal('show');

    var link_kurikulum = $('#link_kurikulum_'+id).val();
    var link_perangkat_penilaian = $('#link_perangkat_penilaian_'+id).val();
    var link_sarana = $('#link_sarana_'+id).val();
    var link_surat_pernyataan = $('#link_surat_pernyataan_'+id).val();

    $("#link_kurikulum").attr("href",link_kurikulum);
    $("#link_perangkat_penilaian").attr("href",link_perangkat_penilaian);
    $("#link_sarana").attr("href",link_sarana);
    $("#link_surat_pernyataan").attr("href",link_surat_pernyataan);

    // $("#link_kurikulum").html(link_kurikulum);
    // $("#link_perangkat_penilaian").html(link_perangkat_penilaian);
    // $("#link_sarana").html(link_sarana);
    // $("#link_surat_pernyataan").html(link_surat_pernyataan);

}

function closeModalDataDukung(){
    $('#modal-form-data-dukung').modal('hide');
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
            window.location.href = "<?php echo base_url('backend/pelatihan-pkp/delete/'); ?>"+id;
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
            window.location.href = "<?php echo base_url('backend/pelatihan-pkp/approve/'); ?>"+id;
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
            window.location.href = "<?php echo base_url('backend/pelatihan-pkp/cancel/'); ?>"+id;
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