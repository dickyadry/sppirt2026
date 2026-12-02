<style type="text/css">
    .disabled-click{
        pointer-events: none;
        cursor: default;
        background-color: #cccccc;
        border-color: #cccccc;
    }
</style>
<div class="row">    
    <?php if($userData['id_role']!=2){ ?>
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-4">

                    <label>Cari Berdasarkan NIB/No. SPPIRT</label>
                    <input type="text" class="form-control" name="q" value="<?php echo isset($_GET['q'])?$this->security->xss_clean(htmlspecialchars(stripslashes($_GET['q']))):''; ?>">

                </div>
                <div class="form-group col-md-2">
                    <label>Sisa Waktu</label>
                    <select name="interval" class="form-control" id="interval">
                        <option value="">Pilih ...</option> 
                        <option value="0" <?php if (isset($_GET['interval']) && $_GET['interval'] == 0) { ?> selected <?php } ?>>Kurang dari 6 Bulan</option> 
                        <option value="1" <?php if (isset($_GET['interval']) && $_GET['interval'] == 1) { ?> selected <?php } ?>>Kurang dari 5 Bulan</option> 
                        <option value="2" <?php if (isset($_GET['interval']) && $_GET['interval'] == 2) { ?> selected <?php } ?>>Kurang dari 4 Bulan</option> 
                        <option value="3" <?php if (isset($_GET['interval']) && $_GET['interval'] == 3) { ?> selected <?php } ?>>Kurang dari 3 Bulan</option> 
                        <option value="4" <?php if (isset($_GET['interval']) && $_GET['interval'] == 4) { ?> selected <?php } ?>>Kurang dari 2 Bulan</option> 
                        <option value="5" <?php if (isset($_GET['interval']) && $_GET['interval'] == 5) { ?> selected <?php } ?>>Kurang dari 1 Bulan</option> 
                        <option value="6" <?php if (isset($_GET['interval']) && $_GET['interval'] == 6) { ?> selected <?php } ?>>Berakhir</option> 
                    </select>
                </div>
                <div class="form-group col-md-2">

                    <?php
                        $readonlyprov = '';
                        $readonly = '';
                        $prov = isset($_GET['id_prov'])?$_GET['id_prov']:'';
                        $kota = isset($_GET['id_kota'])?$_GET['id_kota']:'';

                        if (($userData['id_role'] == '3') || ($userData['id_role'] == '4')) {
                            $readonlyprov = 'disabled';
                            $readonly = 'disabled';
                            $prov = $userData['id_prov'];
                            $kota = $userData['id_kota'];
                        }else if ($userData['id_role'] == '5'  || $userData['id_role'] == '8' || $userData['id_role'] == '9' || $userData['id_role'] == '11') {
                            $readonlyprov = 'disabled';
                            $prov = $userData['id_prov'];
                        }
                    ?>

                    <label>Provinsi</label>
                    <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()" <?php echo $readonlyprov; ?>>
                        <option value="">Pilih ...</option>
                        <?php foreach ($provinsi as $key => $value) { ?>

                            <option value="<?php echo $value->id_prov; ?>" <?php if ((isset($_GET['id_prov']) && $_GET['id_prov'] == $value->id_prov) || (($userData['id_role']==3 || $userData['id_role']==4 || $userData['id_role']==5 || $userData['id_role']==8 || $userData['id_role']==9 || $userData['id_role']==11) && $userData['id_prov']==$value->id_prov)) { ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>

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
                <h4 class="card-title">List Status Pemenuhan Komitmen</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered verticle-middle table-responsive-sm">
                        <thead>
                            <tr>
                                <th rowspan="2" style="vertical-align: middle;">No.</th>
                                <th rowspan="2" style="vertical-align: middle;">No SPPIRT</th>
                                <th style="text-align: center;" colspan="4">Status Verifikasi</th>
                                <th rowspan="2" width="7%" style="text-align: center;">Status Pemenuhan komitmen</th>
                                <th rowspan="2" width="7%" style="text-align: center;">SIsa Waktu Pemenuhan komitmen</th>
                                <th rowspan="2" width="20%" style="text-align: center; vertical-align: middle;">Pencabutan SPP-IRT</th>
                                <th rowspan="2" width="20%" style="text-align: center; vertical-align: middle;">Pembekuan Akun</th>
                            </tr>
                            <tr>
                                <th width="7%" style="text-align: center;">Produk</th>
                                <th width="7%" style="text-align: center;">Label</th>
                                <th width="7%" style="text-align: center;">PKP</th>
                                <th width="7%" style="text-align: center;">PPOB</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            
                            <tr>
                                <td rowspan="3"><?php echo $no++; ?></td>
                                <td rowspan="3"><div style="width:200px"></div>
                                    <?php echo $value->no_sppirt; ?><br>
                                    NIB: <b><?php echo $value->nib; ?></b><br>
                                    Tgl. Pengajuan: <b><?php echo date('d-m-Y', strtotime($value->created_at)); ?></b><br>
                                    Batas Pemenuhan komitmen: <b><?php echo date('d-m-Y', strtotime($value->batas_pemenuhan_komitmen)); ?></b><br>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->status_verifikasi_product=='1'){ ?>
                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                    <?php }else { ?>
                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                    <?php } ?>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->status_verifikasi_label=='1'){ ?>
                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                    <?php }else { ?>
                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                    <?php } ?>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->status_verifikasi_pkp=='1'){ ?>
                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                    <?php }else { ?>
                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                    <?php } ?>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->status_verifikasi_cara_pembuatan=='1'){ ?>
                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                    <?php }else { ?>
                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                    <?php } ?>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->status_verifikasi_pemenuhan_komitmen=='1'){ ?>
                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                    <?php }else { ?>
                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                    <?php } ?>
                                </td>
                                <td rowspan="3" style="text-align:center;">
                                    <?php if($value->coundown_status==1){ ?>
                                        <span class="badge badge-warning"><?php echo $value->coundown_month; ?> BULAN <?php echo $value->coundown_day; ?> HARI</span>
                                    <?php }else{ ?>
                                        <span class="badge badge-danger">BERAKHIR</span>
                                    <?php } ?>
                                </td>

                                <td style="text-align:center;">
                                    <?php if($value->coundown_status==0){ ?>
                                        <?php if ($value->status_ptsp_product == '1') { ?>
                                            <span class="badge badge-success">Pencabutan Disetujui</span>
                                        <?php }else if($value->status_ptsp_product == '2'){ ?>
                                            <span class="badge badge-danger">Pencabutan Ditolak</span>
                                        <?php }else{ ?>
                                            <span class="badge badge-warning">Rekomendasikan Pencabutan</span>
                                        <?php } ?>
                                    <?php } ?>
                                </td>
                                <td style="text-align:center;">
                                    <?php if($value->coundown_status==0){ ?>
                                        <?php if ($value->status_dikembalikan_user == '1') { ?>
                                            <span class="badge badge-success">Pembekuan Disetujui</span>
                                        <?php }else if($value->status_dikembalikan_user == '0'){ ?>
                                            <span class="badge badge-danger">Pembekuan Ditolak</span>
                                        <?php }else{ ?>
                                            <span class="badge badge-warning">Rekomendasikan Pembekuan</span>
                                        <?php } ?>
                                    <?php } ?>
                                </td>

                                
                            </tr>

                            <tr>
                                <td style="text-align:center;">
                                    
                                    <?php if($value->coundown_status==0){ ?>

                                        <?php if ($value->status_ptsp_product == '1') { ?>

                                            <a href="<?= !empty($value->surat_resmi_pembatalan) ? BASE_URL_ASSETS.'uploads/verifikasiproduk/surat_resmi_pembatalan/'.$value->surat_resmi_pembatalan : ''; ?>" target="_blank" title="Lihat Surat Resmi Pencabutan" class="btn btn-info btn-xs <?= !empty($value->surat_resmi_pembatalan) ? '' : 'disabled-click'; ?> mr-2"><i class="fa fa-file"></i></a>

                                        <?php } ?>

                                        <a href="<?= !empty($value->surat_rekomendasi_pembatalan) ? BASE_URL_ASSETS.'uploads/verifikasiproduk/surat_rekomendasi_pembatalan/'.$value->surat_rekomendasi_pembatalan : ''; ?>" target="_blank" title="Lihat Surat Rekomendasi Pencabutan" class="btn btn-info btn-xs mr-2 <?= !empty($value->surat_rekomendasi_pembatalan) ? '' : 'disabled-click'; ?>"><i class="fa fa-file"></i></a>
                                        
                                        <?php if ($value->status_ptsp_product=='1' && ($userData['id_role']== 1 || $userData['id_role'] == 4 || $userData['id_role'] == 8)) { ?>
                                            <a href="javascript:void(0)" onclick='uploadResmi("<?php echo encrypt_decrypt('encrypt', $value->id_pengajuan); ?>","<?php echo $value->no_sppirt; ?>")' title="Upload Surat Rekomendasi Pencabutan" class="btn btn-primary btn-xs mr-2"><i class="fa fa-cloud-upload fa-lg"></i></a>
                                        <?php } ?>

                                        <?php if ($userData['id_role']== 1 || $userData['id_role']== 3 || $userData['id_role'] == 5) { ?>
                                            <a href="javascript:void(0)" onclick='uploadRekomendasi("<?php echo encrypt_decrypt('encrypt', $value->id_pengajuan); ?>")' title="Upload Surat Rekomendasi Pencabutan" class="btn btn-primary btn-xs mr-2"><i class="fa fa-cloud-upload fa-lg"></i></a>
                                        <?php } ?>

                                    <?php } ?>

                                </td>
                                <td style="text-align:center;">

                                    <?php if($value->coundown_status==0){ ?>

                                        <?php if ($value->status_dikembalikan_user == 1) { ?>
                                            
                                            <a href="<?= !empty($value->surat_resmi_pembekuan_akun) ? BASE_URL_ASSETS.'uploads/pengawasan/surat_resmi_pembatalan/'.$value->surat_resmi_pembekuan_akun : ''; ?>" target="_blank" title="Lihat Surat Resmi Pembatalan" class="btn btn-info btn-xs <?= !empty($value->surat_resmi_pembekuan_akun) ? '' : 'disabled-click'; ?> mr-2"><i class="fa fa-file"></i></a>

                                        <?php } ?>

                                        <a href="<?= !empty($value->surat_rekomendasi_pembekuan_akun) ? BASE_URL_ASSETS.'uploads/pengawasan/surat_rekomendasi_pembatalan/'.$value->surat_rekomendasi_pembekuan_akun : ''; ?>" target="_blank" title="Lihat Surat Rekomendasi Pembatalan" class="btn btn-info btn-xs mr-2 <?= !empty($value->surat_rekomendasi_pembekuan_akun) ? '' : 'disabled-click'; ?>"><i class="fa fa-file"></i></a>

                                        <?php if (($value->status_dikembalikan_user == 1) && ($userData['id_role']== 1 || $userData['id_role']== 4 || $userData['id_role'] == 8)) { ?>
                                            <a href="javascript:void(0)" onclick='uploadResmiPembekuan("<?php echo encrypt_decrypt('encrypt', $value->nib); ?>","<?php echo $value->nib; ?>")' title="Upload Surat Resmi Pembatalan" class="btn btn-primary btn-xs mr-2"><i class="fa fa-cloud-upload fa-lg"></i></a>
                                        <?php } ?>

                                        <?php if (($userData['id_role']== 1 || $userData['id_role']== 3 || $userData['id_role'] == 5)) { ?>
                                            <a href="javascript:void(0)" onclick='uploadRekomendasiPembekuanAkun("<?php echo encrypt_decrypt('encrypt', $value->nib); ?>")' title="Upload Surat Rekomendasi Pembatalan" class="btn btn-primary btn-xs mr-2"><i class="fa fa-cloud-upload fa-lg"></i></a>
                                        <?php } ?>

                                    <?php } ?>

                                </td>
                            </tr>

                            <tr>
                                <td style="text-align:center;">

                                    <?php if($value->coundown_status==0){ ?>

                                        <?php if($value->status_ptsp_product=='0' && $userData['id_role'] != 2 && $userData['id_role'] != 3 && $userData['id_role'] != 5){ ?>
                                            <a href="javascript:void(0)" onclick='pembatalanData("<?php echo encrypt_decrypt('encrypt', $value->id_pengajuan); ?>","<?php echo $value->no_sppirt; ?>")' class="btn btn-success btn-xs mr-2">Approve</a>
                                            <a href="javascript:void(0)" onclick='rejectPembatalanData("<?php echo encrypt_decrypt('encrypt', $value->id_pengajuan); ?>")' class="btn btn-warning btn-xs mr-2">Reject</a>
                                        <?php } ?>

                                    <?php } ?>

                                </td>
                                <td style="text-align:center;">

                                    <?php if($value->coundown_status==0){ ?>

                                        <?php if ($value->status_dikembalikan_user == 2 && $userData['id_role'] != 2 && $userData['id_role'] != 3 && $userData['id_role'] != 5) { ?>
                                            <a href="javascript:void(0)" onclick='penangguhanData("<?php echo encrypt_decrypt('encrypt', $value->nib); ?>","<?php echo $value->nib; ?>")' class="btn btn-success btn-xs mr-2">Approve</a>
                                            <a href="javascript:void(0)" onclick='tolakPenangguhan("<?php echo encrypt_decrypt('encrypt', $value->nib); ?>","<?php echo $value->nib; ?>")' class="btn btn-warning btn-xs mr-2">Reject</a>
                                        <?php } ?>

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

<!--- PEMCABUTAN/PEMBATALAN SPPIRT --->
<div class="modal fade" id="modal-form-rekomendasi-pembatalan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/monitoring/upload-rekomendasi-pembatalan'; ?>" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Unggah Surat Rekomendasi Pencabutan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">

                    <input type="hidden" name="id_pengajuan" id="id_pengajuan" value="">

                    <div class="col-md-12" style="padding-top: 10px;">
                        <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                            <button type="button" class="btn btn-primary" id="upload_rekomendasi_pembatalan" style="width: 100%;">
                                <i class="fa fa-upload"></i>
                                <span>Unggah Surat Rekomendasi Pencabutan</span>
                            </button>
                        </div>
                        <input type="file" id="rekomendasi_pembatalan" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-unggah-surat-rekomendasi-pencabutan')" style="display: none;">
                        <br>
                        <span id="file-unggah-surat-rekomendasi-pencabutan"></span>
                        <br>
                        <br>
                        <h4 id="doc-template">Untuk contoh format surat rekomendasi pencabutan <a style="color:#40bac0" href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-resmi-pembatalan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" id="form-late-approve" novalidate method="POST" action="" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Unggah Surat Resmi Pencabutan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">

                    <input type="hidden" name="url_return" value="backend/pembatalan-disetujui">

                    <div class="col-md-12" style="padding-top: 10px;">
                       <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                            <button type="button" class="btn btn-primary" id="upload_resmi_pembatalan"  style="width: 100%;">
                                <i class="fa fa-upload"></i>
                                <span>Unggah Surat Resmi Pencabutan</span>
                            </button>
                        </div>
                        <br>
                        <input type="file" id="resmi_pembatalan" name="resmi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-unggah-surat-resmi-pembatalan')" style="display: none;">
                        <br>
                        <br>
                        <span id="file-unggah-surat-resmi-pembatalan"></span>
                        <h4 id="doc-template">Untuk contoh format surat resmi pembatalan <a style="color:#40bac0" href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_ptsp.pdf" target="_blank"><br>Lihat Disini.</a></h4>
               
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-pembatalan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" id="form-approve" novalidate method="POST" action="" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Pembatalan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <h4>Dengan mengisi form ini anda akan menyetujui pencabutan verifikasi PIRT dengan nomor: <span id="sppirt"></span></h4>
                
                <div class="col-md-12" style="padding-top: 10px;">
                    <label class="form-label col-md-12">Unggah Surat Resmi Pembatalan</label>
                    <div class="btn-group col-md-12" style="padding-bottom: 7px; width: 100%;">
                        <button type="button" class="btn btn-primary" id="upload_pembatalan" >
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Resmi Pencabutan</span>
                        </button>
                    </div>
                    <input type="file" id="pembatalan" name="resmi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-form-pembatalan')" style="display: none;">
                    <br>
                    <span id="file-form-pembatalan"></span>
                    <br>
                    <br>
                    <h4 id="doc-template">Untuk contoh format surat resmi pencabutan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_ptsp.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>


<!--- PEMBEKUAN AKUN --->
<div class="modal fade" id="modal-form-rekomendasi-pembekuan-akun" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <form class="row g-3 needs-validation" novalidate method="POST" action="<?php echo base_url().'backend/monitoring/upload-rekomendasi-pembekuan-akun'; ?>" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Unggah Surat Rekomendasi Pembekuan Akun</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">

                <input type="hidden" name="nib_rekomendasi" id="nib_rekomendasi" value="">
                <div class="col-md-12" style="padding-top: 10px;">
                    <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                        <button type="button" class="btn btn-primary" id="upload_rekomendasi_pembekuan_akun">
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Rekomendasi Pembekuan Akun</span>
                        </button>
                    </div>
                    <br>
                    <input type="file" id="rekomendasi_pembekuan_akun" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-unggah-surat-rekomendasi-pembekuan')" style="display: none;">
                    <br>
                    <br>
                    <span id="file-unggah-surat-rekomendasi-pembekuan"></span>
                    <h4 id="doc-template">Untuk contoh format surat rekomendasi pembekuan akun<a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembekuan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>
                
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-resmi-pembekuan-akun" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" id="form-resmi-approve-pembekuan" novalidate method="POST" action="" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Unggah Surat Resmi Pembekuan Akun</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                
                <div class="col-md-12" style="padding-top: 10px;">
                    <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                        <button type="button" class="btn btn-primary" id="upload_resmi_pembekuan_akun">
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Resmi Pembekuan Akun</span>
                        </button>
                    </div>
                    <input type="file" id="resmi_pembekuan_akun" name="resmi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-unggah-surat-resmi-pembekuan')" style="display: none;">
                    <br>
                    <span id="file-unggah-surat-resmi-pembekuan"></span>
                    <br>
                    <br>

                    <h4 id="doc-template">Untuk contoh format surat resmi pembekuan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembekuan_ptsp.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-penangguhan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" id="form-approve-pembekuan" novalidate method="POST" action="" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Persetujuan Penangguhan Akun</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <h4>Dengan mengisi form ini anda akan menyetujui penangguhan akun dengan NIB: <span id="nib"></span></h4>
         
                <div class="col-md-12" style="padding-top: 10px;">
                    <div class="btn-group col-md-12" style="padding-bottom: 7px; width: :100%;">
                        <button type="button" class="btn btn-primary" id="upload_pembekuan_akun">
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Resmi Pembekuan</span>
                        </button>
                    </div>

                    <input type="file" id="pembekuan_akun" name="resmi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeFileName(this,'file-name-penangguhan')" style="display: none;">
                    <p class="text-danger mb-0" style="">*) Tipe file: pdf *) Maks. ukuran file: 3 MB</p>
                    <br>
                    <span id="file-name-penangguhan"></span>
                    <br>
                    <br>

                    <h4 id="doc-template">Untuk contoh format surat resmi pembekuan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembekuan_ptsp.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>
  

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-form-tolak-penangguhan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="row g-3 needs-validation" id="form-cancel" novalidate method="POST" action="" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Penolakan Penangguhan Akun</h5>
                <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <h4>Dengan mengisi form ini anda akan menolak penangguhan akun dengan NIB: <span id="nib_tolak_penangguhan"></span></h4>
                
                <div class="col-md-12" style="padding-top: 10px;">
                    <label class="form-label">Alasan Penolakan Penangguhan akun</label>
                    <textarea class="form-control" name="alasan_penolakan_penangguhan_akun" id="alasan_penolakan_penangguhan_akun" style="height: 300px;"></textarea>
                </div>
                <div class="col-md-12" style="padding-top: 20px;">
                    <label class="form-label"></label>
                    
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>

