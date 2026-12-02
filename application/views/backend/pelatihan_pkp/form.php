<div class="row">
    <div class="col-xl-12">
        <div class="d-sm-flex  d-block align-items-center mb-4">
            <div class="mr-auto">
     
            </div>
            <div class="dropdown custom-dropdown mr-3 mb-2">
                
            </div>
            <div class="dashboard_bar mb-1">
                <a href="<?php echo base_url();?>backend/pelatihan-pkp">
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
                <h4 class="card-title">Form Pelatihan PKP</h4>
            </div>
            <div class="card-body" id="body-kontak">
                <div class="basic-form">
                    <div class="form-row">

                        <?php $action = isset($data->id)?base_url().'backend/pelatihan-pkp/update/'.encrypt_decrypt('encrypt', $data->id):base_url().'backend/pelatihan-pkp/save'; ?>
                        <form class="form-pengajuan-irtp" action="<?php echo $action; ?>" method="POST" onsubmit="return validateForm()">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Penyelenggara PKP <font color="red" class="label-keterangan">
                                                <i>
                                                    <sup>*</sup></i>
                                            </font>
                                        </label>

                                         <div class="input-group">
                                            <select name="id_penyelenggara_pkp" class="form-control" id="id_penyelenggara_pkp" <?php if($id_role==10){?> disabled <?php } ?> onchange="pengajarData()">
                                                <?php foreach ($penyelenggara_pkp as $key => $value) { ?>
                                                    <option value="<?php echo $value->id; ?>" <?php if((isset($data->id_penyelenggara_pkp) && $data->id_penyelenggara_pkp==$value->id) || $id_penyelenggara_pkp == $value->id){ ?> selected <?php } ?>><?php echo $value->nama_penyelenggara; ?></option>
                                                <?php } ?>
                                            </select>

                                            <?php if($id_role!=10){?>
                                            <a href="<?php echo base_url();?>penyelenggara-pkp">
                                                <button type="button" class="btn btn-primary ml-2">
                                                    <span class="btn-icon-left text-primary"><i class="fa fa-plus color-primary"></i></span>Tambah Penyelanggara
                                                </button>
                                            </a>
                                            <?php } ?>
                                        </div>
                                        <div class="id_prov_error text-danger"></div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Nama Kegiatan <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control"value="<?php echo isset($data->nama_kegiatan)?$data->nama_kegiatan:''; ?>" required>
                                        <div class="link_nama_kegiatan_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link kurikulum <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_kurikulum" id="link_kurikulum" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_kurikulum)?$data->link_kurikulum:''; ?>" required>
                                        <div class="link_kurikulum_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link perangkat penilaian peserta PKP <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_perangkat_penilaian" id="link_perangkat_penilaian" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_perangkat_penilaian)?$data->link_perangkat_penilaian:''; ?>" required>
                                        <div class="link_perangkat_penilaian_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link sarana <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_sarana" id="link_sarana" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_sarana)?$data->link_sarana:''; ?>" required>
                                        <div class="link_sarana_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Jadwal penyelenggaraan PKP <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="date" name="jadwal_penyelenggaraan" id="jadwal_penyelenggaraan" class="form-control" value="<?php echo isset($data->jadwal_penyelenggaraan)?$data->jadwal_penyelenggaraan:''; ?>" required>
                                        <div class="jadwal_penyelenggaraan text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link surat pernyataan sesuai lampiran vi perbpom 4 th 2024 <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_surat_pernyataan" id="link_surat_pernyataan" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_surat_pernyataan)?$data->link_surat_pernyataan:''; ?>" required>
                                        <div class="link_surat_pernyataan_error text-danger"></div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <br>
                                    <div class="form-group">
                                        <label class="text-label">Tenaga Pengajar <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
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
                                </div>

                            </div>


                            

                            <?php if($this->uri->segment(3)=='perbaikan'){ ?>
                            <div class="form-group" style="margin-top:20px">
                                <button type="submit" name="perbaikan" class="btn btn-primary float-right">Perbaiki</button>
                            </div>
                            <?php }else{ ?>
                            <div class="form-group" style="margin-top:20px">
                                <button type="submit" class="btn btn-primary float-right">Submit</button>
                            </div>
                            <?php } ?>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript">

$('#checkAll').click(function () {    
     $('input:checkbox').prop('checked', this.checked);    
 });

function pengajarData(){

    var id_penyelenggara_pkp = $('#id_penyelenggara_pkp').val();

    $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>backend/pelatihan-pkp/load-pengajar/<?php echo isset($data->id)?encrypt_decrypt('encrypt', $data->id):encrypt_decrypt('encrypt', 0); ?>",
        contentType: "application/json; charset=utf-8",
        data: JSON.stringify({
            id_penyelenggara_pkp: id_penyelenggara_pkp,
        }),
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
pengajarData()

function isNumber(evt) {

    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    if (evt.which == 32){
        return false;
    }
    return true;

}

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