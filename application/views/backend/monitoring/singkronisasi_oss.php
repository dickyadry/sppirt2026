<style type="text/css">
    .disabled-click{
        pointer-events: none;
        cursor: default;
        background-color: #cccccc;
        border-color: #cccccc;
    }
</style>
<div class="row">    
    <?php if($this->userData['id_role']!=2){ ?>
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-6">

                    <label>Cari Berdasarkan NIB/No. SPPIRT</label>
                    <input type="text" class="form-control" name="q" value="<?php echo isset($_GET['q'])?$this->security->xss_clean(htmlspecialchars(stripslashes($_GET['q']))):''; ?>">

                </div>
                <div class="form-group col-md-2">

                    <?php
                        $readonlyprov = '';
                        $readonly = '';
                        $prov = isset($_GET['id_prov'])?$_GET['id_prov']:'';
                        $kota = isset($_GET['id_kota'])?$_GET['id_kota']:'';

                        if (($this->userData['id_role'] == '3') || ($this->userData['id_role'] == '4')) {
                            $readonlyprov = 'disabled';
                            $readonly = 'disabled';
                            $prov = $this->userData['id_prov'];
                            $kota = $this->userData['id_kota'];
                        }else if ($this->userData['id_role'] == '5' || $this->userData['id_role'] == '9') {
                            $readonlyprov = 'disabled';
                            $prov = $this->userData['id_prov'];
                        }
                    ?>

                    <label>Provinsi</label>
                    <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>
                            <option value="<?php echo $value->id_prov; ?>" <?php if ($prov == $value->id_prov) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                        <?php } ?>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <label>Kab/Kota</label>
                    <select name="id_kota" class="form-control" id="id_kab_kota" <?php echo $readonly; ?>>
                        <option value="">Pilih ...</option> 
                        <?php if (isset($kota)){ ?> <option value="<?php echo  $kota; ?>" selected><?php echo  $kota; ?></option> <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-warning" name="search" value="true"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                </div>
            </div>
        </form>
    </div>
    <?php } ?>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Monitoring Sinkronisasi SPPIRT dengan OSS</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered verticle-middle table-responsive-sm">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No SPPIRT</th>
                                <th>Nama Branding</th>
                                <th>Produk Pangan</th>
                                <th>Wilayah</th>
                                <th>Status OSS</th>
                                <th>Status SPPIRT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td width="1%"><?php echo $no++; ?></td>
                                <td>
                                    <?php echo $value->no_sppirt; ?>
                                    <br>NIB: <b><?php echo $value->nib; ?></b>
                                    <br>Tgl. Pengajuan: <b><?php echo date('d-m-Y', strtotime($value->tgl_pengajuan)); ?></b>
                                    <br>Batas Sinkronisasi: <b><?php echo date('d-m-Y', strtotime($value->batas_singkronisasi)); ?></b>
                                <td><?php echo $value->nama_produk_pangan; ?></td>
                                <td>
                                    <b>Kategori:</b> <i><?php echo $value->nama_kategori_jenis_pangan; ?></i><br>
                                    <b>Jenis:</b> <i><?php echo $value->nama_jenis_pangan; ?></i><br>
                                    <b>Kemasan:</b> <i><?php echo $value->nama_kemasan; ?></i>
                                </td>
                                <td><?php echo $value->nama_prov; ?><br><?php echo $value->nama_kabkot; ?></td>
                                <td><button type="button" class="badge badge-warning">BELUM DISINKRONISASI</button></td>
                                <td>
                                    <?php if($value->coundown>0){ ?>
                                        <button type="button" class="badge badge-warning">BERAKHIR DALAM <?php echo $value->coundown; ?> HARI</button>
                                    <?php }else if($value->coundown<=0){ ?>
                                        <button type="button" class="badge badge-danger">SPPIRT DICABUT</button>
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

<div class="modal fade" id="modal-form-rekomendasi-pembatalan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/monitoring/upload-rekomendasi-pembatalan'; ?>" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Unggah Surat Rekomendasi Pembatalan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">

                    <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="">

                    <div class="col-md-12" style="padding-top: 10px;">
                        <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                            <button type="button" class="btn btn-primary" id="upload_rekomendasi" style="width: 100%;">
                                <i class="fa fa-upload"></i>
                                <span>Unggah Surat Rekomendasi Pembatalan</span>
                            </button>
                        </div>
                        <input type="file" id="rekomendasi_pembatalan" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this)" style="display: none;">
                        <br>
                        <br>
                        <span id="file-name"></span>
                        <h4 id="doc-template">Untuk contoh format surat rekomendasi pembatalan <a style="color:#40bac0" href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<script type="text/javascript" >
function approveData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menyetujui pembatalan ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/verifikasi-produk/approve/'); ?>"+id;
        }
    })
}

function rejectData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menolak pembatalan ini?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.value) {
            window.location.href = "<?php echo base_url('backend/verifikasi-produk/cancel/'); ?>"+id;
        }
    })
}

$('#upload_rekomendasi').click(function(){ $('#rekomendasi_pembatalan').trigger('click'); });

function uploadRekomendasi(id){

    $('#modal-form-rekomendasi-pembatalan').modal('show');
    $('#id_pengajuan').val(id);

}

function changeFileName(input){
    var file_name = 'Selected File: '+ input.files[0].name;
    $("#file-name").html(file_name);
}

function closeModal(){
    $('#modal-form-pembataan').modal('hide');
    $('#modal-form-rekomendasi-pembatalan').modal('hide');
    $('#modal-form-resmi-pembatalan').modal('hide');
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

function openmodal(no_baru,no_lama){

    $("#modal-sppirt").modal("show");
    $("#no_baru").html('Nomor Baru: '+no_baru);
    $("#no_lama").html('Nomor Lama: '+no_lama);
    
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