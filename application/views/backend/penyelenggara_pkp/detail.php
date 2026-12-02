<style type="text/css">
    table[border="1"] {
        border-collapse:collapse;
        color:#000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        width: 100%;
        border:1px solid #ebebeb;
    }
    table[border="1"] th, table[border="1"] td {
        vertical-align:top;
        padding:10px 5px;
        border:0px solid #ebebeb;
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
        border:0px solid #ebebeb;
    }

    table[border="0"] {
        border-collapse:collapse;
        color:#000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        width: 100%;
    }
    table[border="0"] th, table[border="0"] td {
        vertical-align:top;
        padding:10px 5px;
        border:0px solid #ebebeb;
        font-size: 13px;
        background: #fff;
        color:#666 !important;
    }
    table[border="0"] th {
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
                <a href="javascript:void(0)" onclick="history.back()">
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
                <h4 class="card-title">Form Penyelenggara PKP</h4>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
                    <div class="form-row">

                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>DETAIL DATA</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="0" style="width:100% !important">
                                <tr>
                                    <td width="45%">Nama Penyelenggara</td>
                                    <td width="1%">:</td>
                                    <td width="54%"><b><?php echo isset($data->nama_penyelenggara)?$data->nama_penyelenggara:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Nama PIC</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->nama_pic)?$data->nama_pic:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>No Whatsappa</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->no_whatsapp)?$data->no_whatsapp:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->email)?$data->email:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Pimpinan Instansi</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->pimpinan_instansi)?$data->pimpinan_instansi:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Status Hukum Badan Usaha</td>
                                    <td>:</td>
                                    <td><b><?php echo isset($data->status_hukum)?$data->status_hukum:''; ?></b></td>
                                </tr>
                                <tr>
                                    <td>Apakah sudah memiliki sertifikat akreditasi?</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==1){ ?>YA<?php } ?>
                                            <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==0){ ?>TIDAK<?php } ?>
                                        </b>
                                    </td>
                                </tr>

                                <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==1){ ?>
                                <tr>
                                    <td>Link Sertifikat akreditasi</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->sertifikat_akreditasi)?$data->sertifikat_akreditasi:''; ?>" target="_blank"><?php echo isset($data->sertifikat_akreditasi)?$data->sertifikat_akreditasi:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <?php }else if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==0){ ?>

                                <tr>
                                    <td>Nama Lembaga Penjamin Mutu</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->nama_lembaga_penjaminan_mutu)?$data->nama_lembaga_penjaminan_mutu:''; ?>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Akretitasi Lembaga Penjamin Mutu</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->akreditasi_lembaga_penjaminan_mutu)?$data->akreditasi_lembaga_penjaminan_mutu:''; ?>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kontak Lembaga Penjamin Mutu</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->kontak_lembaga_penjaminan_mutu)?$data->kontak_lembaga_penjaminan_mutu:''; ?>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Link Portofolio Lembaga Penjamin Mutu</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->link_portofolio_lembaga_penjaminan_mutu)?$data->link_portofolio_lembaga_penjaminan_mutu:''; ?>" target="_blank"><?php echo isset($data->link_portofolio_lembaga_penjaminan_mutu)?$data->link_portofolio_lembaga_penjaminan_mutu:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <?php } ?> 

                                <tr>
                                    <td>Apakah memiliki pengalaman dalam menyelenggarakan pelatihan terkait keamanan pangan? </td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==1){ ?>YA<?php } ?>
                                            <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==0){ ?>TIDAK<?php } ?>
                                        </b>
                                    </td>
                                </tr>

                                <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==1){ ?>
                                <tr>
                                    <td>Link Portofolio Lembaga Penjamin Mutu</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <a href="<?php echo isset($data->dokumen_portofolio)?$data->dokumen_portofolio:''; ?>" target="_blank"><?php echo isset($data->dokumen_portofolio)?$data->dokumen_portofolio:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <?php } ?>

                            </table>
                        </div>

                    </div>
                    <br>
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
                                <?php if(isset($pengajar) && count($pengajar)>0){ ?>
                                <?php foreach ($pengajar as $key => $value) { ?>
                                <tr>
                                    <td style="text-align:center;"><?php echo $key+1; ?></td>
                                    <td><?php echo $value->nama_pengajar; ?></td>
                                    <td><?php echo $value->pendidikan_pengajar; ?></td>
                                    <td><a href="<?php echo isset($value->link_ijazah)?$value->link_ijazah:''; ?>" target="_blank"><?php echo isset($value->link_ijazah)?$value->link_ijazah:''; ?>
                                    <td><a href="<?php echo isset($value->link_sertifikat)?$value->link_sertifikat:''; ?>" target="_blank"><?php echo isset($value->link_sertifikat)?$value->link_sertifikat:''; ?>
                                </tr>
                                <?php }} ?>
                            </table>
                        </div>

                    </div>

                    <br>
                    <br>
                    <div class="form-row">

                        <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; padding-bottom: 10px; width:100%;">
                            <b>ALAMAT PENYELENGGARA</b>
                        </div>

                        <div class="col-lg-12">
                            <table border="0" style="width:100%">
                                <tr>
                                    <td width="45%">Provinsi</td>
                                    <td width="1%">:</td>
                                    <td width="54%">
                                        <b>
                                            <?php echo isset($data->nama_prov)?$data->nama_prov:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kabupaten/kota</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->nama_kota)?$data->nama_kota:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->nama_kecamatan)?$data->nama_kecamatan:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Desa</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->nama_desa)?$data->nama_desa:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>:</td>
                                    <td>
                                        <b>
                                            <?php echo isset($data->alamat)?$data->alamat:''; ?></a>
                                        </b>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>

                    <br>
                    <div class="form-row">
                        <?php if(isset($data->status) && $data->status=="PENDING"){ ?>
                        <div class="col-12">
                            <button type="button" class="btn btn-success px-5" onclick='approveData("<?php echo encrypt_decrypt('encrypt', $data->id); ?>")'>Approve</button>
                            <button type="button" class="btn btn-danger px-5" onclick='penolakanData("<?php echo encrypt_decrypt('encrypt', $data->id); ?>")'>Reject</button>
                        </div>
                        <?php } ?>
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

                <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/penyelenggara-pkp/cancel'; ?>">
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
            window.location.href = "<?php echo base_url('backend/penyelenggara-pkp/approve/'); ?>"+id;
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
            window.location.href = "<?php echo base_url('backend/penyelenggara-pkp/cancel/'); ?>"+id;
        }
    })
}
</script>