<script type="text/javascript" >
function approveData(id) {
    swal({
        title: 'Are you sure?',
        text: "Anda yakin akan menyetujui pencabutan ini?",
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
        text: "Anda yakin akan menolak pencabutan ini?",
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
/// PEMBATALANN/PECANBUTAN SPPIRT ///
$('#upload_rekomendasi_pembatalan').click(function(){ $('#rekomendasi_pembatalan').trigger('click'); });
function uploadRekomendasi(id){

    $('#modal-form-rekomendasi-pembatalan').modal('show');
    $('#id_pengajuan').val(id);

}

$('#upload_resmi_pembatalan').click(function(){ $('#resmi_pembatalan').trigger('click'); });
function uploadResmi(id,nib){

    var url = "<?php echo base_url('backend/monitoring/approve-pembatalan/'); ?>"+id;

    $('#modal-form-resmi-pembatalan').modal('show');
    $('#form-late-approve').attr('action', url);
    // $('#nib').val(nib);

}

$('#upload_pembatalan').click(function(){ $('#pembatalan').trigger('click'); });
function pembatalanData(id,sppirt){
    var url = "<?php echo base_url('backend/monitoring/approve-pembatalan/'); ?>"+id;

    $('#modal-form-pembatalan').modal('show');
    $('#form-approve').attr('action', url);
    $('#sppirt').html(sppirt);    

}

function rejectPembatalanData(id) {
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
            window.location.href = "<?php echo base_url('backend/monitoring/cancel-pembatalan/'); ?>"+id;
        }
    })
}

