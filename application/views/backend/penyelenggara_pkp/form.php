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

                        <?php $action = isset($data->id)?base_url().'backend/penyelenggara-pkp/update/'.encrypt_decrypt('encrypt', $data->id):base_url().'backend/penyelenggara-pkp/save'; ?>
                        <form class="form-pengajuan-irtp" action="<?php echo $action; ?>?redirect=<?php echo $redirect; ?>" method="POST" onsubmit="return validateForm()">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Nama Penyelenggara <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="nama_penyelenggara" name="nama_penyelenggara" placeholder="" required value="<?php echo isset($data->nama_penyelenggara)?$data->nama_penyelenggara:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Nama PIC <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="nama_pic" name="nama_pic" placeholder="" required value="<?php echo isset($data->nama_pic)?$data->nama_pic:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">No Whatsapp <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" onkeypress="return isNumber(event)" name="no_whatsapp" id="no_whatsapp" class="form-control" placeholder="Contoh: 08123456789" maxlength="13" minlength="9" value="<?php echo isset($data->no_whatsapp)?$data->no_whatsapp:''; ?>">
                                        <div class="no_whatsapp_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Email <font color="red">
                                                <sup> * </sup><i>Pastikan email aktif dan valid</i>
                                            </font>
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control" nama="Email" value="<?php echo isset($data->email)?$data->email:''; ?>" disabled>
                                        <div class="email_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Pimpinan Instansi <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="pimpinan_instansi" name="pimpinan_instansi" placeholder="" required value="<?php echo isset($data->pimpinan_instansi)?$data->pimpinan_instansi:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Status Hukum Badan Usaha <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="status_hukum" name="status_hukum" placeholder="" required value="<?php echo isset($data->status_hukum)?$data->status_hukum:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Apakah sudah memiliki sertifikat akreditasi? <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <select class="form-control" name="is_sertifikat_akreditasi" id="is_sertifikat_akreditasi" onchange="selectSertifiaktAkreditasi()">
                                            <option value=""> -- Pilih --</option>
                                            <option value="1" <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==1){ ?> selected <?php } ?>>YA</option>
                                            <option value="0" <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==0){ ?> selected <?php } ?>>TIDAK</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="form_sertifikat">
                                 
                                <?php if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==1){ ?>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link Sertifikat akreditasi <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="sertifikat_akreditasi" id="sertifikat_akreditasi" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)" value="<?php echo isset($data->sertifikat_akreditasi)?$data->sertifikat_akreditasi:''; ?>">
                                        <div class="sertifikat_akreditasi text-danger"></div>
                                    </div>
                                </div>
                                <?php }else if(isset($data->is_sertifikat_akreditasi) && $data->is_sertifikat_akreditasi==0){ ?>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Nama Lembaga Penjamin Mutu <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="nama_lembaga_penjaminan_mutu" name="nama_lembaga_penjaminan_mutu" placeholder="" required value="<?php echo isset($data->nama_lembaga_penjaminan_mutu)?$data->nama_lembaga_penjaminan_mutu:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Akretitasi Lembaga Penjamin Mutu <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="akreditasi_lembaga_penjaminan_mutu" name="akreditasi_lembaga_penjaminan_mutu" placeholder="" required value="<?php echo isset($data->akreditasi_lembaga_penjaminan_mutu)?$data->akreditasi_lembaga_penjaminan_mutu:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Kontak Lembaga Penjamin Mutu <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" class="form-control" id="kontak_lembaga_penjaminan_mutu" name="kontak_lembaga_penjaminan_mutu" placeholder="" required value="<?php echo isset($data->kontak_lembaga_penjaminan_mutu)?$data->kontak_lembaga_penjaminan_mutu:''; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link Portofolio Lembaga Penjamin Mutu <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_portofolio_lembaga_penjaminan_mutu" id="link_portofolio_lembaga_penjaminan_mutu" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_portofolio_lembaga_penjaminan_mutu)?$data->link_portofolio_lembaga_penjaminan_mutu:''; ?>">
                                    </div>
                                </div>
                                <?php } ?> 

                            </div>

                            
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Apakah memiliki pengalaman dalam menyelenggarakan pelatihan terkait keamanan pangan? <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <select class="form-control" name="is_pelatihan" id="is_pelatihan" onchange="selectMemilikiPengalaman()">
                                            <option value=""> -- Pilih --</option>
                                            <option value="1" <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==1){ ?> selected <?php } ?>>YA</option>
                                            <option value="0" <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==0){ ?> selected <?php } ?>>TIDAK</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="form_pelatihan">
                                
                                <?php if(isset($data->is_pelatihan) && $data->is_pelatihan==1){ ?>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-label">Link portfolio pelatihan keamanan pangan<font color="red"><sup> *</sup></font></label>
                                                <input type="text" name="dokumen_portofolio" id="dokumen_portofolio" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                            <div class="dokumen_portofolio text-danger"></div>
                                        </div>
                                    </div>
                                </div>

                                <?php } ?>
                                
                            </div>

                            <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; margin-top:30px; padding-bottom: 10px;">
                                <b>Alamat Penyelenggara</b>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Provinsi <font color="red" class="label-keterangan">
                                                <i>
                                                    <sup>*</sup></i>
                                            </font>
                                        </label>
                                        <select name="id_prov" class="form-control" id="id_provinsi" onchange="selectProvinsi()">
                                            <option value="">Pilih ...</option>
                                            <?php foreach ($provinsi as $key => $value) { ?>
                                                <option value="<?php echo $value->id_prov; ?>" <?php if(isset($data->id_prov) && $data->id_prov==$value->id_prov){ ?> selected <?php } ?>><?php echo $value->nama_prov; ?></option>
                                            <?php } ?>
                                        </select>
                                        <div class="id_prov_error text-danger"></div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-label">Kab/Kota <font color="red" class="label-keterangan">
                                                <i>
                                                    <sup>*</sup></i>
                                            </font>
                                        </label>
                                        <div id="show-kab-kota">
                                            <select name="id_kota" id="id_kota" class="form-control" nama="Kab/Kota" onchange="selectKota()">
                                                <option value="">Pilih...</option>
                                                <?php if(isset($data->id_kota)){ ?>
                                                    <option value="<?php echo $data->id_kota; ?>"  selected ><?php echo $data->nama_kota; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="id_kota_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label class="text-label">Kecamatan <font color="red" class="label-keterangan">
                                                        <i>
                                                            <sup>*</sup></i>
                                                    </font>
                                                </label>
                                                <select name="id_kecamatan" class="form-control form-isian" id="id_kecamatan" onchange="selectKecamatan()">
                                                    <option value="">Pilih ...</option>
                                                    <?php if(isset($data->id_kecamatan)){ ?>
                                                        <option value="<?php echo $data->id_kecamatan; ?>"  selected ><?php echo $data->nama_kecamatan; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label class="text-label">Desa <font color="red" class="label-keterangan">
                                                        <i>
                                                            <sup>*</sup></i>
                                                    </font>
                                                </label>
                                                <select name="id_desa" class="form-control form-isian" id="id_desa">
                                                    <option value="">Pilih ...</option>
                                                    <?php if(isset($data->id_desa)){ ?>
                                                        <option value="<?php echo $data->id_desa; ?>"  selected ><?php echo $data->nama_desa; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Alamat <font color="red" class="label-keterangan">
                                                <i>
                                                    <sup>*</sup></i>
                                            </font>
                                        </label>
                                        <textarea name="alamat" id="alamat" class="form-control"><?php echo isset($data->alamat)?$data->alamat:''; ?></textarea>
                                        <div class="email_error text-danger"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; margin-top:30px; padding-bottom: 10px;">
                                <b>Data Dukung</b>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link kurikulum <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_kurikulum" id="link_kurikulum" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_kurikulum)?$data->link_kurikulum:''; ?>">
                                        <div class="link_kurikulum_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link perangkat penilaian peserta PKP <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_perangkat_penilaian" id="link_perangkat_penilaian" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_perangkat_penilaian)?$data->link_perangkat_penilaian:''; ?>">
                                        <div class="link_perangkat_penilaian_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link sarana <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_sarana" id="link_sarana" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_sarana)?$data->link_sarana:''; ?>">
                                        <div class="link_sarana_error text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Jadwal penyelenggaraan PKP <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="date" name="jadwal_penyelenggaraan" id="jadwal_penyelenggaraan" class="form-control" value="<?php echo isset($data->jadwal_penyelenggaraan)?$data->jadwal_penyelenggaraan:''; ?>">
                                        <div class="jadwal_penyelenggaraan text-danger"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-label">Link surat pernyataan sesuai lampiran vi perbpom 4 th 2024 <font color="red">
                                                <sup> *</sup>
                                            </font>
                                        </label>
                                        <input type="text" name="link_surat_pernyataan" id="link_surat_pernyataan" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" onkeyup="return isUrl(event)" value="<?php echo isset($data->link_surat_pernyataan)?$data->link_surat_pernyataan:''; ?>">
                                        <div class="link_surat_pernyataan_error text-danger"></div>
                                    </div>
                                </div>
                            </div> -->
                            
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

            function selectProvinsi(){

                var id_provinsi = $('#id_provinsi').val();
                var id_kab_kota = $('#id_kab_kota').val();

                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url();?>load-kab-kota",
                    data: JSON.stringify({ id_provinsi:id_provinsi, id_kab_kota:id_kab_kota}),
                    contentType: "application/json; charset=utf-8",
                    dataType: 'json',
                    success: function(res) {
                        $('#id_kota').html(res.data)
                    }

                })

            }

            function selectKota() {
                var id_kab_kota = $('#id_kota').val();
                var id_kecamatan = $('#id_kecamatan').val();

                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>load-kecamatan",
                    data: JSON.stringify({
                        id_kab_kota: id_kab_kota,
                        id_kecamatan: id_kecamatan
                    }),
                    contentType: "application/json; charset=utf-8",
                    dataType: 'json',
                    success: function(res) {
                        $('#id_kecamatan').html(res.data)
                    }

                })

            }

            function selectKecamatan() {

                var id_kecamatan = $('#id_kecamatan').val();
                var id_desa = $('#id_desa').val();

                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url(); ?>load-desa",
                    data: JSON.stringify({
                        id_kecamatan: id_kecamatan,
                        id_desa: id_desa
                    }),
                    contentType: "application/json; charset=utf-8",
                    dataType: 'json',
                    success: function(res) {
                        $('#id_desa').html(res.data)
                    }

                })

            }

            function selectSertifiaktAkreditasi(){

              var form_sertifikat = '';
              var is_sertifikat_akreditasi = $('#is_sertifikat_akreditasi').val();

              if(is_sertifikat_akreditasi==1){

                form_sertifikat = `<div class="col-lg-12">
                                    <div class="form-group">
                                      <label class="text-label">Link Sertifikat akreditasi<font color="red"><sup> *</sup></font></label>
                                        <input type="text" name="sertifikat_akreditasi" id="sertifikat_akreditasi" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                      <div class="sertifikat_akreditasi text-danger"></div>
                                    </div>
                                  </div>`
                $('#form_sertifikat').html(form_sertifikat);

              }else if(is_sertifikat_akreditasi==0){

                form_sertifikat = `<div class="col-lg-12">
                                      <div class="form-group">
                                        <label class="text-label">Nama Lembaga Penjamin Mutu<font color="red"><sup> *</sup></font></label>
                                        <input type="text" class="form-control" id="nama_lembaga_penjaminan_mutu" name="nama_lembaga_penjaminan_mutu" placeholder="" required>
                                      </div>
                                    </div>
                                    <div class="col-lg-6">
                                      <div class="form-group">
                                        <label class="text-label">Akretitasi Lembaga Penjamin Mutu<font color="red"><sup> *</sup></font></label>
                                        <input type="text" class="form-control" id="akreditasi_lembaga_penjaminan_mutu" name="akreditasi_lembaga_penjaminan_mutu" placeholder="" required>
                                      </div>
                                    </div>
                                    <div class="col-lg-6">
                                      <div class="form-group">
                                        <label class="text-label">Kontak Lembaga Penjamin Mutu<font color="red"><sup> *</sup></font></label>
                                        <input type="text" class="form-control" id="kontak_lembaga_penjaminan_mutu" name="kontak_lembaga_penjaminan_mutu" placeholder="" required>
                                      </div>
                                    </div>
                                    <div class="col-lg-12">
                                      <div class="form-group">
                                        <label class="text-label">Link Portofolio Lembaga Penjamin Mutu<font color="red"><sup> *</sup></font></label>
                                         <input type="text" name="link_portofolio_lembaga_penjaminan_mutu" id="link_portofolio_lembaga_penjaminan_mutu" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                      </div>
                                    </div>`
                $('#form_sertifikat').html(form_sertifikat);

              }else{

                $('#form_sertifikat').html(form_sertifikat);

              }


            }

            function selectMemilikiPengalaman(){

              var form_pelatihan = '';
              var is_pelatihan = $('#is_pelatihan').val();

              if(is_pelatihan==1){

                form_pelatihan = `<div class="row"><div class="col-lg-12">
                                    <div class="form-group">
                                      <label class="text-label">Link portfolio pelatihan keamanan pangan<font color="red"><sup> *</sup></font></label>
                                        <input type="text" name="dokumen_portofolio" id="dokumen_portofolio" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                      <div class="dokumen_portofolio text-danger"></div>
                                    </div>
                                  </div></div>`
                $('#form_pelatihan').html(form_pelatihan);

              }else if(is_pelatihan==0){

                form_pelatihan = `
                      <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; margin-top:30px; padding-bottom: 10px;">
                        <b>Detail data tenaga pengajar</b>
                        <button type="button" class="float-right" style="color:#0069D9; font-weight: bold; border:none; background:none;" onclick="addPengajar()" >+ Add Pengajar</button>
                      </div>

                      <div style="padding:12px;" id="list-tenaga-pengajar">

                        <div class="row box-tenaga-pengajar" style="border: 1px solid #ccc; padding:20px 0; border-radius: 20px; position: relative;  margin-bottom:10px" id="form-tenaga-pengajar-0">

                            <button type="button" style="position: absolute; right:-10px; top:-10px; border:1px solid #ccc; border-radius:30px; padding: 0 7px 0px 7px; color:#fff" class="bg-danger" onclick="removePengajar(0)">X</button>

                            <div class="col-lg-6">
                              <div class="form-group">
                                <label class="text-label">Nama Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar[]" placeholder="" required>
                                <div class="nama_pengajar_error text-danger"></div>
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label class="text-label">Pendidikan Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
                                <input type="text" class="form-control" id="pendidikan_pengajar" name="pendidikan_pengajar[]" placeholder="" required>
                                <div class="pendidikan_pengajar_error text-danger"></div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label class="text-label">Link ijazah pengajar<font color="red"><sup> *</sup></font></label>
                                  <input type="text" name="link_ijazah[]" id="link_ijazah" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                <div class="link_ijazah_error text-danger"></div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="form-group">
                                <label class="text-label">Link sertifikat kelulusan pelatihan Penyuluh keamanan pangan berbasis kompetensi<font color="red"><sup> *</sup></font></label>
                                  <input type="text" name="link_sertifikat[]" id="link_sertifikat" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                                <div class="link_sertifikat_error text-danger"></div>
                              </div>
                            </div>
                        </div>
                      </div>
                `;
                // $('#form_pelatihan').html(form_pelatihan);
                $('#form_pelatihan').html('');

              }else{

                $('#form_pelatihan').html(form_pelatihan);

              }

            }

            function addPengajar() {

              total = document.querySelectorAll('.box-tenaga-pengajar').length;

              var html = $(`

                  <div class="row box-tenaga-pengajar" style="border: 1px solid #ccc; padding:20px 0; border-radius: 20px; position: relative; margin-bottom:10px" id="form-tenaga-pengajar-`+total+`"">

                      <button type="button" style="position: absolute; right:-10px; top:-10px; border:1px solid #ccc; border-radius:30px; padding: 0 7px 0px 7px; color:#fff;" class="bg-danger" onclick="removePengajar(`+total+`)">X</button>

                      <div class="col-lg-6">
                        <div class="form-group">
                          <label class="text-label">nama Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                          <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar[]" placeholder="" required>
                          <div class="nama_pengajar_error text-danger"></div>
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label class="text-label">Pendidikan Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
                          <input type="text" class="form-control" id="pendidikan_pengajar" name="pendidikan_pengajar[]" placeholder="" required>
                          <div class="pendidikan_pengajar_error text-danger"></div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="form-group">
                          <label class="text-label">Link ijazah pengajar<font color="red"><sup> *</sup></font></label>
                            <input type="text" name="link_ijazah[]" id="link_ijazah" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                          <div class="link_ijazah_error text-danger"></div>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="form-group">
                          <label class="text-label">Link sertifikat kelulusan pelatihan Penyuluh keamanan pangan berbasis kompetensi<font color="red"><sup> *</sup></font></label>
                            <input type="text" name="link_sertifikat[]" id="link_sertifikat" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                          <div class="link_sertifikat_error text-danger"></div>
                        </div>
                      </div>
                  </div>

              `);
              $('#list-tenaga-pengajar').append(html);

            }

            function removePengajar(id) {

              $('#form-tenaga-pengajar-'+id).remove();

            }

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