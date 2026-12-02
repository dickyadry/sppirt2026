<div class="row">
    <div class="col-12 text-right mb-2">
        <form action="" method="GET">
            <div class="form-row form_pelaku_usaha form_dinkes">
                <div class="form-group col-md-12">
                    <div class="d-block">
                        <label class="d-block">&nbsp;</label>
                        <button type="button" id="btn-tambah" class="btn btn-primary pull-left"><i class="fa fa-plus"></i> Buat Peringatan</button>
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>Cari Berdasarkan NIB</label>
                    <input type="text" class="form-control" name="q" value="<?php echo isset($_GET['q'])?$this->security->xss_clean(htmlspecialchars(stripslashes($_GET['q']))):''; ?>">
                </div> 
                <div class="form-group col-md-2">

                    <label>Tipe Peringatan</label>
                    <select name="type" class="form-control">
                        <option value=""  <?php if (isset($_GET['type']) && $_GET['type'] == "") { ?> selected <?php } ?>>Semua</option>
                        <option value="produk" <?php if (isset($_GET['type']) && $_GET['type'] == "produk") { ?> selected <?php } ?>>Produk</option>
                        <option value="pelaku_usaha" <?php if (isset($_GET['type']) && $_GET['type'] == "pelaku_usaha") { ?> selected <?php } ?>>Pelaku Usaha</option>
                    </select>

                </div>
                <div class="form-group col-md-2">

                    <label>Status Verifikasi</label>
                    <select name="status_peringatan" class="form-control" id="status_peringatan">
                        <option value=""  <?php if (isset($_GET['status_peringatan']) && $_GET['status_peringatan'] == "") { ?> selected <?php } ?>>Semua</option>
                        <option value="0" <?php if (isset($_GET['status_peringatan']) && $_GET['status_peringatan'] == "0") { ?> selected <?php } ?>>Dibaca</option>
                        <option value="1" <?php if (isset($_GET['status_peringatan']) && $_GET['status_peringatan'] == "1") { ?> selected <?php } ?>>Terkirim</option>
                    </select>

                </div>
                <div class="form-group col-md-2">
                    <?php
                        $readonlyprov = '';
                        $readonly = '';
                        $prov = isset($_GET['id_prov'])?$_GET['id_prov']:'';
                        $kota = isset($_GET['id_kota'])?$_GET['id_kota']:'';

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
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tipe Peringatan</th>
                                <th>NIB</th>
                                <th>Provinsi</th>
                                <th>Kabupaten/Kota</th>
                                <th>Nama Pelaku Usaha</th>
                                <th>Batas Perbaikan</th>
                                <th>Tanggal Dibuat</th>
                                <th>Status</th>
                                <th>Tanggal Dibaca</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($datas as $key => $value) { ?>
                            <tr>
                                <td style="text-align: center;"><?php echo $no++; ?></td>
                                <td><?php echo $value->type === "pelaku_usaha" ? "Pelaku Usaha" : "Produk"; ?></td>
                                <td><?php echo $value->nib; ?></td>
                                <td><?php echo $value->nama_prov ?></td>
                                <td><?php echo $value->nama_kota ?></td>
                                <td>
                                    <p>
                                        <?php
                                            $user = $this->db->get_where("tb_user", ["nib" => $value->nib])->row();
                                            echo $user ? $user->nama_pelaku_usaha : "";
                                        ?>
                                    </p>
                                </td>
                                <td><?php echo date('d-m-Y',strtotime($value->batas_perbaikan)); ?></td>
                                <td><?php echo date('d-m-Y',strtotime($value->created_at)); ?></td>
                                <td><?php echo $value->status_peringatan == 1 ? "<div class='badge badge-info'>Terkirim</div>": "<div class='badge badge-success'>Dibaca</div>"; ?></td>
                                <td><?php echo $value->readed_at ? date('d-m-Y',strtotime($value->readed_at)) : ""; ?></td>
                                <td>
                                    <div class="d-flex" style="align-items: center; gap: 0.125rem;">
                                        <?php if ($value->type === "pelaku_usaha"): ?>
                                            <a href="#" type="button" onclick="ButtonPembekuanAkun('<?php echo $value->nib ?>')" class="btn btn-danger shadow btn-xs sharp mr-1"><i class="fa fa-user-times"></i></a>
                                        <?php endif; ?>
                                        <?php if ($value->type === "produk"): ?>
                                        <?php
                                            $sppirt = $this->db->get_where("tb_pengajuan_sppirt", ["no_sppirt" => $value->no_sppirt])->row();
                                        ?>
                                            <a href="#" type="button" onclick="ButtonPembekuanProduk('<?php echo $sppirt->id_pengajuan ?>')" class="btn btn-danger shadow btn-xs sharp mr-1"><i class="fa fa-user-times"></i></a>
                                        <?php endif; ?>
                                        <a href="#" type="button" id="btn-detail-'<?php echo $value->id_peringatan ?>'" onclick="ButtonDetail('<?php echo $value->id_peringatan ?>')" class="btn btn-info shadow btn-xs sharp mr-1"><i class="fa fa-eye"></i></a>
                                        <a href="#" type="button" id="btn-edit-'<?php echo $value->id_peringatan ?>'" onclick="ButtonEdit('<?php echo $value->id_peringatan ?>')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                                        <a href="#" type="button" id="btn-delete-'<?php echo $value->id_peringatan ?>'" onclick="ButtonDelete('<?php echo $value->id_peringatan ?>')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
                                    </div>	
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="btn-group mt-2 text-right">
                                    Showing <?php echo ($total_data != 0) ? $start+1 : 0; ?> to <?php echo $start + count($datas); ?> of <?php echo $total_data; ?> entries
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

<div class="modal fade" id="modal-form">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form">
                    <input type="hidden" name="id_peringatan" id="id_peringatan">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Jenis Peringatan</label>
                            <select name="type" id="type" class="form-control w-full d-block">
                                <option value=""></option>
                                <option value="pelaku_usaha">Peringatan Pelaku Usaha</option>
                                <option value="produk">Peringatan Produk</option>
                            </select>
                        </div>
                        <div id="form-search-nib" method="POST" onkeydown="return event.key != 'Enter';">
                            <div class="form-row">
                                <div class="form-group col-md-9">
                                    <label id="searchLabel" for="nib">Cari NIB / No SPPIRT</label>
                                    <input type="text" name="nib" class="form-control" id="nib">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-block btn-warning" id="btn-search-nib"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body detail-user" style="display: none;">
                        <h4>Data Pelaku Usaha</h4>
                        <hr>
                        <div class="row text-dark">
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-4 col-form-label"><b>Nama</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="nama"></p>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-4 col-form-label"><b>Nama Usaha</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="nama_usaha"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-group row">
                                    <label for="nik" class="col-sm-4 col-form-label"><b>NIK</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="nik"></p>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-4 col-form-label"><b>NIB</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="nib_pelaku_usaha"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-2 col-form-label"><b>Alamat Usaha</b></label>
                                    <div class="col-sm-10">
                                        <p class="mt-1" id="alamat_usaha"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row text-dark">
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-4 col-form-label"><b>No Telpon</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="no_telp"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-12">
                                <div class="form-group row">
                                    <label for="nama" class="col-sm-4 col-form-label"><b>Email</b></label>
                                    <div class="col-sm-8">
                                        <p class="mt-1" id="email"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan Peringatan<span style="color: red;">*</span></label>
                            <textarea class="form-control" name="keterangan" id="keterangan" style="height: 300px;" required></textarea>
                            <span class="keterangan_error text-danger"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Batas Akhir Perbaikan</label>
                            <input type="date" class="form-control" name="batas_perbaikan" id="batas_perbaikan" required>
                        </div>
                        <div class="form-group">
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary btn-submit" id="form-submit-btn">Submit</button>
                        </div>
                     </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-form-pembataan-akun" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Penangguhan Akun</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form class="row g-3" id="form-send-submission-akun" method="POST" enctype="multipart/form-data">
                    <div class="col-md-12">
                        <label class="form-label">Alasan Penangguhan Akun</label>
                        <input type="hidden" name="nib_modal" id="nib_modal">
                        <textarea class="form-control" name="alasan_pembatalan" id="alasan_pembatalan" style="height: 300px;"></textarea>
                    </div>
                    <div class="col-md-12" style="padding-top: 20px;">
                        <label class="form-label">Unggah Surat Rekomendasi Pembekuan</label>
                        <div class="btn-group" style="padding-bottom: 7px;">
                            <button type="button" class="btn btn-primary" id="upload_button">
                                <i class="fa fa-upload"></i>
                                <span>Unggah Surat Rekomendasi Pembekuan</span>
                            </button>
                        </div>
                        <input type="file" id="rekomendasi_pembatalan" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeName(this)" style="display: none;">
                        <br>
                        <span id="file-name"></span>
                        <h4 id="doc-template">Untuk contoh format surat rekomendasi pembekuan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembekuan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label"></label>
                        <button type="button" class="btn btn-primary" id="btn-submit-pembatalan-akun" style="width: 100%;">Submit</button>
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-form-pembataan-produk" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="row g-3" id="form-send-submission-produk" method="POST" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Pengajuan Pencabuatan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <label class="form-label">Alasan Pencabuatan</label>
                    <input type="hidden" name="id_pengajuan" id="id_pengajuan">
                    <div class="basic-form">
                        <form>
                            <div class="mb-3">
                                <?php foreach ($this->db->get_where("tb_pengajuan_sppirt_alasan_pencabutan")->result() as $key => $value) { ?>
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="id_alasan_pencabutan[]" id="check<?php echo $value->id_alasan; ?>" value="<?php echo $value->id_alasan; ?>">
                                    <label class="form-check-label" for="check<?php echo $value->id_alasan; ?>"><?php echo $value->alasan; ?></label>
                                </div>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Alasan Lainnya</label>
                    <textarea class="form-control" name="alasan_pembatalan" id="alasan_pembatalan" style="height: 100px;"></textarea>
                </div>
                <div class="col-md-12" style="padding-top: 20px;">
                    <label class="form-label">Unggah Surat Rekomendasi Pencabuatan</label>
                    <div class="btn-group" style="padding-bottom: 7px; width: 100%;">
                        <button type="button" class="btn btn-primary" id="upload_button_produk">
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Rekomendasi Pencabuatan</span>
                        </button>
                    </div>
                    <input type="file" id="rekomendasi_pembatalan_produk" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeName(this)" style="display: none;">
                    <br>
                    <span id="file-name"></span>
                    <h4 id="doc-template">Untuk contoh format surat rekomendasi Pencabuatan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn-submit-pembatalan-produk">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
        </form>
    </div>
</div>
<script type="text/javascript">

    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57)){
            return false;
        }
  
        return true;
    }

    function changeName(input){
        var file_name = 'Selected File: '+ input.files[0].name;
        $("#file-name").html(file_name);
    }

    $('#btn-tambah').click(function() {
        aksi = 'tambah';
        $('#form')[0].reset()
        $('#modal-form').modal('show')
        $(".detail-user").hide();
        $('.modal-title').text('Tambah Peringatan')
        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
        $("#btn-search-nib").show();
        $("#form-submit-btn").show();
        document.querySelectorAll("input,select,textarea").forEach((element) => element.disabled = false);
    })

    function ButtonDetail(id) {
        aksi = 'ubah'
        $('#form')[0].reset()

        $(".detail-user").hide();
        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
        $('#modal-form').modal('show')
        $('.modal-title').text('Detail Peringatan')
        $.ajax({
            url: base_url + 'backend/peringatan/getDataById/' + id,
            dataType: 'json',
            success: (response) => {
                $.each(response.data, function(key, value) {
                    $('#' + key).val(value);
                    if (key === "type" && value === "produk") $('#nib').val(response.data.no_sppirt);
                    if (key === "type") $('#' + key).change();

                    $('#' + key).prop("disabled", true);
                })

                $("#btn-search-nib")[0].click()
                $("#btn-search-nib").hide();
                $("#form-submit-btn").hide();
            }
        })
    }

    function ButtonEdit(id) {
        aksi = 'ubah'
        $('#form')[0].reset()

        $(".detail-user").hide();
        $('.text-danger').empty()
        $('.is-invalid').removeClass('is-invalid')
        $('.is-valid').removeClass('is-valid')
        $('#modal-form').modal('show')
        $('.modal-title').text('Ubah Peringatan')
        $("#btn-search-nib").show();
        $("#form-submit-btn").show();
        document.querySelectorAll("input,select,textarea").forEach((element) => element.disabled = false);
        $.ajax({
            url: base_url + 'backend/peringatan/getDataById/' + id,
            dataType: 'json',
            success: (response) => {
                $.each(response.data, function(key, value) {
                    $('#' + key).val(value);
                    if (key === "type" && value === "produk") $('#nib').val(response.data.no_sppirt);
                    if (key === "type") $('#' + key).change();

                    $('#' + key).prop("disabled", false);
                })

                $("#btn-search-nib")[0].click()
            }
        })
    }

    function ButtonPembekuanAkun(nib) {
        $('#modal-form-pembataan-akun').modal('show');
        $('#nib_modal').val(nib);
        $('#alasan_pembatalan').val('');
    }

    function ButtonPembekuanProduk(id_pengajuan) {
        $('#modal-form-pembataan-produk').modal('show');
        $('#id_pengajuan').val(id_pengajuan);
    }

    $('#upload_button').click(function(){ $('#rekomendasi_pembatalan').trigger('click'); });
    $("#btn-submit-pembatalan-akun").click(function(e){
        e.preventDefault("submit")
        var formData = new FormData($('#form-send-submission-akun')[0]);
        $.ajax({
            url:`${base_url}backend/pembatalan-akun/save-submission`,
            type:"post",
            dataType:'json',
            contentType: false,
            processData: false,
            data: formData,
            success:function(response){
                $('#modal-form-pembataan-akun').modal('hide');
                if (response.status == 200) {
                    Swal.fire({
                      type: 'success',
                      title: 'Success',
                      text: response.message,
                      showConfirmButton: false,
                      timer: 1500
                    }).then(() => {
                        location.reload();
                    })
                }
                else{
                    Swal.fire({
                      type: 'warning',
                      title: 'Error',
                      text: response.message,
                      showConfirmButton: false,
                      timer: 1500
                    })
                }
            }
        })
    })

    $('#upload_button_produk').click(function(){ $('#rekomendasi_pembatalan_produk').trigger('click'); });
    $("#btn-submit-pembatalan-produk").click(function(e){

        var chk_arr =  document.getElementsByName("id_alasan_pencabutan[]");
        var chklength = chk_arr.length;  

        var status = 0;
        for(k=0;k< chklength;k++)
        {
            if(chk_arr[k].checked){
                status = 1;
            }

        } 

        if(status==0){
            Swal.fire({
                type: 'error',
                title: 'Oops...',
                text: 'Silahkan pilih alasan pencabutan',
            });
            return false;
        }
        
        e.preventDefault("submit")
        var formData = new FormData($('#form-send-submission-produk')[0]);
        $.ajax({
            url:`${base_url}backend/pengajuan-pencabutan/save-submission`,
            type:"post",
            dataType:'json',
            contentType: false,
            processData: false,
            data: formData,
            success:function(response){
                if (response.status == 200) {
                    $('#modal-form-pembataan-produk').modal('hide');
                    Swal.fire({
                      type: 'success',
                      title: 'Success',
                      text: response.message,
                      showConfirmButton: false,
                      timer: 1500
                    }).then(() => {
                        location.reload();
                    })
                }
                else{
                    Swal.fire({
                      type: 'warning',
                      title: 'Error',
                      text: response.message,
                      showConfirmButton: false,
                      timer: 1500
                    })
                }
            }
        })

    })

    $('.btn-submit').click(function() {
        if (!$("#form [name='batas_perbaikan']").val()) return error("Harap masukan batas perbaikan");
        
        $.ajax({
            url: base_url + 'backend/pembatalan-akun/' + aksi + 'peringatan',
            dataType: 'json',
            type: 'POST',
            data: $('#form').serialize(),
            success: (response) => {
                $('#form')[0].reset();
                
                if (response.status) {
                    sukses(response.message);
                    $('#modal-form').modal('hide')
                    setTimeout(() => {
                        window.location.reload()
                    }, 1000);
                } else {
                    var error = response.error
                    $.each(error, function(key, value) {

                        $('.' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
                        $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
                    })
                }
            }
        })
    })

    function ButtonDelete(id) {
        swal({
            title: "Yakin ingin menghapus data?",
            text: "Data yang sudah dihapus tidak bisa dikembalikan!!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus!!",
            closeOnConfirm: !1
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: base_url + 'backend/peringatan/delete/' + id,
                    type: 'post',
                    dataType: 'json',
                    success: (response) => {
                        sukses(response.alert);
                        setTimeout(() => {
                            window.location.reload()
                        }, 1000);
                    }
                })
            }
        })
    }

    $('#btn-search-nib').click(function(e){
        e.preventDefault("submit");
        var nib = $("#nib").val();
        var type = $("#type").val();
        $.ajax({
            type:'POST',
            url: '<?php echo base_url() . 'backend/peringatan/search-nib' ?>',            
            data:{'nib':nib, 'type': type},
            dataType : 'json',
            beforeSend: function(e){
                $('.box-loading').show();
            },
            success: function (data) {
                $('.box-loading').hide();
                if (data.status == 200) {
                    $(".detail-user").show();
                    $("#nama").text(data.userData['nama']);
                    $("#nama_usaha").text(data.userData['nama_usaha']);
                    $("#nik").text(data.userData['nik']);
                    $("#nib_pelaku_usaha").text(data.userData['nib']);
                    $("#alamat_usaha").text(data.userData['alamat_usaha']);
                    $("#no_telp").text(data.userData['no_telp']);
                    $("#email").text(data.userData['email']);
                }
                else{
                    $(".detail-user").hide();
                    error(data.message);
                }
            }
        });
    });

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