/// PEMBEKUAN AKUN ///
$('#upload_rekomendasi_pembekuan_akun').click(function(){ $('#rekomendasi_pembekuan_akun').trigger('click'); });
function uploadRekomendasiPembekuanAkun(nib){

    $('#modal-form-rekomendasi-pembekuan-akun').modal('show');
    $('#nib_rekomendasi').val(nib);

}

$('#upload_resmi_pembekuan_akun').click(function(){ $('#resmi_pembekuan_akun').trigger('click'); });
function uploadResmiPembekuan(id,nib){
    var url = "<?php echo base_url('backend/monitoring/approve-pembekuan/'); ?>"+id;

    $('#modal-form-resmi-pembekuan-akun').modal('show');
    $('#form-resmi-approve-pembekuan').attr('action', url);
    // $('#nib').val(nib);

}

$('#upload_pembekuan_akun').click(function(){ $('#pembekuan_akun').trigger('click'); });
function penangguhanData(id,nib){
    var url = "<?php echo base_url('backend/monitoring/approve-pembekuan/'); ?>"+id;

    $('#modal-form-penangguhan').modal('show');
    $('#form-approve-pembekuan').attr('action', url);
    $('#nib').html(nib);

}

function tolakPenangguhan(id,nib){
    var url = "<?php echo base_url('backend/monitoring/cancel-pembekuan/'); ?>"+id;

    $('#modal-form-tolak-penangguhan').modal('show');
    $('#form-cancel').attr('action', url);
    $('#nib_tolak_penangguhan').html(nib);

}




function changeFileName(input,id_name){
    var file_name = 'Selected File: '+ input.files[0].name;
    $("#"+id_name).html(file_name);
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