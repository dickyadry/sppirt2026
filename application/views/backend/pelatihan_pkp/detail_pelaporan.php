<style type="text/css">
    table[border="1"] {
        border-collapse:collapse;
        color:#000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        width: 100%;
    }
    table[border="1"] th, table[border="1"] td {
        vertical-align:top;
        padding:10px 5px;
        border:1px solid #ebebeb;
        font-size: 13px;
        background: #fff;
        color:#666 !important;
    }
    table[border="1"] th {
        vertical-align:middle;
        background:#3FBBC0;
        color:#ebebeb !important;
        font-size: 13px;
        text-align: center;
    }
</style>
<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>backend/pelaporan">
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
                <h4 class="card-title">Detail Pelaporan</h4>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
                    <div class="form-row">

                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>DATA PELATIHAN</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="1" style="width:100%">
                                <tr>
                                    <td width="35%">Nama Penyelenggara</td>
                                    <td width="1%">:</td>
                                    <td width="64%"><b><?php echo isset($data->nama_penyelenggara)?$data->nama_penyelenggara:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td width="35%">Nama Kegiatan</td>
                                    <td width="1%">:</td>
                                    <td width="64%"><b><?php echo isset($data->nama_kegiatan)?$data->nama_kegiatan:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Link kurikulum</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_kurikulum)?$data->link_kurikulum:''; ?>" target="_blank"><?php echo isset($data->link_kurikulum)?$data->link_kurikulum:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Link perangkat penilaian peserta PKP</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_perangkat_penilaian)?$data->link_perangkat_penilaian:''; ?>" target="_blank"><?php echo isset($data->link_perangkat_penilaian)?$data->link_perangkat_penilaian:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Link sarana</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_sarana)?$data->link_sarana:''; ?>" target="_blank"><?php echo isset($data->link_sarana)?$data->link_sarana:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jadwal penyelenggaraan PKP</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->jadwal_penyelenggaraan)?$data->jadwal_penyelenggaraan:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Link surat pernyataan sesuai lampiran vi perbpom 4 th 2024P</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_surat_pernyataan)?$data->link_surat_pernyataan:''; ?>" target="_blank"><?php echo isset($data->link_surat_pernyataan)?$data->link_surat_pernyataan:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Metode Penyampaian Materi</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->metode_penyampaian_materi)?$data->metode_penyampaian_materi:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Link Materi Wajib</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_materi_wajib)?$data->link_materi_wajib:''; ?>" target="_blank"><?php echo isset($data->link_materi_wajib)?$data->link_materi_wajib:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <?php if(!empty($data->link_materi_tambahan)){ ?>
                                <tr>
                                    <td>Link Materi Tambahan</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_materi_tambahan)?$data->link_materi_tambahan:''; ?>" target="_blank"><?php echo isset($data->link_materi_tambahan)?$data->link_materi_tambahan:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                    <br>
                    <div class="form-row">
                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>DATA TENAGA PENGAJAR</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="1" style="width:100% !important">
                                <tr>
                                    <th width="3%">No</th>
                                    <th width="14%">Nama Pengajar</th>
                                    <th width="13%">Pendidikan</th>
                                    <th width="35%">Link Ijazah</b></th>
                                    <th width="35%">Link Sertifikat</b></th>
                                </tr>
                                <?php if(isset($pengajar)){ ?>
                                <?php foreach ($pengajar as $key => $value) { ?>
                                <tr>
                                    <td style="text-align:center;"><?php echo $key+1; ?></td>
                                    <td><?php echo isset($value->nama_pengajar)?$value->nama_pengajar:''; ?></td>
                                    <td><?php echo isset($value->pendidikan_pengajar)?$value->pendidikan_pengajar:''; ?></td>
                                    <td><a href="<?php echo isset($value->link_ijazah)?$value->link_ijazah:''; ?>" target="_blank"><?php echo isset($value->link_ijazah)?$value->link_ijazah:''; ?>
                                    <td><a href="<?php echo isset($value->link_sertifikat)?$value->link_sertifikat:''; ?>" target="_blank"><?php echo isset($value->link_sertifikat)?$value->link_sertifikat:''; ?>
                                </tr>
                                <?php }} ?>
                            </table>
                        </div>

                    </div>

                    <br>
                    <div class="form-row">
                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>DATA PESERTA</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="1" style="width:100% !important">
                                <tr>
                                    <th width="3%">No</th>
                                    <th>NIB</th>
                                    <th>Nama Pelaku Usaha</th>
                                    <th>Kontak</b></th>
                                    <th>Alamat</b></th>
                                    <th>No Sertifikat</b></th>
                                </tr>
                                <?php if(isset($peserta)){ ?>
                                <?php foreach ($peserta as $key => $value) { ?>
                                <tr>
                                    <td style="text-align:center;"><?php echo $key+1; ?></td>
                                    <td><?php echo isset($value->nib)?$value->nib:''; ?></td>
                                    <td><?php echo isset($value->nama_pelaku_usaha)?$value->nama_pelaku_usaha:''; ?></td>
                                    <td>
                                        <?php echo isset($value->email)?$value->email:''; ?><br>
                                        <?php echo isset($value->no_whatsapp)?$value->no_whatsapp:''; ?>
                                    </td>
                                    <td><?php echo isset($value->alamat)?$value->alamat:''; ?></td>
                                    <td>
                                        <?php if(!empty($value->nomor_sertifikat)){ ?>
                                        <a href="<?php echo base_url(); ?>backend/peserta-pkp/sertifikat/<?php echo encrypt_decrypt('encrypt', $value->id); ?>" target="_blank"><?php echo isset($value->nomor_sertifikat)?$value->nomor_sertifikat:''; ?></a>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php }} ?>
                            </table>
                        </div>

                    </div>

            
                    <br>
                    <div class="form-row">
                        <?php if(isset($data->status_pelatihan) && $data->status_pelatihan=="PENDING" && $id_role!=10){ ?>
                        <div class="col-12">
                            <button type="button" class="btn btn-success px-5" onclick='approveData()'>Approve</button>
                            <button type="button" class="btn btn-danger px-5" onclick='penolakanData()'>Reject</button>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modal-form-persetujuan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Persetujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/pelatihan-pkp/approve/'.encrypt_decrypt('encrypt', $data->id); ?>">
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Hasil Evaluasi</label>
                        <textarea class="form-control" name="hasil_evaluasi_dinkes" id="hasil_evaluasi" style="height: 300px;"><?php echo isset($data->hasil_evaluasi_dinkes)?$data->hasil_evaluasi_dinkes:''; ?></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Nomor Rekomendasi</label>
                        <input type="text" name="nomor_rekomendasi" class="form-control" value="<?php echo isset($data->nomor_rekomendasi)?$data->nomor_rekomendasi:''; ?>">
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
                        <input type="hidden" name="id_pelatihan_pkp" id="id_pelatihan_pkp" value="<?php echo isset($data->id)?encrypt_decrypt('encrypt', $data->id):''; ?>">
                        <textarea class="form-control" name="alasan_penolakan" id="alasan_penolakan" style="height: 300px;"><?php echo isset($data->alasan_penolakan)?$data->alasan_penolakan:''; ?></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label"></label>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Submit</button>
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal2()">Close</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" >


function persetujuanData(){
    $('#modal-form-persetujuan').modal('show');
}

function closeModal(){
    $('#modal-form-persetujuan').modal('hide');
}

function penolakanData(){
    $('#modal-form-penolakan').modal('show');
}

function closeModal2(){
    $('#modal-form-penolakan').modal('hide');
}

function approveData() {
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
            window.location.href = "<?php echo base_url('backend/pelatihan-pkp/approve/'.encrypt_decrypt('encrypt', $data->id)); ?>";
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
</script>
