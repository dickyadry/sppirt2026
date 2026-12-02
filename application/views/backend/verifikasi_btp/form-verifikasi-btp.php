<div class="row">
	<div class="col-12 card">
		<div class="card-body">
			<h4>No  <?= $data['no_sppirt'] ?></h4>
			<hr>
			<h4>Data Produk</h4>
			<div class="row text-dark">
				<div class="col-12">
					<div class="row">
						<label for="nama" class="col-sm-2 col-form-label"><b>Nama Produk Pangan </b></label>
						<div class="col-sm-10">
							<p class="mt-1" style="text-align: justify;"><?= $data['nama_produk_pangan'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-sm-12">
					<div class="row">
						<label for="nama" class="col-sm-4 col-form-label"><b>Jenis Produk Pangan</b></label>
						<div class="col-sm-8">
							<p class="mt-1"><?= $data['nama_kategori_jenis_pangan'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-sm-12">
					<div class="row">
						<label for="nama" class="col-sm-4 col-form-label"><b>Nama Jenis Pangan</b></label>
						<div class="col-sm-8">
							<p class="mt-1"><?= $data['nama_jenis_pangan'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-12">
					<div class="row">
						<label for="nama" class="col-sm-2 col-form-label"><b>Jenis Kemasan</b></label>
						<div class="col-sm-10">
							<p class="mt-1" style="text-align: justify;"><?= $data['nama_kemasan'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-12">
					<div class="row">
						<label for="nama" class="col-sm-2 col-form-label"><b>Deskripsi Jenis Pangan </b></label>
						<div class="col-sm-10">
							<p class="mt-1" style="text-align: justify;"><?= $data['deskripsi'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-12">
					<div class="row">
						<label for="nama" class="col-sm-2 col-form-label"><b>Proses Produksi </b></label>
						<div class="col-sm-10">
							<p class="mt-1" style="text-align: justify;"><?= $data['proses_produksi'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-12">
					<div class="row">
						<label for="nama" class="col-sm-2 col-form-label"><b>Komposisi Pangan </b></label>
						<div class="col-sm-10">
							<p class="mt-1" style="text-align: justify;"><?= $data['komposisi'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-sm-12">
					<div class="row">
						<label for="nama" class="col-sm-4 col-form-label"><b>Berat Bersih</b></label>
						<div class="col-sm-8">
							<p class="mt-1"><?= $data['isi_bersih_produk'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-sm-12">
					<div class="row">
						<label for="nama" class="col-sm-4 col-form-label"><b>Masa Simpan</b></label>
						<div class="col-sm-8">
							<p class="mt-1"><?= $data['masa_simpan'] . ' ' . ucfirst($data['jenis_simpan']) ?></p>
						</div>
					</div>
				</div>
				<div class="col-lg-12 col-sm-12">
					<div class="row">
						<label for="upload_btp" class="col-sm-2 col-form-label"><b>Hasil Lab BTP</b></label>
						<div class="col-sm-10">
							<img id="img_preview_rekomendasi" src="<?= base_url('uploads/btpproduk/').$data['upload_btp'] ?>" width="250px" <?= $data['upload_btp'] == '' ? 'hidden' : '' ?>>
							<br>
							<div class="btn-group mt-2" <?= $data['upload_btp'] == '' ? 'hidden' : '' ?>>
								<a href="<?= base_url('uploads/btpproduk/').$data['upload_btp'] ?>" target="_blank">
									<button type="button" class="btn btn-primary" data-toggle="tooltip" title="Lihat Foto Dalam Ukuran Asli"><span>Lihat Foto Dalam Ukuran Asli</span></button>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<hr>
			<!-- <hr> -->
			<form id="form-verifikasi">
				<h4><b>Data BTP</b></h4>
				<div class="row text-dark">
					<?php if ($data["menggunakan_btp"] == 0): ?>
						<div class="alert alert-danger">Produk Tidak Menggunakan BTP</div>
					<?php else: ?>
					<?php
						$input_btp = $this->db->where("id_pengajuan", $data["id"])->join('tb_btp', 'tb_btp.id_btp = tb_input_btp_produk.id_btp')->get("tb_input_btp_produk")->result();
						if (!$input_btp) return;
					?>
					<table class="table">
						<thead>
							<tr>
								<th>#</th>
								<th>Nama</th>
								<th>Berat</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach ($input_btp as $index => $input): ?>
							<tr>
								<td><?php echo $index + 1; ?></td>
								<td><?php echo $input->nama_btp; ?></td>
								<td><?php echo $input->berat ?>mg</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<?php endif; ?>
				</div>
				<hr>
				<h4><b>Verifikasi Data Label</b></h4>
				<input type="hidden" name="jenis" value="<?= $this->uri->segment(3) ?>">
				<table class="text-dark table" style="width: 100%;">
					<tbody>
						<tr>
							<td style="width:90%" class="text-left">1. Apakah pelaku usaha menggunakan Bahan Tambahan Pangan dalam produknya?</td>
							<td style="width:10%" class="text-right">
								<div class="form-group mb-0">
									<input type="hidden" name="id_pengajuan" value="<?= encrypt_decrypt('encrypt',$data['id']) ?>" id="id_pengajuan">
								  <label class="radio-inline" for="menggunakan_btp_1">
								  	<input type="radio" <?= $data['status_menggunakan_btp'] == '1' ? "checked" : "" ?> name="menggunakan_btp" onchange="buttonTerima(this)" id="menggunakan_btp_1" value="1"> Ya
								  </label>
								  <label class="radio-inline" for="menggunakan_btp_0">
								  	<input type="radio" <?= $data['status_menggunakan_btp'] == '0' ? "checked" : "" ?> name="menggunakan_btp" onchange="buttonTolak(this)" id="menggunakan_btp_0" value="0"> Tidak
								  </label>
								  <span class="text-danger" id="menggunakan_btp_error"></span>
								</div>
							</td>
						</tr>
						<tr>
							<td style="width:90%" class="text-left">2. Apakah BTP yang digunakan sesuai untuk jenis pangan?</td>
							<td style="width:10%" class="text-right">
								<div class="form-group mb-0">
									<input type="hidden" name="id_pengajuan" value="<?= encrypt_decrypt('encrypt',$data['id']) ?>" id="id_pengajuan">
								  <label class="radio-inline" for="btp_sesuai_1">
								  	<input type="radio" <?= $data['status_btp_sesuai'] == '1' ? "checked" : "" ?> name="btp_sesuai" onchange="buttonTerima(this)" id="btp_sesuai_1" value="1"> Ya
								  </label>
								  <label class="radio-inline" for="btp_sesuai_0">
								  	<input type="radio" <?= $data['status_btp_sesuai'] == '0' ? "checked" : "" ?> name="btp_sesuai" onchange="buttonTolak(this)" id="btp_sesuai_0" value="0"> Tidak
								  </label>
								  <span class="text-danger" id="btp_sesuai_error"></span>
								</div>
							</td>
						</tr>
						<tr>
							<td style="width:90%" class="text-left">3. Analisis apakah jumlah BTP berlebihan?</td>
							<td style="width:10%" class="text-right">
								<div class="form-group mb-0">
									<input type="hidden" name="id_pengajuan" value="<?= encrypt_decrypt('encrypt',$data['id']) ?>" id="id_pengajuan">
								  <label class="radio-inline" for="analisis_btp_1">
								  	<input type="radio" <?= $data['status_analisis_btp'] == '1' ? "checked" : "" ?> name="analisis_btp" onchange="buttonTerima(this)" id="analisis_btp_1" value="1"> Ya
								  </label>
								  <label class="radio-inline" for="analisis_btp_0">
								  	<input type="radio" <?= $data['status_analisis_btp'] == '0' ? "checked" : "" ?> name="analisis_btp" onchange="buttonTolak(this)" id="analisis_btp_0" value="0"> Tidak
								  </label>
								  <span class="text-danger" id="analisis_btp_error"></span>
								</div>
							</td>
						</tr>
						<tr <?= $data['status_analisis_btp'] == '1' ? "" : "hidden" ?> id="show_saran_analisis_btp">
							<td colspan="2">
								<div class="form-group">
									<h5>Saran Jumlah BTP</h5>
								</div>
								<div class="form-group">
									<?php if(!isset($data['status_verifikasi_btp']) || $data['status_verifikasi_btp']=='0'): ?>
										<button type="button" class="btn btn-primary btn-xs" id="add-btp-btn">Tambah</button>
									<?php endif; ?>
								</div>
								<div class="form-group" id="btp-wrapper">
									<?php if (isset($data["saran_btp"])): ?>
										<?php foreach (explode(",", $data["saran_btp"]) as $index => $row): ?>
											<?php
												$saran = explode(":", $row);
												if (count($saran) != 2) continue;

												$row_btp = $this->db->get_where("tb_btp", ["id_btp" => $saran[0]])->row();
												if (!$row_btp) continue;

												$btp = $this->db->get_where("tb_btp", ["id_kategori_btp" => $row_btp->id_kategori_btp])->result();
											?>
											<div class="d-flex mb-2" style="gap: 0.25rem;">
												<select class="form-control wizard-required" name="saran_btp[<?php echo $index; ?>][id_kategori_btp]" <?php echo (isset($data['status_verifikasi_btp']) && $data['status_verifikasi_btp']=='1') ? "disabled" : "" ?> data-btp-index="<?php echo $index; ?>">
													<option value=""></option>
													<?php foreach ($kategori as $kategori_btp): ?>
														<option value="<?php echo $kategori_btp->id_kategori_btp ?>" <?php echo $kategori_btp->id_kategori_btp == $row_btp->id_kategori_btp ? "selected" : "" ?>><?php echo $kategori_btp->nama_kategori ?></option>
													<?php endforeach; ?>
												</select>
												<select class="form-control wizard-required" name="saran_btp[<?php echo $index; ?>][id_btp]" <?php echo (isset($data['status_verifikasi_btp']) && $data['status_verifikasi_btp']=='1') ? "disabled" : "" ?>>
													<option value=""></option>
													<?php foreach ($btp as $list): ?>
														<option value="<?php echo $list->id_btp ?>" <?php echo $list->id_btp == $saran[0] ? "selected" : "" ?>><?php echo $list->nama_btp ?></option>
													<?php endforeach; ?>
												</select>
												<input class="form-control wizard-required" name="saran_btp[<?php echo $index; ?>][berat]" type="number" placeholder="mg" value="<?php echo $saran[1] ?>" <?php echo (isset($data['status_verifikasi_btp']) && $data['status_verifikasi_btp']=='1') ? "disabled" : "" ?>>
												<?php if (!isset($data['status_verifikasi_btp']) || $data['status_verifikasi_btp']=='0'): ?>
													<button class="btn btn-danger btn-xs" type="button" onclick="this.parentElement.remove()"><i class="fa fa-trash"></i></button>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									<?php endif; ?>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="2">
								<div class="row">
									<div class="col-md-6">
										<button type="button" onclick="window.open('', '_self', ''); window.close();" class="btn btn-secondary">Kembali</button>
										<!-- <a href="<?= base_url('backend/pengawasan') ?>" class="btn btn-secondary">Kembali</a> -->
									</div>
									<div class="col-md-6 text-right">

										<?php if(isset($data['status_verifikasi_btp']) && $data['status_verifikasi_btp']=='0'){ ?>
											<button type="button" class="btn btn-warning">Menunggu Perbaikan dari Pelaku Usaha</button>
										<?php }else if(isset($data['status_verifikasi_btp']) && $data['status_verifikasi_btp']=='1'){ ?>
											<button type="button" class="btn btn-success">Telah selesai diverifikasi</button>
										<?php }else{ ?>
											<button type="button" class="btn btn-warning" onclick='tidakMemnuhiKomitmen("<?php echo $data['id_pengajuan']; ?>")'>Belum Sesuai, Kembalikan ke Pelaku Usaha</button>
											<button type="button" class="btn btn-primary" id="btn-memenuhi-komitmen">Sudah Memenuhi Ketentuan</button>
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
	var listKategoriBtp = JSON.parse(`<?php echo json_encode($kategori) ?>`);

	$(document).ready(function(){
		var btp_index = $("#btp-wrapper > *").length;
		$("#add-btp-btn").click(function() {
			var btp_wrapper = document.querySelector("#btp-wrapper");
		
			var el_wrapper = document.createElement("div");
			el_wrapper.classList.add("d-flex", "mb-2");
			el_wrapper.style.gap = "0.25rem";
			el_wrapper.dataset.rowIndex = btp_index;

			var select_kategori_btp = document.createElement("select");
			select_kategori_btp.dataset.btpIndex = btp_index;
			select_kategori_btp.classList.add("form-control", "wizard-required");
			select_kategori_btp.setAttribute("id", `"select-btp"`);
			select_kategori_btp.setAttribute("name", `saran_btp[${btp_index}][id_kategori_btp]`);
			select_kategori_btp.appendChild(new Option("", "", true));
			listKategoriBtp.forEach((item) => {
				var option = new Option(item.nama_kategori, item.id_kategori_btp);
				select_kategori_btp.appendChild(option);
			})

			var select_btp = document.createElement("select");
			select_btp.classList.add("form-control", "wizard-required");
			select_btp.setAttribute("id", `list_btp_${btp_index}`);
			select_btp.setAttribute("name", `saran_btp[${btp_index}][id_btp]`);
			select_btp.appendChild(new Option("", "", true));

			var weight_btp = document.createElement("input");
			weight_btp.classList.add("form-control", "wizard-required");
			weight_btp.setAttribute("name", `saran_btp[${btp_index}][berat]`);
			weight_btp.setAttribute("type", `number`);
			weight_btp.setAttribute("placeholder", `mg`);

			var delete_btp = document.createElement("button");
			delete_btp.classList.add("btn", "btn-danger", "btn-xs");
			delete_btp.setAttribute("type", "button");
			delete_btp.addEventListener("click", function() { el_wrapper.remove(); });
			delete_btp.innerHTML = "<i class='fa fa-trash'></i>"

			el_wrapper.append(select_kategori_btp, select_btp, weight_btp, delete_btp);
			btp_wrapper.append(el_wrapper);

			btp_index++;
		});

		function loadBtp(id_kategori_btp, index, cb = null) {
			$.ajax({
			url: `${base_url}backend/General/getBtp/` + id_kategori_btp,
			dataType: 'json',
			success: function(response) {
				var data = response.data
				var html = `

			<option value="" data-desc="">Pilih...</option>`;
				for (i = 0; i < data.length; i++) {
				html += `<option value="${data[i].id_btp}">${data[i].nama_btp}</option>`;
				}
				$(`#list_btp_${index}`).html(html);

				if (typeof cb === "function") cb();
			}
			})
		}

		$(document).on("change", "[data-btp-index]", function() {
			var id_kategori_btp = $(this).val();
			var index = $(this).data("btp-index");
			loadBtp(id_kategori_btp, index);
		})
	});
</script>
<script>
	id_pengajuan = $("#id_pengajuan").val();
	function buttonTerima(data)
	{
		var id = $(data).attr('name');
		$('#id_'+id).val('').change()
		if (id == 'analisis_btp') {
			$('#show_saran_'+id).attr('hidden', false)
		}
	}

	function buttonTolak(data)
	{
		// console.log(data);
		var id = $(data).attr('name');
		$('#id_'+id).val('').change()
		if (id == 'analisis_btp') {
			$('#show_saran_'+id).attr('hidden', true)
		}
	}

	$("#btn-memenuhi-komitmen").click(function(e){
		e.preventDefault("submit")

		var formdata = new FormData($('#form-verifikasi')[0]);
		formdata.append("status_verifikasi", 1);

		$.ajax({
			url:`${base_url}backend/verifikasi-btp/verifikasi-data`,
			type:"post",
			dataType:'json',
			data: formdata,
			contentType: false,
			processData: false,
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
				}
			}
		})
	})

	$("#btn-tidak-memenuhi-komitmen").click(function(e){

		e.preventDefault("submit");
		var formData = new FormData($('#form-verifikasi')[0]);
        formData.append("status_verifikasi", 0);
        formData.append("alasan_pengembalian", $('#alasan_pengembalian').val());
		$.ajax({
			url:`${base_url}backend/verifikasi-btp/verifikasi-data`,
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