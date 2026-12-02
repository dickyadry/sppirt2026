<style>
* { border:0; margin:0; padding:0; }
		p { position:absolute; top:3px; right:28px; color:#555; font:bold 13px/1 sans-serif;}
	/* these styles are for the demo, but are not required for the plugin */
	.zoom {
		display:inline-block;
		position: relative;
	}
	
	/* magnifying glass icon */
	.zoom:after {
		content:'';
		display:block; 
		width:33px; 
		height:33px; 
		position:absolute; 
		top:0;
		right:0;
		background:url(icon.png);
	}

	.zoom img {
		display: block;
	}

	.zoom img::selection { background-color: transparent; }

	#ex2 img:hover { cursor: url(grab.cur), default; }
	#ex2 img:active { cursor: url(grabbed.cur), default; }
</style>

<div class="row">
	<div class="col-12 card">
		<div class="card-body">
			<h4>No  <?= $data['no_sppirt'] ?></h4>
			<hr>
			<!-- <hr> -->
			<form id="form-verifikasi">
				<h4><b>Data Label</b></h4>
				<div class="row text-dark">
					<div class="col-lg-6 col-sm-12">
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Nama Produk</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['nama_produk'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Berat Bersih/Isi Bersih</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['isi_bersih'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Tanggal dan Kode Produksi</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['kode_produksi'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Informasi Nilai Gizi</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['informasi_nilai_gizi'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Nama Produsen</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['nama_produsen'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Alamat Produsen</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['alamat_produsen'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
					</div>
					<div class="col-lg-6 col-sm-12">
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Komposisi</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['ket_komposisi'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Halal</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['halal'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Keterangan Kadaluarsa</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['ket_kadaluarsa'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Asal Usul Bahan Tertentu</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['asal_usul'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
						<div class="row">
						    <label for="nama" class="col-sm-10 col-form-label"><b>Keterangan Lainnya</b></label>
						    <div class="col-sm-2">
						    	<p class="mt-1"><?= $label['kel_lainnya'] == 1 ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>' ?></p>
						    </div>
						</div>
					</div>
				</div>
				<br>
				<div class="row text-dark">
					<div class="col-lg-4">
						<div class="form-group">
						    <label for="nama" class="form-label"><b>Rancangan Label</b></label>
						    <br>
						    <span class='zoom' id='ex4'>
						    	<img id="img_preview" src="<?= base_url('uploads/labelproduk/').$data['upload_rancangan'] ?>" width="250px" height="300px">
							</span>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="form-group">
						    <label for="nama" class="form-label"><b>Rekomendasi Label</b></label>
						    <br>
					    	<span id="no_recommendation" <?= $data['rekomendasi_label'] == '' ? '' : 'hidden' ?>>Tidak Ada Rekomendasi Label</span>

						    <span class='zoom' id='ex1' <?= $data['rekomendasi_label'] == '' ? 'hidden' : '' ?>>
						    	<img id="img_preview_rekomendasi" src="<?= base_url('uploads/labelproduk/').$data['rekomendasi_label'] ?>" width="250px" height="300px">
							</span>
							<br>
							<div class="btn-group" <?= $data['rekomendasi_label'] == '' ? 'hidden' : '' ?>>
								<a href="<?= base_url('uploads/labelproduk/').$data['rekomendasi_label'] ?>" target="_blank">
			                      <button type="button" class="btn btn-primary" data-toggle="tooltip" title="Lihat Foto Dalam Ukuran Asli"><span>Lihat Foto Dalam Ukuran Asli</span></button>
			                    </a>
				            </div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="col-lg-12">
							<div class="form-group">
							    <label for="nama" class="form-label"><b>Catatan Perbaikan Label</b></label>
							    <br>
	                            <?php echo isset($data['catatan_perbaikan_label'])?$data['catatan_perbaikan_label']:''; ?>
						    	<br>
						    	<span class="text-danger" id="catatan_perbaikan_label"></span>
							</div>
						</div>
					</div>
				</div>
				<hr>
				<h4><b>Verifikasi Data Label</b></h4>
				<input type="hidden" name="jenis" value="<?= $this->uri->segment(3) ?>">
				<table class="text-dark table" style="width: 100%;">
					<tbody>
						<tr>
							<td style="width:90%" class="text-left">1. Apakah nama pangan yang tertulis di label sesuai dengan yang dipilih pada pengisian data pangan?</td>
							<td style="width:10%" class="text-right">

								<?= $data['status_nama_produk'] == '1' ? "YA" : "" ?>
								<?= $data['status_nama_produk'] == '0' ? "TIDAK" : "" ?>
								
						</tr>
						<tr <?= $data['status_nama_produk'] == '0' ? "" : "hidden" ?> id="show_saran_nama_produk">
							<td colspan="2">
								<?= $data['saran_nama_produk'] ?>
					    	<span class="text-danger" id="saran_nama_produk_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">2. Apakah komposisi yang tercantum pada label sudah menuliskan semua bahan baku yang digunakan?</td>
							<td class="text-right">

								<?= $data['status_komposisi'] == '1' ? "YA" : "" ?>
								<?= $data['status_komposisi'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_komposisi'] == '0' ? "" : "hidden" ?> id="show_saran_komposisi">
							<td colspan="2">
								<?= $data['saran_komposisi'] ?>
					    	<span class="text-danger" id="saran_komposisi_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">3. Apakah jenis satuan yang dipilih oleh pelaku usaha sesuai dengan produknya?</td>
							<td class="text-right">

								<?= $data['status_berat_bersih'] == '1' ? "YA" : "" ?>
								<?= $data['status_berat_bersih'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_berat_bersih'] == '0' ? "" : "hidden" ?> id="show_saran_berat_bersih">
							<td colspan="2">
								<?= $data['saran_berat_bersih'] ?>
					    	<span class="text-danger" id="saran_berat_bersih_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">4. Apakah pada desain label pangan sudah mencantumkan Nama dan alamat produsen?</td>
							<td class="text-right">

								<?= $data['status_nama_alamat'] == '1' ? "YA" : "" ?>
								<?= $data['status_nama_alamat'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_nama_alamat'] == '0' ? "" : "hidden" ?> id="show_saran_nama_alamat">
							<td colspan="2">
								<?= $data['saran_nama_alamat'] ?>
					    	<span class="text-danger" id="saran_nama_alamat_error"></span>
							</td>
						</tr>
						<tr <?= $data['halal'] == '0' ? "hidden" : "" ?>>
							<td class="text-left">
								5. Apakah pelaku usaha memiliki sertifikat halal?
								<br>
								<span style="color: red;">Note : Cek sertifikat yang dimiliki pelaku usaha jika logo halal tercantum pada label</span>
							</td>
							<td class="text-right">

								<?= $data['status_halal'] == '1' ? "YA" : "" ?>
								<?= $data['status_halal'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_halal'] == '0' ? "" : "hidden" ?> id="show_saran_halal">
							<td colspan="2">
								<?= $data['saran_halal'] ?>
					    	<span class="text-danger" id="saran_halal_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">6. Apakah pelaku usaha sudah mencantumkan tanggal dan kode produksi pada rancangan label yang dikirim?</td>
							<td class="text-right">

								<?= $data['status_tgl_kode_produksi'] == '1' ? "YA" : "" ?>
								<?= $data['status_tgl_kode_produksi'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_tgl_kode_produksi'] == '0' ? "" : "hidden" ?> id="show_saran_tgl_kode_produksi">
							<td colspan="2">
								<?= $data['saran_tgl_kode_produksi'] ?>
					    	<span class="text-danger" id="saran_tgl_kode_produksi_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">7. Apakah terdapat keterangan kedaluarsa pada rancangan label yang dikirimkan pelaku usaha ?</td>
							<td class="text-right">

								<?= $data['status_keterangan_kadaluarsa'] == '1' ? "YA" : "" ?>
								<?= $data['status_keterangan_kadaluarsa'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_keterangan_kadaluarsa'] == '0' ? "" : "hidden" ?> id="show_saran_keterangan_kadaluarsa">
							<td colspan="2">
								<?= $data['saran_keterangan_kadaluarsa'] ?>
					    	<span class="text-danger" id="saran_keterangan_kadaluarsa_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">
								8. Jika pangan terdapat bahan baku yang mengandung babi atau bersumber dari babi apakah sudah terdapat tanda peringatan pada rancangan labelnya?
								<br>
								<span style="color: red;">Note : Perhatikan komposisi. Apakah terdapat bahan-bahan yang mungkin berasal dari sumber yang tidak biasa misalnya gelatin dan lemak</span>
							</td>
							<td class="text-right">

								<?= $data['status_asal_usul_bahan'] == '1' ? "YA" : "" ?>
								<?= $data['status_asal_usul_bahan'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr>
							<td colspan="2">
								<?= $data['catatan_asal_usul_bahan'] ?>
					    	<span class="text-danger" id="asal_usul_bahan_error"></span>
							</td>
						</tr>
						<tr <?= $data['status_asal_usul_bahan'] == '0' ? "" : "hidden" ?> id="show_saran_asal_usul_bahan">
							<td colspan="2">
								<textarea placeholder="Saran Asal Usul Bahan" class="form-control" id="saran_asal_usul_bahan" name="saran_asal_usul_bahan"><?= $data['saran_asal_usul_bahan'] ?></textarea>
					    	<span class="text-danger" id="asal_usul_bahan_error"></span>
							</td>
						</tr>
						
						<tr>
							<td class="text-left">
								9. Apakah terdapat nama Produsen?
								
							</td>
							<td class="text-right">

								<?= $data['nama_produsen'] == '1' ? "YA" : "" ?>
								<?= $data['nama_produsen'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['nama_produsen'] == '0' ? "" : "hidden" ?> id="show_saran_nama_produsen">
							<td colspan="2">
								<?= $data['saran_nama_produsen'] ?>
					    	<span class="text-danger" id="nama_produsen_error"></span>
							</td>
						</tr>
						<tr>
							<td class="text-left">
								10. Apakah terdapat alamat Produsen?
								
							</td>
							<td class="text-right">

								<?= $data['alamat_produsen'] == '1' ? "YA" : "" ?>
								<?= $data['alamat_produsen'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['alamat_produsen'] == '0' ? "" : "hidden" ?> id="show_saran_alamat_produsen">
							<td colspan="2">
								<?= $data['saran_alamat_produsen'] ?>
					    	<span class="text-danger" id="alamat_produsen_error"></span>
							</td>
						</tr>
						
						<tr>
							<td class="text-left">11. Apakah pelaku usaha sudah mencantumkan Informasi Nilai Gizi pada rancangan labelnya?
								  <span class="text-danger" id="informasi_nilai_gizi_error"></span>
							</td>
							<td class="text-right">

								<?= $data['status_informasi_nilai_gizi'] == '1' ? "YA" : "" ?>
								<?= $data['status_informasi_nilai_gizi'] == '0' ? "TIDAK" : "" ?>

							</td>
						</tr>
						<tr <?= $data['status_informasi_nilai_gizi'] == '1' ? "" : "hidden"  ?> id="show_asal_informasi_nilai_gizi">
							<td class="text-left" colspan="2">
								Dari mana didapatkan Informasi Nilai Gizi?
								<br>

								<?= $data['asal_informasi_nilai_gizi'] == '1' ? "Dari Uji Laboratorium" : "" ?>
								<?= $data['asal_informasi_nilai_gizi'] == '2' ? "Perhitungan Sendiri" : "" ?>
								<?= $data['asal_informasi_nilai_gizi'] == '3' ? "Dari Peraturan Badan POM tentang Pencantuman Informasi Nilai Gizi untuk Pangan Olahan yang Diproduksi Oleh Usaha Mikro dan Usaha Kecil" : "" ?>

								<div id="show_note_informasi_nilai_gizi">
									<?php if ($data['asal_informasi_nilai_gizi'] == 2): ?>
										 <div class="alert alert-danger" role="alert">
									    Peringatan:<br>
									    <i>Silahkan tutup Informasi Nilai Gizi pada label sampai memiliki hasil uji lab</i>
									  </div>
									<?php endif ?>
							
								</div>
							</td>
						</tr>

						<tr>
							<td class="text-left">12. Apakah ada klaim yang dicantumkan pada label?
								  <span class="text-danger" id="klaim_pada_label_error"></span>
							</td>
							<td class="text-right">

								<?= $data['status_klaim_pada_label'] == '1' ? "YA" : "" ?>
								<?= $data['status_klaim_pada_label'] == '0' ? "TIDAK" : "" ?>
								
							</td>
						</tr>
						<tr <?= $data['status_klaim_pada_label'] == '1' ? "" : "hidden"  ?> id="show_klaim_pada_label">
							<td class="text-left" colspan="2">
								<div id="show_note_informasi_nilai_gizi">
									<div class="alert alert-danger" role="alert">
										Peringatan:<br>
										<i>Silahkan hapus klaim yang ada pada label.</i>
									</div>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="2">
								<div class="row">
									<div class="col-md-6">
										<!-- <button type="button" class="btn btn-secondary">Kembali</button> -->
										<a href="<?= base_url('backend/verifikasi-label') ?>" class="btn btn-secondary">Kembali</a>
									</div>
									<div class="col-md-6 text-right">

										<?php if(isset($data['status_verifikasi_label']) && $data['status_verifikasi_label']=='0'){ ?>
											<button type="button" class="btn btn-warning">Menunggu Perbaikan dari Pelaku Usaha</button>
										<?php }else if(isset($data['status_verifikasi_label']) && $data['status_verifikasi_label']=='1'){ ?>
											<button type="button" class="btn btn-success">Telah selesai diverifikasi</button>
										<?php }else{ ?>
											<button type="button" class="btn btn-warning" >Belum Sesuai, Kembalikan ke Pelaku Usaha</button>
											<button type="button" class="btn btn-primary">Sudah Memenuhi Ketentuan</button>
										<?php } ?>
									</div>	
								</div>					
							</td>
						</tr>
					</tbody>
				</table>

				<div class="modal fade" id="modal-form-pengembalian" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
				    <div class="modal-dialog">
				        <div class="modal-content">
				            <div class="modal-header">
				                <h5 class="modal-title" id="exampleModalLabel">Form Pengembalian</h5>
				                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				            </div>
				            <div class="modal-body">
			                    <div class="col-md-12">
			                        <label class="form-label">Alasan</label>
			                        <textarea class="form-control" name="alasan_pengembalian" id="alasan_pengembalian" style="height: 300px;"></textarea>
			                    </div>
			                    <div class="col-md-12">
			                        <label class="form-label"></label>
			                        <button type="button" class="btn btn-primary" style="width: 100%;" id="btn-tidak-memenuhi-komitmen">Submit</button>
			                    </div>
				            </div>
				            <div class="modal-footer">
				                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">Close</button>
				            </div>
				        </div>
				    </div>
				</div>

			</form>

		</div>
	</div>
</div>



<script src='<?= base_url('assets/backend/vendor/jquery.zoom.min.js') ?>'></script>
<script>
	$(document).ready(function(){
		$('#ex4').zoom({ on:'toggle' });
		$('#ex1').zoom({ on:'toggle' });
	});
</script>
<script>
	id_pengajuan = $("#id_pengajuan").val();
	function buttonTerima(data)
	{
		var id = $(data).attr('name');
		$('#id_'+id).val('').change()
		if (id == 'jenis_pangan') {
			$('#show_deskripsi_'+id).attr('hidden', true)
			$(`input[name="deskripsi_${id}"]`).prop('checked', false);
		}else if (id == 'deskripsi_jenis_pangan') {
			$('#show_button_batal').attr('hidden', true)

		}else if(id == 'informasi_nilai_gizi'){
			$(`#show_asal_${id}`).attr('hidden', false)
		}else if(id == 'klaim_pada_label'){
			$(`#show_${id}`).attr('hidden', false)
		}else{
			$('#show_saran_'+id).attr('hidden', true)
			$('#saran_'+id).val('')
		}
	}

	function buttonTolak(data)
	{
		// console.log(data);
		var id = $(data).attr('name');
		$('#id_'+id).val('').change()
		if (id == 'jenis_pangan') {
			$('#show_deskripsi_'+id).attr('hidden', false)
		}else if (id == 'deskripsi_jenis_pangan') {
			$('#show_button_batal').attr('hidden', false)
		}else if(id == 'informasi_nilai_gizi'){
			$(`#show_asal_${id}`).attr('hidden', true)
		}else if(id == 'klaim_pada_label'){
			$(`#show_${id}`).attr('hidden', true)
		}else{
			$('#show_saran_'+id).attr('hidden', false)
			$('#saran_'+id).focus()
		}
	}

	$('#upload_button').click(function(){ $('#rekomendasi_label').trigger('click'); });

	function prevGambar(input){
		var reader;
		// for(i=0; i < input.files.length; i++){
		reader = new FileReader();
		reader.onload = function (e) {
			$('#ex1').attr('hidden',false);
			$('#no_recommendation').attr('hidden',true);
			$('#img_preview_rekomendasi').attr('src', e.target.result);
			$('#img_preview_rekomendasi').show();
		};
		reader.readAsDataURL(input.files[0]);
		// }
	}


	$("#asal_informasi_nilai_gizi").change(function(){
		var id_ing = $(this).val()
		if (id_ing == 2) {
			$("#show_note_informasi_nilai_gizi").html(`
  <div class="alert alert-danger" role="alert">
    Peringatan:<br>
    <i>Silahkan tutup Informasi Nilai Gizi pada label sampai memiliki hasil uji lab</i>
  </div>
				`)
		}else{
			$("#show_note_informasi_nilai_gizi").html(``)
		}
	})



	// $('textarea').keyup(function(){
	// 	var val = $(this).val()
	// 	var key = $(this).attr('name')
	// 	// if (val) {
	// 		$('#' + key + '_error').html(val.length < 1 ? `<i class="fa fa-exclamation"> Tidak Boleh Kosong</i>` : ``)
	//     $('#' + key).removeClass('is-invalid').addClass(val.length < 1 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
	// 	// }
	// })


	$("#btn-memenuhi-komitmen").click(function(e){
		e.preventDefault("submit")
		$.ajax({
			url:`${base_url}backend/verifikasi-label/verifikasi-data`,
			type:"post",
			dataType:'json',
			data:$('#form-verifikasi').serialize()+ '&status_verifikasi=1',
			success:function(response){
				if (response.status) {
					sukses(response.alert)
					window.setTimeout(function(){location.reload()},3000)
				}else{

					swal({
				      type: 'error',
				      title: 'Oops...',
				      text: response.alert,
				    });

					// warning('Data '+response.alert)

					// var error = response.errors
					// $.each(error, function(key, value) {

					//     $('#' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
					//     $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
					// })
				}
			}
		})
	})

	// $("#btn-tidak-memenuhi-komitmen").click(function(e){

	// 	e.preventDefault("submit")
	// 	$.ajax({
	// 		url:`${base_url}backend/verifikasi-label/verifikasi-data`,
	// 		type:"post",
	// 		dataType:'json',
	// 		data:$('#form-verifikasi').serialize()+ '&status_verifikasi=0&alasan_pengembalian='+$('#alasan_pengembalian').val(),
	// 		success:function(response){

	// 			$('#modal-form-pengembalian').modal('hide');
	//     		$('#alasan_pengembalian').val('');

	// 			if (response.status) {
	// 				sukses(response.alert)
	// 				// window.setTimeout(function(){location.reload()},3000)
	// 			}else{

	// 				swal({
	// 			      type: 'error',
	// 			      title: 'Oops...',
	// 			      text: response.alert,
	// 			    });

	// 				// warning('Data '+response.alert)

	// 				// var error = response.errors
	// 				// $.each(error, function(key, value) {

	// 				//     $('#' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
	// 				//     $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
	// 				// })
	// 			}
	// 		}
	// 	})
	// })

	$("#btn-tidak-memenuhi-komitmen").click(function(e){

		e.preventDefault("submit");
		var formData = new FormData($('#form-verifikasi')[0]);
        formData.append("status_verifikasi", 0);
        formData.append("alasan_pengembalian", $('#alasan_pengembalian').val());
		$.ajax({
			url:`${base_url}backend/verifikasi-label/verifikasi-data`,
			type:"post",
			dataType:'json',
			contentType: false,
            processData: false,
            data: formData,
			success:function(response){

				$('#modal-form-pengembalian').modal('hide');
	    		$('#alasan_pengembalian').val('');

				if (response.status) {
					sukses(response.alert)
					// window.setTimeout(function(){location.reload()},3000)
				}else{

					swal({
				      type: 'error',
				      title: 'Oops...',
				      text: response.alert,
				    });

					// warning('Data '+response.alert)

					// var error = response.errors
					// $.each(error, function(key, value) {

					//     $('#' + key + '_error').html(value.length > 0 ? `<i class="fa fa-exclamation"> ${value}</i>` : value)
					//     $('#' + key).removeClass('is-invalid').addClass(value.length > 0 ? 'is-invalid' : 'is-valid').find('.text-danger').remove()
					// })
				}
			}
		})
	})

	function tidakMemnuhiKomitmen(){

		$('#modal-form-pengembalian').modal('show');
	    $('#alasan_pengembalian').val('');
	}

	function closeModal(){
	    $('#modal-form-pengembalian').modal('hide');
	    $('#alasan_pengembalian').val('');
	}

</script>