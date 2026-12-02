<style type="text/css">
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Pengajuan Pencabutan</h4>
            </div>
            <div class="card-body">
                <form id="form-search-sppirt" method="POST" onkeydown="return event.key != 'Enter';">
                    <div class="form-row">
                        <div class="form-group col-md-1"></div>
                        <div class="form-group col-md-8">
                            <label for="nib">Cari SPPIRT</label>
                            <br>
                            <input type="text" name="sppirt" class="form-control" id="sppirt">
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-block btn-warning" id="btn-search-sppirt"> <i class="fa fa-search" style="margin-right: 6px;"></i> Search</button>
                        </div>
                        <div class="form-group col-md-1"></div>
                    </div>
                </form>
            </div>
            <div class="card-body detail-data" style="display: none;">
                <h4>Data Produk</h4>
                <hr>
                <div class="row text-dark">
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>No. SPPIRT</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="no_sppirt"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>NIB</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="nib"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-dark">
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Nama Produk Pangan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="nama_produk_pangan"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-dark">
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Jenis Produk Pangan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="nama_kategori_jenis_pangan"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nik" class="col-sm-4 col-form-label"><b>Nama Jenis Pangan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="nama_jenis_pangan"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Jenis Kemasan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="nama_kemasan"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <label for="nama" class="col-sm-2 col-form-label"><b>Deskripsi Jenis Pangan</b></label>
                            <div class="col-sm-10">
                                <p class="mt-1" id="deskripsi"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-dark">
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Komposisi Pangan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="komposisi"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-dark">
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Berat Bersih</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="isi_bersih"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="row">
                            <label for="nama" class="col-sm-4 col-form-label"><b>Masa Simpan</b></label>
                            <div class="col-sm-8">
                                <p class="mt-1" id="masa_simpan"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <div class="form-group mb-0" style="">
                            <button type="button" id="btn-pengajuan-penangguhan" class="btn btn-danger">Rekomendasikan Pencabutan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="loader" class="text-center" style="display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; flex-direction: row; align-items: center; justify-content: center; padding: 10px; z-index: 1060; overflow-x: hidden; background-color: rgba(0,0,0,.4); -webkit-overflow-scrolling: touch;">
    <div class="spinner-border text-light" role="status" style="padding: 50px;"></div>
</div>

<div class="modal fade" id="modal-form-pembataan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="row g-3" id="form-send-submission" method="POST" enctype="multipart/form-data">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Form Pengajuan Pencabuatan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <label class="form-label">Alasan Pencabuatan</label>
                    <input type="hidden" name="id_pengajuan" id="id_pengajuan">
                    <div class="basic-form">
                        <form>
                            <div class="mb-3">
                                <?php foreach ($alasan_pencabutan as $key => $value) { ?>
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
                        <button type="button" class="btn btn-primary" id="upload_button">
                            <i class="fa fa-upload"></i>
                            <span>Unggah Surat Rekomendasi Pencabuatan</span>
                        </button>
                    </div>
                    <input type="file" id="rekomendasi_pembatalan" name="rekomendasi_pembatalan" accept="application/pdf,application/,application/doc" onchange="changeName(this)" style="display: none;">
                    <br>
                    <span id="file-name"></span>
                    <h4 id="doc-template">Untuk contoh format surat rekomendasi Pencabuatan <a href="<?= base_url() ?>assets/backend/template_dokumen/contoh_format_pembatalan_dinkes.pdf" target="_blank"><br>Lihat Disini.</a></h4>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn-submit">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>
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

    $('#btn-search-sppirt').click(function(e){
        e.preventDefault("submit");

        var sppirt = $("#sppirt").val();

        $.ajax({
            type:'POST',
            url: '<?php echo base_url() . 'backend/pengajuan-pencabutan/search' ?>',            
            data:{'sppirt':sppirt},
            dataType : 'json',
            beforeSend: function(e){
                $('#loader').css('display', 'flex');
            },
            success: function (response) {
                $('#loader').css('display', 'none');
                if (response.status == 200) {
                    $(".detail-data").show();
                    $("#id_pengajuan").val(response.data.id_pengajuan);
                    $("#nib").text(response.data.nib);
                    $("#no_sppirt").text(response.data.no_sppirt);
                    $("#nama_produk_pangan").text(response.data.nama_produk_pangan);
                    $("#nama_kategori_jenis_pangan").text(response.data.nama_kategori_jenis_pangan);
                    $("#nama_jenis_pangan").text(response.data.nama_jenis_pangan);
                    $("#nama_kemasan").text(response.data.nama_kemasan);
                    $("#deskripsi").text(response.data.deskripsi);
                    $("#komposisi").text(response.data.komposisi);
                    $("#isi_bersih_produk").text(response.data.isi_bersih_produk);
                    $("#masa_simpan").text(response.data.masa_simpan+' '+response.data.jenis_simpan.toUpperCase());
                }
                else{
                    $(".detail-data").hide();
                    $('#form-search-sppirt')[0].reset();
                    Swal.fire({
                        type: 'error',
                        title: 'Oops...',
                        text: response.message,
                    });
                }
            }
        });
    });

    $('#btn-pengajuan-penangguhan').click(function(e){
        e.preventDefault("submit");

        $('#modal-form-pembataan').modal('show');
        // $('#id_pengajuan').val(id_pengajuan);
        $('#alasan_pembatalan').val('');
    });

    $('#upload_button').click(function(){ $('#rekomendasi_pembatalan').trigger('click'); });

    function changeName(input){
        var file_name = 'Selected File: '+ input.files[0].name;
        $("#file-name").html(file_name);
    }

    $("#btn-submit").click(function(e){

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
        var formData = new FormData($('#form-send-submission')[0]);
        $.ajax({
            url:`${base_url}backend/pengajuan-pencabutan/save-submission`,
            type:"post",
            dataType:'json',
            contentType: false,
            processData: false,
            data: formData,
            success:function(response){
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

    function closeModal(){
        $('#modal-form-pembataan').modal('hide');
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