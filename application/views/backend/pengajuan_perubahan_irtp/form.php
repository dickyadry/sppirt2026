<style>
	input:disabled,
	select:disabled,
	textarea:disabled,
	.bootstrap-select.disabled {
		background-color: #ccc !important;
	}
</style>
<div class="row">
	<div id="form-wrapper" class="<?php echo (isset($sppirt)) ? "col-8" : "col-12" ?>">
		<div class="card">
			<div class="card-body">
				<form action="<?php echo $target_url ?>" method="POST" id="main-form">
					<div class="form-group">
						<label for="tipe_pengajuan" class="text-label d-block">Permohonan Perubahan</label>
						<select name="tipe_pengajuan" id="tipe_pengajuan" class="form-control w-full" required>
							<option value=""></option>
							<option value="perubahan_data_usaha" <?php echo isset($data["perubahan_data_usaha"]) && $data["perubahan_data_usaha"] == 1 ? "selected" : "" ?>>Perubahan Data Usaha</option>
							<option value="perubahan_data_produk" <?php echo isset($data["perubahan_data_produk"]) && $data["perubahan_data_produk"] == 1 ? "selected" : "" ?>>Perubahan Data Produk</option>
						</select>
						<input type="checkbox" name="perubahan_data_usaha" id="perubahan_data_usaha" class="d-none" value="1" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 1) ? "checked" : "" ?>> 
						<input type="checkbox" name="perubahan_data_produk" id="perubahan_data_produk" class="d-none" value="1" <?php echo (isset($data) && $data["perubahan_data_produk"] == 1) ? "checked" : "" ?>> 
					</div>
					<div class="<?php echo (!isset($data) || (isset($data) && $data["perubahan_data_usaha"] == 0)) ? "d-none" : "" ?>" id="data_usaha_wrapper">
						<div class="form-group">
							<label class="text-label" for="nama_usaha">Nama Usaha</label>
							<input type="text" class="form-control" id="nama_usaha" name="nama_usaha" value="<?php echo (isset($data)) ? html_escape($data["nama_usaha"]) : "" ?>" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 0) ? "disabled" : "" ?>>
						</div>
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group">
									<label class="text-label">Provinsi</label>
									<select name="id_prov" id="id_prov" class="form-control" nama="Provinsi">
										<option value="">Pilih...</option>
										<?php foreach ($provinsi as $prov): ?>
											<option value="<?= $prov['id_prov'] ?>" <?php echo (isset($data) && $data['id_prov'] == $prov['id_prov']) ? "selected" : ""; ?>><?= $prov['nama_prov'] ?></option>
										<?php endforeach ?>
									</select>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label class="text-label">Kab/Kota</label>
									<div id="show-kab-kota">
										<select name="id_kota" id="id_kota" class="form-control" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 0) ? "disabled" : "" ?>>
											<option value="">Pilih...</option>
											<?php if(isset($kota)){ ?>
											<?php foreach ($kota as $kabkota) : ?>
												<option value="<?= $kabkota['id_kota'] ?>" <?php echo (isset($data) && $data['id_kota'] == $kabkota['id_kota']) ? "selected" : ""; ?>><?= $kabkota['nama_kota'] ?></option>
											<?php endforeach ?>
											<?php } ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label class="text-label">Kecamatan</label>
									<div id="show-kecamatan">
										<select name="id_kecamatan" id="id_kecamatan" class="form-control" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 0) ? "disabled" : "" ?>>
											<option value="">Pilih...</option>
											<?php if(isset($kecamatan)){ ?>
											<?php foreach ($kecamatan as $kec) : ?>
												<option value="<?= $kec['id_kecamatan'] ?>" <?php echo (isset($data) && $data['id_kecamatan'] == $kec['id_kecamatan']) ? "selected" : ""; ?>><?= $kec['nama_kecamatan'] ?></option>
											<?php endforeach ?>
											<?php } ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label class="text-label">Desa</label>
									<div id="show-desa">
										<select name="id_desa" id="id_desa" class="form-control" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 0) ? "disabled" : "" ?>>
											<option value="">Pilih...</option>
											<?php if(isset($desa)){ ?>
											<?php foreach ($desa as $des) : ?>
												<option value="<?= $des['id_desa'] ?>" <?php echo (isset($data) && $data['id_desa'] == $des['id_desa']) ? "selected" : ""; ?>><?= $des['nama_desa'] ?></option>
											<?php endforeach ?>
											<?php } ?>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="text-label" for="alamat_lengkap">Alamat Lengkap</label>
							<textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" <?php echo (isset($data) && $data["perubahan_data_usaha"] == 0) ? "disabled" : "" ?>><?php echo (isset($data)) ? html_escape($data["alamat_lengkap"]) : "" ?></textarea>
						</div>
					</div>
					<!-- ============================================= -->
					<div class="<?php echo (!isset($data) || (isset($data) && $data["perubahan_data_produk"] == 0)) ? "d-none" : "" ?>" id="data_produk_wrapper">
						<div class="form-group">
							<label class="text-label">PIRT Yang Akan Diubah<font color="red"><sup> *</sup></font></label>
							<select name="id_pengajuan" id="id_pengajuan" class="form-control select2" disabled>
								<option value="">Pilih...</option>
								<?php foreach ($irtp as $pengajuan) : ?>
									<option value="<?= $pengajuan['id_pengajuan'] ?>" <?php echo (isset($data) && $data['id_pengajuan'] == $pengajuan['id_pengajuan']) ? "selected" : "" ?>><?= '['.$pengajuan['no_sppirt'].'] '.$pengajuan['nama_produk_pangan'] ?></option>
								<?php endforeach ?>
							</select>
						</div>
						<div class="row">
							<div class="col">
								<div class="form-group">
									<label for="nama_produk_pangan" class="text-label">Nama Produk Pangan</label>
									<input type="text" class="form-control" id="nama_produk_pangan" name="nama_produk_pangan" value="<?php echo (isset($data)) ? $data["nama_produk_pangan"] : "" ?>" <?php echo (isset($data) && $data["perubahan_data_produk"] == 0) ? "disabled" : "" ?>>
									<div id="nama_produk_pangan_error" class="text-danger"></div>
								</div>
							</div>
							<div class="col">
								<div class="form-group">
									<label for="nama_brand_pangan" class="text-label">Nama Brand Pangan</label>
									<input type="text" class="form-control" id="nama_brand_pangan" name="nama_brand_pangan" value="<?php echo (isset($data)) ? $data["nama_brand_pangan"] : "" ?>" <?php echo (isset($data) && $data["perubahan_data_produk"] == 0) ? "disabled" : "" ?>>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label class="text-label">Jenis Kemasan</label>
							<select name="id_jenis_kemasan" id="id_jenis_kemasan" class="form-control select2" <?php echo (isset($data) && $data["perubahan_data_produk"] == 0) ? "disabled" : "" ?>>
								<option value="">Pilih...</option>
								<?php foreach ($jeniskemasan as $kemasan) : ?>
									<option value="<?= $kemasan['id_jenis_kemasan'] ?>" <?php echo (isset($data) && $data['id_jenis_kemasan'] == $kemasan['id_jenis_kemasan']) ? "selected" : ""; ?>><?= '['.$kemasan['kode_kemasan'].'] '.$kemasan['nama_kemasan'] ?></option>
								<?php endforeach ?>
							</select>
						</div>
						<div class="form-group">
							<label class="text-label">Isi Bersih</label>
							<input type="text" placeholder="250 gram, 500 gram" name="isi_bersih_produk" id="isi_bersih_produk" nama="Isi Bersih Produk" class="form-control isi_bersih_produk" value="<?php echo (isset($data)) ? $data["isi_bersih_produk"] : "" ?>" <?php echo (isset($data) && $data["perubahan_data_produk"] == 0) ? "disabled" : "" ?>>
							<div id="isi_bersih_produk_error" class="text-danger"></div>
						</div>
						<div class="form-group">
							<label for="komposisi" class="text-label">Komposisi</label>
							<textarea class="form-control" id="komposisi" name="komposisi" <?php echo (isset($data) && $data["perubahan_data_produk"] == 0) ? "disabled" : "" ?>><?php echo (isset($data)) ? $data["komposisi"] : "" ?></textarea>
							<div id="komposisi_error" class="text-danger"></div>
						</div>
						<div class="form group">
							<label>
								<input type="checkbox" name="perubahan_data_label" id="perubahan_data_label" value="1" <?php echo (isset($data) && $data["perubahan_data_label"] == 1) ? "checked" : "" ?>> 
								<span class="ml-2">Ubah Data Label Produk</span>
							</label>
						</div>
						<div class="<?php echo (!isset($data) || (isset($data) && $data["perubahan_data_label"] == 0)) ? "d-none" : "" ?> row" id="data_label_wrapper">
							<div class="col-12">
								<h5>Apakah label anda telah mencantumkan informasi berikut?</h5>
								<table class="table">
									<tbody>
										<tr>
											<td class="text-left">
												1. Nama Produk <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="nama_produk_1"><input type="radio" name="nama_produk" id="nama_produk_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["nama_produk"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="nama_produk_0"><input type="radio" name="nama_produk" id="nama_produk_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["nama_produk"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												2. Komposisi <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="ket_komposisi_1"><input type="radio" name="ket_komposisi" id="ket_komposisi_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["ket_komposisi"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="ket_komposisi_0"><input type="radio" name="ket_komposisi" id="ket_komposisi_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["ket_komposisi"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												3. Berat bersih/isi bersih <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="isi_bersih_1"><input type="radio" name="isi_bersih" id="isi_bersih_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["isi_bersih"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="isi_bersih_0"><input type="radio" name="isi_bersih" id="isi_bersih_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["isi_bersih"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												4. Halal <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="halal_1"><input type="radio" name="halal" id="halal_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["halal"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="halal_0"><input type="radio" name="halal" id="halal_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["halal"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												5. Tanggal dan Kode Produksi <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="tgl_produksi_1"><input type="radio" name="tgl_produksi" id="tgl_produksi_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["tgl_produksi"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="tgl_produksi_0"><input type="radio" name="tgl_produksi" id="tgl_produksi_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["tgl_produksi"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												6. Keterangan Kadaluarsa <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="ket_kadaluarsa_1"><input type="radio" name="ket_kadaluarsa" id="ket_kadaluarsa_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["ket_kadaluarsa"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="ket_kadaluarsa_0"><input type="radio" name="ket_kadaluarsa" id="ket_kadaluarsa_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["ket_kadaluarsa"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												7. Asal usul bahan pangan tertentu <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="asal_usul_1"><input type="radio" name="asal_usul" id="asal_usul_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["asal_usul"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="asal_usul_0"><input type="radio" name="asal_usul" id="asal_usul_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["asal_usul"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												8. Informasi Nilai Gizi <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="informasi_nilai_gizi_1"><input type="radio" name="informasi_nilai_gizi" id="informasi_nilai_gizi_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["informasi_nilai_gizi"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="informasi_nilai_gizi_0"><input type="radio" name="informasi_nilai_gizi" id="informasi_nilai_gizi_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["informasi_nilai_gizi"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												9. Nama Produsen <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="nama_produsen_1"><input type="radio" name="nama_produsen" id="nama_produsen_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["nama_produsen"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="nama_produsen_0"><input type="radio" name="nama_produsen" id="nama_produsen_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["nama_produsen"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												10. Alamat Produsen <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="alamat_produsen_1"><input type="radio" name="alamat_produsen" id="alamat_produsen_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["alamat_produsen"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="alamat_produsen_0"><input type="radio" name="alamat_produsen" id="alamat_produsen_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["alamat_produsen"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												11. Keterangan Lainnya <font color="red"><sup>*</sup></font>
											</td>
											<td class="text-right">
												<div class="form-group mb-0">
													<label class="radio-inline" for="kel_lainnya_1"><input type="radio" name="kel_lainnya" id="kel_lainnya_1" value="1" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["kel_lainnya"] == 1) ? "checked" : "" ?> /> Ya</label>
													<label class="radio-inline" for="kel_lainnya_0"><input type="radio" name="kel_lainnya" id="kel_lainnya_0" value="0" <?php echo (isset($data) && isset($data["label"]) && $data["label"]["kel_lainnya"] == 0) ? "checked" : "" ?> /> Tidak</label>
												</div>
											</td>
										</tr>
										<tr>
											<td class="text-left">
												12. Upload Rancangan Label (Format file yang diizinkan: <b>jpg, jpeg, png</b>) <font color="red"><sup>*</sup></font><br />
												<small class="text-muted">*)File akan langsung divalidasi oleh sistem. Pastikan file yang diunggah sudah sesuai dengan ketentuan yang berlaku</small>
											</td>
											<td class="text-right">
												<input type="file" name="upload_rancangan" id="upload_rancangan" placeholder="" />
											</td>
										</tr>
										<?php if (isset($data) && !empty($data["label"]["upload_rancangan"])): ?>
											<tr>
												<td class="text-right" colspan="2">
													<img src="<?php echo base_url('uploads/pengajuan-perubahan/' . $data["label"]["upload_rancangan"]) ?>" alt="" class="mt-1 w-25">
												</td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<?php if (isset($data) && !empty($data["catatan"])): ?>
						<div class="form-group">
							<label for="catatan" class="text-label">Alasan Penolakan</label>
							<textarea class="form-control" disabled><?php echo (isset($data)) ? $data["catatan"] : "" ?></textarea>
						</div>
					<?php endif; ?>
					<div class="d-flex" style="gap: 1rem;">
						<?php if ($mode === "verification" && isset($data) && $data["status"] == 0): ?>
							<div class="mr-auto">
								<button type="button" id="btn-approve" class="btn btn-success">Approve</button>
								<button type="button" id="btn-reject" class="btn btn-danger">Reject</button>
								<a href="<?php echo base_url('backend/pengajuan-perubahan-irtp/edit/' . encrypt_decrypt('encrypt', $data['id_pengajuan_perubahan'])) ?>" class="btn btn-warning ml-auto">Edit</a>
							</div>
						<?php endif; ?>
						<?php if ($mode !== "verification"): ?>
							<button type="submit" class="btn btn-primary">Submit</button>
						<?php endif; ?>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="col-4 <?php echo (isset($sppirt)) ? "" : "d-none" ?>" id="detail-wrapper">
		<div class="card">
			<div class="card-body">
				<div id="pelaku-usaha-wrapper" class="<?php echo (isset($sppirt) && isset($data) && $data["perubahan_data_usaha"] == 1) ? : "d-none" ?>">
					<h4>Data Pelaku Usaha Saat Ini</h4>
					<hr>
					<div class="text-dark">
						<div class="form-group">
							<label for="nama" class="text-label"><b>Nama</b></label>
							<p class="mt-1" data-label="nama_pelaku_usaha"><?= isset($sppirt) ? $sppirt["user"]["nama_pelaku_usaha"] : "" ?></p>
						</div>
						<div class="form-group">
							<label for="nama" class="text-label"><b>Nama Usaha</b></label>
							<p class="mt-1" data-label="nama_usaha"><?= isset($sppirt) ? html_escape($sppirt["user"]["nama_usaha"]) : "" ?></p>
						</div>
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label for="nik" class="text-label"><b>Provinsi</b></label>
									<p class="mt-1" data-label="nama_prov"><?= isset($sppirt) ? $sppirt["provinsi"]["nama_prov"] : "-" ?></p>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label for="nama" class="text-label"><b>Kab/Kota</b></label>
									<p class="mt-1" data-label="nama_kota"><?= isset($sppirt) ? $sppirt["kota"]["nama_kota"] : "-" ?></p>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label for="nama" class="text-label"><b>Kecamatan</b></label>
									<p class="mt-1" data-label="nama_kecamatan"><?= isset($sppirt) ? $sppirt["kecamatan"]["nama_kecamatan"] : "-" ?></p>
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label for="nama" class="text-label"><b>Desa</b></label>
									<p class="mt-1" data-label="nama_desa"><?= isset($sppirt) ? $sppirt["desa"]["nama_desa"] : "-" ?></p>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label for="nama" class="text-label"><b>Alamat Lengkap	</b></label>
							<p class="mt-1" data-label="alamat"><?= !empty($sppirt["user"]["alamat_usaha"]) ? html_escape($sppirt["user"]["alamat_usaha"]) : "-" ?></p>
						</div>
					</div>
				</div>
				<div id="produk-wrapper" class="<?php echo (isset($sppirt) && isset($data) && $data["perubahan_data_produk"] == 1) ? : "d-none" ?>">
					<h4>Data Produk Saat Ini</h4>
					<hr>
					<div class="text-dark">
						<div class="form-group">
							<label for="nama" class="text-label"><b>Nama Produk Pangan</b></label>
							<p class="mt-1" data-label="nama_produk_pangan"><?= $sppirt["nama_produk_pangan"] ?? "-" ?></p>
						</div>
						<div class="form-group">
							<label for="nama" class="text-label"><b>Nama Brand Pangan</b></label>
							<p class="mt-1" data-label="nama_brand_pangan"><?= !empty($sppirt["nama_brand_pangan"]) ? $sppirt["nama_brand_pangan"] : "-" ?></p>
						</div>
						<div class="form-group">
							<label for="nik" class="text-label"><b>Jenis Kemasan</b></label>
							<p class="mt-1" data-label="nama_kemasan"><?= $sppirt["kemasan"]["nama_kemasan"] ?? "-" ?></p>
						</div>
						<div class="form-group">
							<label for="nama" class="text-label"><b>Isi Bersih</b></label>
							<p class="mt-1" data-label="isi_bersih_produk"><?= $sppirt["produk"]["isi_bersih_produk"] ?? "-" ?></p>
						</div>
						<div class="form-group">
							<label for="nama" class="text-label"><b>Komposisi</b></label>
							<p class="mt-1" data-label="komposisi"><?= $sppirt["produk"]["komposisi"] ?? "-" ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="modal-form">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                <form id="form-reject">
                    <div class="form-group">
                        <label for="catatan">Alasan Penolakan<span style="color: red;">*</span></label>
                        <textarea type="text" name="catatan" class="form-control" id="catatan" placeholder="Alasan Penolakan"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                <button type="button" id="btn-submit-reject" class="btn btn-primary btn-submit">Submit</button>
            </div>
        </div>
    </div>
</div>

<script>
	let exludesWords = [];
    let exludesWordsName = [];
    let exludesWordsComp = [];
    function fetchKataTerlarang() {
        $.ajax({
          url: "<?php echo base_url('backend/kata-terlarang/getAllKataTerlarang') ?>",
          method: "GET",
          dataType: 'json',
          beforeSend: function() {
            exludesWords = [];
            exludesWordsName = [];
            exludesWordsComp = [];
			$(".box-loading").show();
          },
          success: function(response) {
			$(".box-loading").hide();
            exludesWords = response.data.filter(item => item.posisi === "ALL").map((item) => String(item.kata).toLowerCase());
            exludesWordsName = response.data.filter(item => item.posisi === "ALL" || item.posisi === "nama_produk_pangan").map((item) => String(item.kata).toLowerCase());
            exludesWordsComp = response.data.filter(item => item.posisi === "ALL" || item.posisi === "komposisi").map((item) => String(item.kata).toLowerCase());
          },
          error: function(error) {
			$(".box-loading").hide();
            console.error(error);
          }
        })
	}

	function escapeRegex(string) {
	  	return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
	}

	function checkForExludesWords(str, formName) {

		var words = String(str).toLowerCase();
		var dictionary = exludesWordsName;
		var hasError = false;
		var findWord = "";

		if (formName === "komposisi") dictionary = exludesWordsComp;

		for (const word of dictionary) {

			const escapedWord = escapeRegex(word);
			
			if (words.search(new RegExp('\\b' + escapedWord + '\\b', 'i')) >= 0) {
				hasError = true;
				findWord = word;
				break;
			}
		}

		return hasError;
	}
	
	$(document).ready(function() {
		fetchKataTerlarang();

		<?php if (isset($mode) && $mode === "verification"): ?>
			$("#main-form").find("input, select, textarea", "checkbox", "radio").prop("disabled", true);
		<?php endif; ?>
		
		$("#tipe_pengajuan").change(function(event) {
			var value = event.target.value;
			$("#form-wrapper").addClass("col-12");
			$("#pelaku-usaha-wrapper").addClass("d-none");
			$("#produk-wrapper").addClass("d-none");
			$("#detail-wrapper").addClass("d-none");
			$("#form-wrapper").removeClass("col-8");

			if (value === "perubahan_data_usaha") {
				$("#perubahan_data_usaha").prop("checked", true).change();
				$("#perubahan_data_produk").prop("checked", false).change();
				
				$.ajax({
					url: "<?php echo base_url('/backend/pengajuan-perubahan-irtp?mode=get-user-data') ?>",
					dataType: "json",
					success: function(response) {
						$("#form-wrapper").removeClass("col-12");
						$("#pelaku-usaha-wrapper").removeClass("d-none");
						$("#detail-wrapper").removeClass("d-none");
						$("#form-wrapper").addClass("col-8");

						$("[data-label='nama_pelaku_usaha']").text(response.user.nama_pelaku_usaha);
						$("[data-label='nama_usaha']").text(response.user.nama_usaha);
						$("[data-label='alamat']").text(response.user.alamat_usaha);
						$("[data-label='nama_prov']").text(response.provinsi.nama_prov);
						$("[data-label='nama_kota']").text(response.kota.nama_kota);
						$("[data-label='nama_kecamatan']").text(response.kecamatan.nama_kecamatan);
						$("[data-label='nama_desa']").text(response.desa.nama_desa);
					}
				})

				return;
			}

			$("#perubahan_data_usaha").prop("checked", false).change();
			$("#perubahan_data_produk").prop("checked", true).change();
		});

		$("#perubahan_data_usaha").change(function(event) {
			var isChecked = event.target.checked;
			if (isChecked === true) {
				$("#data_usaha_wrapper").removeClass("d-none");
				$("#data_usaha_wrapper").find("input, select, textarea").prop("disabled", false);
				return;
			}

			$("#data_usaha_wrapper").addClass("d-none");
			$("#data_usaha_wrapper").find("input, select, textarea").prop("disabled", true);
			$("#id_prov").val(null).trigger('change');
			$("#id_kota").val(null).trigger('change');
			$("#id_kecamatan").val(null).trigger('change');
			$("#id_desa").val(null).trigger('change');
			return;
		});

		$("#perubahan_data_produk").change(function(event) {
			var isChecked = event.target.checked;
			if (isChecked === true) {
				$("#data_produk_wrapper").removeClass("d-none");
				$("#data_produk_wrapper").find("input, select, textarea").prop("disabled", false);
				$("#id_pengajuan").prop("required", true);
				return;
			}

			$("#data_produk_wrapper").addClass("d-none");
			$("#data_produk_wrapper").find("input, select, textarea").prop("disabled", true);
			$("#id_pengajuan").prop("required", false);
			$("#id_jenis_kemasan").val(null).trigger('change');
			return;
		});

		$("#perubahan_data_label").change(function(event) {
			var isChecked = event.target.checked;
			if (isChecked === true) {
				$("#data_label_wrapper").removeClass("d-none");
				$("#data_label_wrapper").find("input, select, textarea").prop("disabled", false);
				return;
			}

			$("#data_label_wrapper").addClass("d-none");
			$("#data_label_wrapper").find("input, select, textarea").prop("disabled", true);
			return;
		});

		$("#id_pengajuan").change(function(event) {
			var value = event.target.value;
			if (!value) return;

			$.ajax({
				url: "<?php echo base_url('/backend/pengajuan-perubahan-irtp?mode=get-pirt') ?>",
				data: {
					id_pengajuan: value
				},
				dataType: "json",
				success: function(response) {
					$("#form-wrapper").removeClass("col-12");
					$("#produk-wrapper").removeClass("d-none");
					$("#detail-wrapper").removeClass("d-none");
					$("#form-wrapper").addClass("col-8");

					$("[data-label='nama_produk_pangan']").text(response.sppirt.nama_produk_pangan);
					$("[data-label='nama_brand_pangan']").text(response.sppirt.nama_brand_pangan);
					$("[data-label='nama_kemasan']").text(response.kemasan.nama_kemasan);
					$("[data-label='isi_bersih_produk']").text(response.produk.isi_bersih_produk);
					$("[data-label='komposisi']").text(response.produk.komposisi);
				}
			})

			return;
		});

		function validateBeforeSend() {
			var inputs = [
				$('[name="nama_usaha"]').val(),
				$('[name="alamat_lengkap"]').val(),
				$('[name="nama_produk_pangan"]').val(),
				$('[name="nama_brand_pangan"]').val(),
				$('[name="id_jenis_kemasan"]').val(),
				$('[name="isi_bersih_produk"]').val(),
				$('[name="komposisi"]').val(),
				$("#id_prov").val(),
				$("#id_kota").val(),
				$("#id_kecamatan").val(),
				$("#id_desa").val(),
			];

			if ($("#perubahan_data_label").is(":checked")) {
				inputs.push(
					$("[name='nama_produk']").val(),
					$("[name='ket_komposisi']").val(),
					$("[name='isi_bersih']").val(),
					$("[name='halal']").val(),
					$("[name='tgl_produksi']").val(),
					$("[name='ket_kadaluarsa']").val(),
					$("[name='asal_usul']").val(),
					$("[name='informasi_nilai_gizi']").val(),
					$("[name='nama_produsen']").val(),
					$("[name='alamat_produsen']").val(),
					$("[name='kel_lainnya']").val(),
					$("[name='upload_rancangan']").val(),
				)
			}

			return inputs.every(input => Boolean(input) === false);
		}

		$("form").submit(function(event) {
			event.preventDefault();
			if (validateBeforeSend()) return toastAlert("error", "Isi data yang akan diubah...");
			var formdata = new FormData(this);
			
			if (formdata.has("nama_produk_pangan") && checkForExludesWords(formdata.get("nama_produk_pangan"), "nama_produk_pangan")) {
				$("#nama_produk_pangan_error").text("Produk tidak diizinkan");
				toastAlert("error", "Produk tidak diizinkan...");
				return;
			}
			
			if (formdata.has("komposisi") && checkForExludesWords(formdata.get("komposisi"), "komposisi")) {
				$("#komposisi_error").text("Produk tidak diizinkan");
				toastAlert("error", "Produk tidak diizinkan...");
				return;
			}

			$.ajax({
				url: $(this).attr("action"),
				type: "POST",
				data: formdata,
				dataType: 'json',
				contentType: false,
				processData: false,
				beforeSend: function() { $(".box-loading").show() },
				success: function(response) {
					$(".box-loading").hide();
					toastAlert(response.status ? "success" : "error", response.message);

					if (response.status)
						setTimeout(() => {
							window.location.href = "<?php echo base_url('backend/pengajuan-perubahan-irtp') ?>"
						}, 1000);
				},
				error: function(error) {
					console.error(error);

					$(".box-loading").hide()
					toastAlert("error", "Terjadi kesalahan pada server!");
				}
			})
			return null;
		})

		$('#btn-reject').click(function() {
			$('#form-reject')[0].reset()
			$('#modal-form').modal('show')
			$('.modal-title').text('Tolak Pengajuan')
		})

		<?php if (isset($approve_url)): ?>
			$("#btn-approve").click(function() {
				$.ajax({
					url: "<?php echo $approve_url ?>",
					type: "GET",
					dataType: 'json',
					beforeSend: function() { $(".box-loading").show() },
					success: function(response) {
						$(".box-loading").hide();
						toastAlert(response.status ? "success" : "error", response.message);

						if (response.status)
							setTimeout(() => {
								window.location.href = "<?php echo base_url('backend/pengajuan-perubahan-irtp') ?>"
							}, 1000);
					},
					error: function(error) {
						console.error(error);

						$(".box-loading").hide()
						toastAlert("error", "Terjadi kesalahan pada server!");
					}
				})
			})
		<?php endif; ?>

		<?php if (isset($reject_url)): ?>
			$("#btn-submit-reject").click(function() {
				$.ajax({
					url: "<?php echo $reject_url ?>",
					type: "POST",
					data: {
						catatan: $("#catatan").val()
					},
					dataType: 'json',
					beforeSend: function() { $(".box-loading").show() },
					success: function(response) {
						$(".box-loading").hide();
						toastAlert(response.status ? "success" : "error", response.message);

						if (response.status)
							setTimeout(() => {
								window.location.href = "<?php echo base_url('backend/pengajuan-perubahan-irtp') ?>"
							}, 1000);
					},
					error: function(error) {
						console.error(error);

						$(".box-loading").hide()
						toastAlert("error", "Terjadi kesalahan pada server!");
					}
				})
			})
		<?php endif; ?>

		$('#id_prov').change(function() {
			var id_prov = $(this).val();
			$.ajax({
				url: `${base_url}backend/General/getKabKota/${id_prov}`,
				dataType: 'json',
				success: function(response) {
					var data = response.data;
					var html = `
				<select name="id_kota" id="id_kota" class="form-control">
					<option value="">Pilih...</option>`;
					for (var i = 0; i < data.length; i++) {
					html += `
					<option value="${data[i].id_kota}">${data[i].nama_kota}</option>
					`
					}

					html += `</select>`

					$('#show-kab-kota').html(html);
				}
			})
		})

		$(document).on("change", "#id_kota", function() {
			var id_kota = $(this).val();
			$.ajax({
				url: `${base_url}backend/General/getKecamatan/${id_kota}`,
				dataType: 'json',
				success: function(response) {
					var data = response.data;
					var options = data.map(item => `<option value="${item.id_kecamatan}">${item.nama_kecamatan}</option>`).join('');
					var html = `
					<select name="id_kecamatan" id="id_kecamatan" class="form-control">
						<option value="">Pilih...</option>
						${options}
					</select>`;

					$('#show-kecamatan').html(html);
				}
			})
		})

		$(document).on("change", "#id_kecamatan", function() {
			var id_kecamatan = $(this).val();
			$.ajax({
				url: `${base_url}backend/General/getDesa/${id_kecamatan}`,
				dataType: 'json',
				success: function(response) {
					var data = response.data;
					var html = `
				<select name="id_desa" id="id_desa" class="form-control">
					<option value="">Pilih...</option>`;
					for (var i = 0; i < data.length; i++) {
					html += `
					<option value="${data[i].id_desa}">${data[i].nama_desa}</option>
					`
					}

					html += `</select>`

					$('#show-desa').html(html);
				}
			})
		})

		$("#upload_rancangan").on("change", function(event) {
			if (!event.target.files[0]) return;

			var formdata = new FormData();
			formdata.append("upload_rancangan", event.target.files[0]);

			$('.box-loading').show();
			$.ajax({
				url: `${base_url}validateLabel`,
				data: formdata,
				type: "post",
				dataType: 'json',
				contentType: false,
				processData: false,
				success:function(response){
					$('.box-loading').hide();
					if (response.success) return toastAlert("success", response.msg);

					$("#upload_rancangan").val("");
					toastAlert("error", response.msg);
				}
			})
		})
		
		<?php if (isset($mode) && $mode === "detail"): ?>
			$("input, select, textarea").each(function() {
				$(this).attr("disabled", "disabled");
				$(this).prop("disabled", true);
			})

			tagify.setDisabled(true)

			$("[type='submit']").hide()
		<?php endif; ?>
	});

	function toastAlert(type, message) {
		toastr[type](message, type, {
			timeOut: 3000,
			closeButton: !0,
			debug: !1,
			newestOnTop: !0,
			progressBar: !0,
			positionClass: "toast-top-right",
			preventDuplicates: !0,
			onclick: null,
			showDuration: "300",
			hideDuration: "1000",
			extendedTimeOut: "1000",
			showEasing: "swing",
			hideEasing: "linear",
			showMethod: "fadeIn",
			hideMethod: "fadeOut",
			tapToDismiss: !1
		})

	}
</script>