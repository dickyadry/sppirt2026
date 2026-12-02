
<main id="main">
    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">

        <ol>
          <li><a href="index.html">Home</a></li>
          <li>Penyelenggara PKP</li>
        </ol>
        <h2>Penyelenggara PKP</h2>

      </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Galeri Section ======= -->
      <section id="portfolio" class="portfolio blog">
        <div class="container">
          <div class="row">
            <div class="col-12 card">
              <div class="card-body">
                  <div class="row no-gutters">
                    <div class="col-lg-12 col-md-12">
                        <form class="form-pengajuan-irtp" id="form-pengajuan-irtp" action="<?php echo base_url(); ?>save-penyelenggara-pkp" method="POST" onsubmit="return validateForm()">

                     
                          <input type="hidden" id="csrf_token" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" />

                          <div style="text-align:center;">
                            <p><h3>Form Registrasi Penyelenggara PKP</h3></p>
                          </div>
                          <br>
                          <br>
                            <div class="row">
                              <div class="col-lg-12">
                                <div class="form-group">
                                  <label class="text-label">Nama Penyelenggara<font color="red"><sup> *</sup></font></label>
                                  <input type="text" class="form-control" id="nama_penyelenggara" name="nama_penyelenggara" placeholder="" required>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Nama PIC<font color="red"><sup> *</sup></font></label>
                                  <input type="text" class="form-control" id="nama_pic" name="nama_pic" placeholder="" required>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">No Whatsapp<font color="red"><sup> *</sup></font></label>
                                  <input type="text" onkeypress="return isNumber(event)" name="no_whatsapp" id="no_whatsapp" class="form-control" placeholder="Contoh: 08123456789" maxlength="13" minlength="9">
                                  <div class="no_whatsapp_error text-danger"></div>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="label">Email <font color="red" class="label-keterangan"><i><sup>*</sup>Email akan digunakan sebagai username</i></font></label>
                                  <input type="email" name="email" id="email" class="form-control" nama="Email">
                                  <div class="email_error text-danger"></div>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Pimpinan Instansi<font color="red"><sup> *</sup></font></label>
                                  <input type="text" class="form-control" id="pimpinan_instansi" name="pimpinan_instansi" placeholder="" required>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Status Hukum Badan Usaha<font color="red"><sup> *</sup></font></label>
                                  <input type="text" class="form-control" id="status_hukum" name="status_hukum" placeholder="" required>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Apakah sudah memiliki sertifikat akreditasi?<font color="red"><sup> *</sup></font></label>
                                  <select class="form-control" name="is_sertifikat_akreditasi" id="is_sertifikat_akreditasi" onchange="selectSertifiaktAkreditasi()">
                                    <option value=""> -- Pilih --</option>
                                    <option value="1">YA</option>
                                    <option value="0">TIDAK</option>
                                  </select>
                                </div>
                              </div>
                            </div>

                            <div class="row" id="form_sertifikat"></div>

                            <div class="row">
                              <div class="col-lg-12">
                                <div class="form-group">
                                  <label class="text-label">Apakah memiliki pengalaman dalam menyelenggarakan pelatihan terkait keamanan pangan?<font color="red"><sup> *</sup></font></label>
                                  <select class="form-control" name="is_pelatihan" id="is_pelatihan" onchange="selectMemilikiPengalaman()">
                                    <option value=""> -- Pilih --</option>
                                    <option value="1">YA</option>
                                    <option value="0">TIDAK</option>
                                  </select>
                                </div>
                              </div>
                            </div>

                            <div id="form_pelatihan"></div> 

                            <div>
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
                                          <label class="text-label">Pendidikan Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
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
                            </div> 

                            <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; margin-top:30px; padding-bottom: 10px;"><b>Alamat Penyelenggara</b></div>

                            <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Provinsi <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                  <select name="id_prov" id="id_prov" class="form-control" nama="Provinsi" required>
                                    <option value="">Pilih...</option>
                                    <?php foreach ($provinsi as $prov) : ?>
                                      <option value="<?= $prov->id_prov ?>"><?= $prov->nama_prov ?></option>
                                    <?php endforeach ?>
                                  </select>
                                  <div class="id_prov_error text-danger"></div>
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="text-label">Kab/Kota <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                  <div id="show-kab-kota">
                                    <select name="id_kota" id="id_kota" class="form-control" nama="Kab/Kota" onchange="selectKota()" required>
                                      <option value="">Pilih...</option>
                                    </select>
                                  </div>
                                  <div class="id_kota_error text-danger"></div>
                                </div>
                              </div>
                              <div class="col-lg-12">
                                <div class="row">
                                  <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="label">Kecamatan <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                        <select name="id_kecamatan" class="form-control form-isian" id="id_kecamatan" onchange="selectKecamatan()" required>
                                            <option value="">Pilih ...</option>
                                        </select>
                                    </div>
                                  </div>
                                  <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="label">Desa <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                        <select name="id_desa" class="form-control form-isian" id="id_desa" required>
                                            <option value="">Pilih ...</option>
                                        </select>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-12">
                                <div class="form-group">
                                  <label class="label">Alamat <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                                  <textarea  name="alamat" id="alamat" class="form-control" required></textarea>
                                  <div class="email_error text-danger"></div>
                                </div>
                              </div>
                              
                              
                            </div>
                            
                            <div class="form-group" style="margin-top:20px">
                              <button  type="submit" class="btn btn-primary float-right">Submit</button>
                            </div>
                          
                        </form>
                    </div>
                  </div>
              </div>
            </div>
          </div>

          <script type="text/javascript">

            function validateForm(){

              // var name =  document.getElementsByName("name")[0].value;
              // if(name=="" || name==" "){

              //     Swal({
              //         type: 'error',
              //         title: 'Oops...',
              //         text: "The form cannot be empty",
              //     });
              //     return false;
              // }

            return true;

          }

            $("#form-pengajuan-irtp").submit(function(e) {

              e.preventDefault(); // avoid to execute the actual submit of the form.

              var form = $(this);
              var actionUrl = form.attr('action');
              
              $.ajax({
                  type: "POST",
                  url: actionUrl,
                  data: form.serialize(), // serializes the form's elements.
                  dataType: 'json',
                  success: function(response){

                    if(response.status=='error'){

                      $('#csrf_token').val(response.csrf_token);

                      swal({
                        type: 'error',
                        title: 'Oops...',
                        text: response.message,
                      });

                    }else{

                      swal({
                        type: 'success',
                        title: 'Success',
                        text: response.message,
                      }).then((result) => {
                          window.location.href = "<?php echo base_url(); ?>tracking-status?noreg="+response.data;
                      });
                      
                    }

                  }
              });
              
          });


            $('#id_prov').change(function() {
              var id_prov = $(this).val();
              $.ajax({
                url: `${base_url}backend/General/getKabKota/${id_prov}`,
                dataType: 'json',
                success: function(response) {
                  var data = response.data;
                  var html = `
                  <option value="">Pilih...</option>`;
                  for (var i = 0; i < data.length; i++) {
                    html += `
                    <option value="${data[i].id_kota}">${data[i].nama_kota}</option>
                  `
                  }
                  $('#id_kota > *').remove();
                  $('#id_kota').html(html);
                }
              })
            })

            function selectKota() {
                var id_kab_kota = $('#id_kota').val();
                var id_kecamatan = $('#id_kecamatan').val();

                $.ajax({
                    type: "GET",
                    url: "<?php echo base_url(); ?>load-kecamatan?id_kab_kota="+id_kab_kota+"&id_kecamatan="+id_kecamatan,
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

                // form_pelatihan = `
                //       <div style="border-bottom: 1px solid #ccc; margin-bottom: 20px; margin-top:30px; padding-bottom: 10px;">
                //         <b>Detail data tenaga pengajar</b>
                //         <button type="button" class="float-right" style="color:#0069D9; font-weight: bold; border:none; background:none;" onclick="addPengajar()" >+ Add Pengajar</button>
                //       </div>

                //       <div style="padding:12px;" id="list-tenaga-pengajar">

                //         <div class="row box-tenaga-pengajar" style="border: 1px solid #ccc; padding:20px 0; border-radius: 20px; position: relative;  margin-bottom:10px" id="form-tenaga-pengajar-0">

                //             <button type="button" style="position: absolute; right:-10px; top:-10px; border:1px solid #ccc; border-radius:30px; padding: 0 7px 0px 7px; color:#fff" class="bg-danger" onclick="removePengajar(0)">X</button>

                //             <div class="col-lg-6">
                //               <div class="form-group">
                //                 <label class="text-label">nama Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                //                 <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar[]" placeholder="" required>
                //                 <div class="nama_pengajar_error text-danger"></div>
                //               </div>
                //             </div>
                //             <div class="col-lg-6">
                //               <div class="form-group">
                //                 <label class="text-label">Pendidikan Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup>Sesuaikan dengan lokasi usaha</i></font></label>
                //                 <input type="text" class="form-control" id="pendidikan_pengajar" name="pendidikan_pengajar[]" placeholder="" required>
                //                 <div class="pendidikan_pengajar_error text-danger"></div>
                //               </div>
                //             </div>
                //             <div class="col-lg-12">
                //               <div class="form-group">
                //                 <label class="text-label">Link ijazah pengajar<font color="red"><sup> *</sup></font></label>
                //                   <input type="text" name="link_ijazah[]" id="link_ijazah" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                //                 <div class="link_ijazah_error text-danger"></div>
                //               </div>
                //             </div>
                //             <div class="col-lg-12">
                //               <div class="form-group">
                //                 <label class="text-label">Link sertifikat kelulusan pelatihan Penyuluh keamanan pangan berbasis kompetensi<font color="red"><sup> *</sup></font></label>
                //                   <input type="text" name="link_sertifikat[]" id="link_sertifikat" class="form-control" placeholder="https://drive.google.com/drive/folders/12345" value="" onkeyup="return isUrl(event)">
                //                 <div class="link_sertifikat_error text-danger"></div>
                //               </div>
                //             </div>
                //         </div>
                //       </div>
                // `;
                $('#form_pelatihan').html(form_pelatihan);

              }else{

                $('#form_pelatihan').html(form_pelatihan);

              }

            }

            function addPengajar() {

              total = document.querySelectorAll('.box-tenaga-pengajar').length;

              var html = $(`

                  <div class="row box-tenaga-pengajar" style="border: 1px solid #ccc; padding:20px 0; border-radius: 20px; position: relative; margin-bottom:10px" id="form-tenaga-pengajar-`+total+`"">

                      <button type="button" style="position: absolute; right:-10px; top:-10px; border:1px solid #ccc; border-radius:30px; padding: 0 7px 0px 7px; color:#fff" class="bg-danger" onclick="removePengajar(`+total+`)">X</button>

                      <div class="col-lg-6">
                        <div class="form-group">
                          <label class="text-label">Nama Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
                          <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar[]" placeholder="" required>
                          <div class="nama_pengajar_error text-danger"></div>
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label class="text-label">Pendidikan Pengajar <font color="red" class="label-keterangan"><i><sup>*</sup></i></font></label>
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
        </div>
      </section>
      <!-- End Galeri Section -->

  </main><!-- End #main -->
  <script src="<?= base_url('assets/backend/public/') ?>vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
  <script type="text/javascript">
    
  </script>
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