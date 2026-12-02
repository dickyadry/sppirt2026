<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ImportVerifikasiController extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");
		$this->kategori_jenis_pangan_model = new GeneralModel("tb_kategori_jenis_pangan");
		$this->jenis_pangan_model = new GeneralModel("tb_jenis_pangan");
		$this->jenis_kemasan_model = new GeneralModel("tb_jenis_kemasan");
		$this->analisis_product_model = new GeneralModel("tb_analisis_product");
		$this->monitoring_product_model = new GeneralModel("tb_monitoring_product");
		$this->input_data_produk_model = new GeneralModel("tb_input_data_produk");
		$this->verifikasi_label_model = new GeneralModel("tb_verifikasi_label");
		$this->verifikasi_btp_model = new GeneralModel("tb_verifikasi_btp");
		$this->verifikasi_pkp_model = new GeneralModel("tb_verifikasi_pkp");
		$this->verifikasi_cara_pembuatan_model = new GeneralModel("tb_verifikasi_cara_pembuatan");

		$this->userlog = $this->session->userdata('userData');
	}

	public function index()
	{

		$data = [
			'title' => 'Import Verifikasi',
			'breadcrumb' => breadcrumb('Import Verifikasi', 'backend/import-verifikasi')
		];

		$this->template->load('template/backend', 'backend/import_verifikasi/list', $data);
	}

	public function import_verifikasi_product(){

		$this->load->library('excel');
	
		$file = $_FILES['file'];

		if($file['size']==0){
			$this->session->set_flashdata("error", "File tidak boleh kosong");
			redirect("backend/import-verifikasi");
		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
			$this->session->set_flashdata("error", "Hannya mengizinkan extensi .xls or xlsx'");
			redirect("backend/import-verifikasi");
		}

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$heading = array_filter($heading);
		$header = array("NO","NO SPPIRT","Q1","ALASAN PEMBATALAN","Q2","ID KATEGORI JENIS PANGAN","Q3","ID JENIS PANGAN","Q4","ID JENIS KEMASAN","MEMENUHI KOMITMEN");

		$result=array_diff($heading,$header);
		if(count($result)>0){
			$this->session->set_flashdata("error", "Template yang di import tidak sesuai");
			redirect("backend/import-verifikasi");
		}

		$berhasil = 0;
		$gagal = 0;
		foreach ($object->getWorksheetIterator() as $worksheet) {
			
			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {
				
				$no_sppirt = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
				if (empty($no_sppirt)) continue;

				$pengajuan_sppirt = $this->pengajuan_sppirt_model->find(trim($no_sppirt),'no_sppirt');
				if(isset($pengajuan_sppirt->id_pengajuan)){

					$id_pengajuan = $pengajuan_sppirt->id_pengajuan;

					$this->pengajuan_sppirt_model->update(["status_verifikasi_product" => null,"status_ptsp_product"=>null], $id_pengajuan, 'id_pengajuan');
					$this->monitoring_product_model->delete($id_pengajuan, "id_pengajuan");

					$Q1 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(2, $row)->getValue())));
					$alasan_pembatalan = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(3, $row)->getValue())));
					$Q2 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(4, $row)->getValue())));
					$id_kategori_jenis_pangan_excel = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(5, $row)->getValue())));
					$Q3 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(6, $row)->getValue())));
					$id_jenis_pangan_excel = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(7, $row)->getValue())));
					$Q4 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(8, $row)->getValue())));
					$id_jenis_kemasan_excel = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(9, $row)->getValue())));
					$memenuhi_komitmen = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(10, $row)->getValue())));

					$next = 1;
					if($Q1==1){
						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => 1,
							'hasil_verifikasi' => 1,
							'is_next' => 1,
						);
						$this->monitoring_product_model->insert($monitoring_data);
					}else if($Q1==0){

						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => 1,
							'hasil_verifikasi' => 0,
							'is_next' => 0,
						);
						$this->monitoring_product_model->insert($monitoring_data);

						$pembatalan_data = array(
							'status_verifikasi_product' => "0",
							'status_ptsp_product' => "0",
							'alasan_pembatalan' => $alasan_pembatalan
						);
						$this->pengajuan_sppirt_model->update($pembatalan_data, $id_pengajuan, 'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id' => $id_pengajuan,
						// 	'type' => 'Verifikasi Produk',
						// 	'status' => 'Permohonan Pembatalan',
						// 	'msg' => 'Permohonan Pembatalan',
						// );
						// send_notification($data_notification);

					}

					if($Q2==1 && $next==1){
						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => 2,
							'hasil_verifikasi' => 1,
							'is_next' => 1,
						);
						$this->monitoring_product_model->insert($monitoring_data);
					}else if($Q2==0 && $next==1){

						$id_analisis_product = 2;

						$user = $this->user_model->find($pengajuan_sppirt->id_user, 'id_user');

						$input_data_produk = $this->input_data_produk_model->find($id_pengajuan, 'id_pengajuan');
						$id_jenis_kemasan = $input_data_produk->id_jenis_kemasan;

						$id_kategori_jenis_pangan = (int)$input_data_produk->id_kategori_jenis_pangan;
						$id_kategori_jenis_pangan = (strlen($id_kategori_jenis_pangan) <= 1) ? "0" . $id_kategori_jenis_pangan : $id_kategori_jenis_pangan;

						$new_id_kategori_jenis_pangan = (int)$id_kategori_jenis_pangan_excel;
						$kode_kategori_jenis_pangan = (strlen($new_id_kategori_jenis_pangan) <= 1) ? "0" . $new_id_kategori_jenis_pangan : $new_id_kategori_jenis_pangan;

						$id_kota = $user->id_kota;

						$produk_ke = (int)$input_data_produk->produk_ke;
						$produk_ke = (strlen($produk_ke) <= 1) ? "0" . $produk_ke : $produk_ke;

						$no_urut_pelaku_usaha = $user->no_urut_pelaku_usaha;

						$year = date('y', strtotime($pengajuan_sppirt->created_at)) + 5;

						$input_data_produk_data = array(
							'id_kategori_jenis_pangan_temp' => $new_id_kategori_jenis_pangan,
							'id_jenis_kemasan_temp' => $id_jenis_kemasan,
						);
						$this->input_data_produk_model->update($input_data_produk_data, $id_pengajuan, 'id_pengajuan');

						$verifikasi_data = array(
							'status_verifikasi_product' => "0",
						);
						$this->pengajuan_sppirt_model->update($verifikasi_data, $id_pengajuan, 'id_pengajuan');

						$kategori_jenis_pangan = $this->kategori_jenis_pangan_model->find($id_kategori_jenis_pangan, 'id_kategori_jenis_pangan');
						$nama_kategori_jenis_pangan_lama = isset($kategori_jenis_pangan->nama_kategori_jenis_pangan) ? $kategori_jenis_pangan->nama_kategori_jenis_pangan : '';

						$kategori_jenis_pangan = $this->kategori_jenis_pangan_model->find($new_id_kategori_jenis_pangan, 'id_kategori_jenis_pangan');
						$nama_kategori_kategori_jenis_pangan_baru = isset($kategori_jenis_pangan->nama_kategori_jenis_pangan) ? $kategori_jenis_pangan->nama_kategori_jenis_pangan : '';

						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => $id_analisis_product,
							'hasil_verifikasi' => 0,
							'is_next' => 1,
							'id_from' => $id_kategori_jenis_pangan,
							'id_to' => $new_id_kategori_jenis_pangan,
							'change_type' => 'KATEGORI JENIS PANGAN',
							'notes' => 'PERUBAHAN KATEGORY JENIS PANGAN dari ' . $nama_kategori_jenis_pangan_lama . ' menjadi ' . $nama_kategori_kategori_jenis_pangan_baru,
						);
						$this->monitoring_product_model->insert($monitoring_data);
						
					}

					if($Q3==1&& $next==1){
						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => 3,
							'hasil_verifikasi' => 1,
							'is_next' => 1,
						);
						$this->monitoring_product_model->insert($monitoring_data);
					}else if($Q3==0&& $next==1){
						$id_analisis_product = 3;

						$input_data_produk = $this->input_data_produk_model->find($id_pengajuan, 'id_pengajuan');
						$id_jenis_pangan = $input_data_produk->id_jenis_pangan;

						$new_id_jenis_pangan = (int)$id_jenis_pangan_excel;

						$verifikasi_data = array(
							'status_verifikasi_product' => "0",
						);
						$this->pengajuan_sppirt_model->update($verifikasi_data, $id_pengajuan, 'id_pengajuan');

						$input_data_produk_data = array(
							'id_jenis_pangan' => $new_id_jenis_pangan,
						);
						$this->input_data_produk_model->update($input_data_produk_data, $id_pengajuan, 'id_pengajuan');

						$jenis_pangan = $this->jenis_pangan_model->find($id_jenis_pangan, 'id_jenis_pangan');
						$nama_jenis_pangan_lama = isset($jenis_pangan->nama_jenis_pangan) ? $jenis_pangan->nama_jenis_pangan : '';

						$jenis_pangan = $this->jenis_pangan_model->find($new_id_jenis_pangan, 'id_jenis_pangan');
						$nama_jenis_pangan_baru = isset($jenis_pangan->nama_jenis_pangan) ? $jenis_pangan->nama_jenis_pangan : '';

						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => $id_analisis_product,
							'hasil_verifikasi' => 0,
							'is_next' => 1,
							'id_from' => $id_jenis_pangan,
							'id_to' => $new_id_jenis_pangan,
							'change_type' => 'JENIS PANGAN',
							'notes' => 'PERUBAHAN JENIS PANGAN dari ' . $nama_jenis_pangan_lama . ' menjadi ' . $nama_jenis_pangan_baru,
						);
						$this->monitoring_product_model->insert($monitoring_data);
					}

					// if(($Q4==1 && $next==1) || ($Q4==0 && $next==1)){
					// 	$monitoring_data = array(
					// 		'id_pengajuan' => $id_pengajuan,
					// 		'id_analisis_product' => 4,
					// 		'hasil_verifikasi' => 1,
					// 		'is_next' => 1,
					// 	);
					// 	$this->monitoring_product_model->insert($monitoring_data);
					// }

					// if(($Q5==1 && $next==1) || ($Q5==0 && $next==1)){
					// 	$monitoring_data = array(
					// 		'id_pengajuan' => $id_pengajuan,
					// 		'id_analisis_product' => 5,
					// 		'hasil_verifikasi' => 1,
					// 		'is_next' => 1,
					// 	);
					// 	$this->monitoring_product_model->insert($monitoring_data);
					// }

					// if($Q6==0 && $next==1){
					// 	$monitoring_data = array(
					// 		'id_pengajuan' => $id_pengajuan,
					// 		'id_analisis_product' => 6,
					// 		'hasil_verifikasi' => 0,
					// 		'is_next' => 1,
					// 	);
					// 	$this->monitoring_product_model->insert($monitoring_data);
					// }else if($Q6==1 && $next==1){

					// 	$id_analisis_product = 6;

					// 	$query = $this->monitoring_product_model->source();
					// 	$query->where('id_pengajuan', $id_pengajuan);
					// 	$query->where('id_analisis_product', $id_analisis_product);
					// 	$monitoring_product = $query->get()->row();

					// 	$monitoring_data = array(
					// 		'id_pengajuan' => $id_pengajuan,
					// 		'id_analisis_product' => $id_analisis_product,
					// 		'hasil_verifikasi' => 1,
					// 		'is_next' => 1,
					// 		'notes' => $jumlah_btp,
					// 	);
					// 	$this->monitoring_product_model->insert($monitoring_data);
						
					// 	$id_analisis_product = 6;
					// 	$monitoring_data = array(
					// 		'id_pengajuan' => $id_pengajuan,
					// 		'id_analisis_product' => $id_analisis_product,
					// 		'hasil_verifikasi' => 1,
					// 		'is_next' => 1,
					// 		'notes' => $jumlah_btp,
					// 	);
					// 	$this->monitoring_product_model->insert($monitoring_data);
			
					// }

					if($Q4==1 && $next==1){
						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => 7,
							'hasil_verifikasi' => 1,
							'is_next' => 1,
						);
						$this->monitoring_product_model->insert($monitoring_data);
					}else if($Q4==0 && $next==1){

						$id_analisis_product = 7;

						$no_sppirt_lama = $pengajuan_sppirt->no_sppirt;

						$user = $this->user_model->find($pengajuan_sppirt->id_user, 'id_user');

						$input_data_produk = $this->input_data_produk_model->find($id_pengajuan, 'id_pengajuan');
						$id_jenis_kemasan = $input_data_produk->id_jenis_kemasan;

						$new_id_jenis_kemasan = (int)$id_jenis_kemasan_excel;

						$id_kategori_jenis_pangan = (int)$input_data_produk->id_kategori_jenis_pangan;
						$kode_kategori_jenis_pangan = (strlen($id_kategori_jenis_pangan) <= 1) ? "0" . $id_kategori_jenis_pangan : $id_kategori_jenis_pangan;

						$id_kota = $user->id_kota;

						$produk_ke = (int)$input_data_produk->produk_ke;
						$produk_ke = (strlen($produk_ke) <= 1) ? "0" . $produk_ke : $produk_ke;

						$no_urut_pelaku_usaha = $user->no_urut_pelaku_usaha;

						$id_kategori_jenis_pangan_temp = (isset($input_data_produk->id_kategori_jenis_pangan_temp) && $input_data_produk->id_kategori_jenis_pangan_temp != NULL && $input_data_produk->id_kategori_jenis_pangan_temp != "") ? $input_data_produk->id_kategori_jenis_pangan_temp : $input_data_produk->id_kategori_jenis_pangan;

						$input_data_produk_data = array(
							'id_kategori_jenis_pangan_temp' => $id_kategori_jenis_pangan_temp,
							'id_jenis_kemasan_temp' => $new_id_jenis_kemasan,
						);
						$this->input_data_produk_model->update($input_data_produk_data, $id_pengajuan, 'id_pengajuan');

						$verifikasi_data = array(
							'status_verifikasi_product' => "0",
						);
						$this->pengajuan_sppirt_model->update($verifikasi_data, $id_pengajuan, 'id_pengajuan');

						$jenis_kemasan = $this->jenis_kemasan_model->find($id_jenis_kemasan, 'id_jenis_kemasan');
						$nama_kemasan = isset($jenis_kemasan->nama_kemasan) ? $jenis_kemasan->nama_kemasan : '';

						$jenis_kemasan = $this->jenis_kemasan_model->find($new_id_jenis_kemasan, 'id_jenis_kemasan');
						$nama_kemasan_baru = isset($jenis_kemasan->nama_kemasan) ? $jenis_kemasan->nama_kemasan : '';

						$monitoring_data = array(
							'id_pengajuan' => $id_pengajuan,
							'id_analisis_product' => $id_analisis_product,
							'hasil_verifikasi' => 0,
							'is_next' => 1,
							'id_from' => $id_jenis_kemasan,
							'id_to' => $new_id_jenis_kemasan,
							'change_type' => 'JENIS KEMASAN',
							'notes' => 'PERUBAHAN JENIS KEMASAN dari ' . $nama_kemasan . ' menjadi ' . $nama_kemasan_baru,
						);
						$this->monitoring_product_model->insert($monitoring_data);
			
					}

					if($memenuhi_komitmen==1 && $next==1){
						
						$no_sppirt_lama = $pengajuan_sppirt->no_sppirt;
						$user = $this->user_model->find($pengajuan_sppirt->id_user, 'id_user');

						$input_data_produk = $this->input_data_produk_model->find($id_pengajuan, 'id_pengajuan');
						$new_id_jenis_kemasan = empty($input_data_produk->id_jenis_kemasan_temp) ? (int)$input_data_produk->id_jenis_kemasan : (int)$input_data_produk->id_jenis_kemasan_temp;

						$kode_kategori_jenis_pangan = empty($input_data_produk->id_kategori_jenis_pangan_temp) ? (int)$input_data_produk->id_kategori_jenis_pangan : (int)$input_data_produk->id_kategori_jenis_pangan_temp;
						$kode_kategori_jenis_pangan = (strlen($kode_kategori_jenis_pangan) <= 1) ? "0" . $kode_kategori_jenis_pangan : $kode_kategori_jenis_pangan;

						$id_kota = $user->id_kota;

						$produk_ke = (int)$input_data_produk->produk_ke;
						$produk_ke = (strlen($produk_ke) <= 1) ? "0" . $produk_ke : $produk_ke;

						$no_urut_pelaku_usaha = $user->no_urut_pelaku_usaha;

						$year = date('y', strtotime($pengajuan_sppirt->created_at)) + 5;
						$no_sppirt = 'P-IRT ' . $new_id_jenis_kemasan . $kode_kategori_jenis_pangan  . $id_kota . $produk_ke . $no_urut_pelaku_usaha . '-' . $year;

						$verifikasi_data = array(
							'status_verifikasi_product' => "1",
						);

						if(!empty($input_data_produk->id_jenis_kemasan_temp) || !empty($input_data_produk->id_kategori_jenis_pangan_temp)){
							$verifikasi_data['status_no_sppirt'] = "1";
							$verifikasi_data['no_sppirt'] = $no_sppirt;
							$verifikasi_data['no_sppirt_lama'] = $no_sppirt_lama;
						}
						
						$this->pengajuan_sppirt_model->update($verifikasi_data, $id_pengajuan, 'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id' => $id_pengajuan,
						// 	'type' => 'Verifikasi Produk',
						// 	'status' => 'Pemenuhan Komitmen',
						// 	'msg' => 'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);

					}

					$berhasil++;
				}else if(strlen($no_sppirt)>20){
					$gagal++;
				}

			}

		}

		$this->session->set_flashdata("success", "Proses import verifikasi produk selesai, Berhasil Verifikasi ".$berhasil.", Gagal Verifikasi ".$gagal);
		redirect("backend/import-verifikasi");


	}

	public function import_verifikasi_label(){

		$this->load->library('excel');
	
		$file = $_FILES['file'];

		if($file['size']==0){
			$this->session->set_flashdata("error", "File tidak boleh kosong");
			redirect("backend/import-verifikasi");
		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
			$this->session->set_flashdata("error", "Hannya mengizinkan extensi .xls or xlsx'");
			redirect("backend/import-verifikasi");
		} 

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$header = array("NO","NO SPPIRT","Q1","SARAN NAMA PRODUK","Q2","SARAN KOMPOSISI","Q3","SARAN BERAT BERSIH","Q4","SARAN NAMA DAN ALAMAT","Q5","SARAN HALAL","Q6","SARAN TANGGAL & KODE PRODUKSI","Q7","SARAN KETERANGAN KADALUARSA","Q8","CATATAN TERKAIT ASAL USUL BAHAN","SARAN ASAL USUL BAHAN","Q9","SARAN NAMA PRODUSEN","Q10","SARAN ALAMAT PRODUSEN","Q11","DARI MANA INFOMASI NILAI GIZI?","Q12","MEMENUHI KOMITMEN","ALASAN BELUM SESUAI");

		$result=array_diff($heading,$header);
		if(count($result)>0){
			$this->session->set_flashdata("error", "Template yang di import tidak sesuai");
			redirect("backend/import-verifikasi");
		}

		$berhasil = 0;
		$gagal = 0;
		foreach ($object->getWorksheetIterator() as $worksheet) {

			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {

				$no_sppirt = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
				$pengajuan_sppirt = $this->pengajuan_sppirt_model->find($no_sppirt,'no_sppirt');

				if(isset($pengajuan_sppirt->id_pengajuan)){

					$id_pengajuan = $pengajuan_sppirt->id_pengajuan;

					$this->pengajuan_sppirt_model->update(["status_verifikasi_label" => null], $id_pengajuan, 'id_pengajuan');
					$this->verifikasi_label_model->delete($id_pengajuan, "id_pengajuan");

					$nama_produk = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$saran_nama_produk = $worksheet->getCellByColumnAndRow(3, $row)->getValue();

					$komposisi = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$saran_komposisi = $worksheet->getCellByColumnAndRow(5, $row)->getValue();

					$berat_bersih = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
					$saran_berat_bersih = $worksheet->getCellByColumnAndRow(7, $row)->getValue();

					$nama_alamat = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
					$saran_nama_alamat = $worksheet->getCellByColumnAndRow(9, $row)->getValue();

					$tgl_kode_produksi = $worksheet->getCellByColumnAndRow(10, $row)->getValue();
					$saran_tgl_kode_produksi = $worksheet->getCellByColumnAndRow(11, $row)->getValue();

					$halal = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
					$saran_halal = $worksheet->getCellByColumnAndRow(13, $row)->getValue();

					$keterangan_kadaluarsa = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
					$saran_keterangan_kadaluarsa = $worksheet->getCellByColumnAndRow(15, $row)->getValue();

					$asal_usul_bahan = $worksheet->getCellByColumnAndRow(16, $row)->getValue();
					$catatan_asal_usul_bahan = $worksheet->getCellByColumnAndRow(17, $row)->getValue();
					$saran_asal_usul_bahan = $worksheet->getCellByColumnAndRow(18, $row)->getValue();
					
					$nama_produsen = $worksheet->getCellByColumnAndRow(19, $row)->getValue();
					$saran_nama_produsen = $worksheet->getCellByColumnAndRow(20, $row)->getValue();
					
					$alamat_produsen = $worksheet->getCellByColumnAndRow(21, $row)->getValue();
					$saran_alamat_produsen = $worksheet->getCellByColumnAndRow(22, $row)->getValue();

					$informasi_nilai_gizi = $worksheet->getCellByColumnAndRow(23, $row)->getValue();
					$asal_informasi_nilai_gizi = $worksheet->getCellByColumnAndRow(24, $row)->getValue();

					$klaim_pada_label = $worksheet->getCellByColumnAndRow(25, $row)->getValue();

					$memenuhi_komitmen = $worksheet->getCellByColumnAndRow(26, $row)->getValue();
					$alasan_belum_sesuai = $worksheet->getCellByColumnAndRow(27, $row)->getValue();

					$verifikasi_label_data = [
						'id_pengajuan'=>$this->security->xss_clean(htmlspecialchars(stripslashes($id_pengajuan))),
						'status' => $this->security->xss_clean(htmlspecialchars(stripslashes($nama_produk))),
						'saran_nama_produk' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_nama_produk))),
						'status_personil' => $this->security->xss_clean(htmlspecialchars(stripslashes($status_personil))),
						'saran_komposisi' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_komposisi))),
						'status_berat_bersih' => $this->security->xss_clean(htmlspecialchars(stripslashes($berat_bersih))),
						'saran_berat_bersih' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_berat_bersih))),
						'status_nama_alamat' => $this->security->xss_clean(htmlspecialchars(stripslashes($nama_alamat))),
						'saran_nama_alamat' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_nama_alamat))),
						'status_halal' => $this->security->xss_clean(htmlspecialchars(stripslashes($halal))),
						'saran_halal' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_halal))),
						'status_tgl_kode_produksi' => $this->security->xss_clean(htmlspecialchars(stripslashes($tgl_kode_produksi))),
						'saran_tgl_kode_produksi' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_tgl_kode_produksi))),
						'status_keterangan_kadaluarsa' => $this->security->xss_clean(htmlspecialchars(stripslashes($keterangan_kadaluarsa))),
						'saran_keterangan_kadaluarsa' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_keterangan_kadaluarsa))),
						'saran_asal_usul_bahan' => $this->security->xss_clean(htmlspecialchars(stripslashes($saran_asal_usul_bahan))),
						'status_asal_usul_bahan' => $this->security->xss_clean(htmlspecialchars(stripslashes($asal_usul_bahan))),
						'catatan_asal_usul_bahan' => $this->security->xss_clean(htmlspecialchars(stripslashes($catatan_asal_usul_bahan))),
						'status_informasi_nilai_gizi' => $this->security->xss_clean(htmlspecialchars(stripslashes($informasi_nilai_gizi))),
						'asal_informasi_nilai_gizi' => $this->security->xss_clean(htmlspecialchars(stripslashes($asal_informasi_nilai_gizi))),
						'nama_produsen'=> $this->security->xss_clean(htmlspecialchars(stripslashes($nama_produsen))),
						'saran_nama_produsen'=> $this->security->xss_clean(htmlspecialchars(stripslashes($saran_nama_produsen))),
						'alamat_produsen'=> $this->security->xss_clean(htmlspecialchars(stripslashes($alamat_produsen))),
						'saran_alamat_produsen'=> $this->security->xss_clean(htmlspecialchars(stripslashes($saran_alamat_produsen))),
						'status_klaim_pada_label'=>$this->security->xss_clean(htmlspecialchars(stripslashes($klaim_pada_label)))
					];

					$this->verifikasi_label_model->insert($verifikasi_label_data);

					if ($memenuhi_komitmen == "1") {

						$this->pengajuan_sppirt_model->update(array('status_verifikasi_label'=>1), $id_pengajuan,'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$id_pengajuan,
						// 	'type'=>'Verifikasi Label',
						// 	'status'=>'Pemenuhan Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);


					}else{

						$this->pengajuan_sppirt_model->update(array('status_verifikasi_label'=>0,'alasan_pengembalian'=>$alasan_belum_sesuai), $id_pengajuan,'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$id_pengajuan,
						// 	'type'=>'Verifikasi Label',
						// 	'status'=>'Perbaikan Label',
						// 	'msg'=>'Perbaikan Label',
						// );
						// send_notification($data_notification);

					}
					$berhasil++;
				}else if(strlen($no_sppirt)>20){
					$gagal++;
				}

			}

		}

		$this->session->set_flashdata("success", "Proses import verifikasi label selesai, Berhasil Verifikasi ".$berhasil.", Gagal Verifikasi ".$gagal);
		redirect("backend/import-verifikasi");


	}

	public function import_verifikasi_btp(){

		$this->load->library('excel');
	
		$file = $_FILES['file'];

		if($file['size']==0){
			$this->session->set_flashdata("error", "File tidak boleh kosong");
			redirect("backend/import-verifikasi");
		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
			$this->session->set_flashdata("error", "Hannya mengizinkan extensi .xls or xlsx'");
			redirect("backend/import-verifikasi");
		} 

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$heading = array_filter($heading);
		$header = array("NO","NO SPPIRT","Q1","Q2","Q3","SARAN JUMLAH BTP","MEMENUHI KOMITMEN","ALASAN BELUM SESUAI");

		$result=array_diff($heading,$header);
		if(count($result)>0){
			$this->session->set_flashdata("error", "Template yang di import tidak sesuai");
			redirect("backend/import-verifikasi");
		}

		$berhasil = 0;
		$gagal = 0;
		foreach ($object->getWorksheetIterator() as $worksheet) {

			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {
				
				$no_sppirt = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
				if (empty($no_sppirt)) continue;

				$pengajuan_sppirt = $this->pengajuan_sppirt_model->find(trim($no_sppirt),'no_sppirt');

				if(isset($pengajuan_sppirt->id_pengajuan)){

					$id_pengajuan = $pengajuan_sppirt->id_pengajuan;

					$this->pengajuan_sppirt_model->update(["status_verifikasi_btp" => null], $id_pengajuan, 'id_pengajuan');
					$this->verifikasi_btp_model->delete($id_pengajuan, "id_pengajuan");

					$Q1 = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$Q2 = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$Q3 = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$saran_btp = $worksheet->getCellByColumnAndRow(5, $row)->getValue();

					$memenuhi_komitmen = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(6, $row)->getValue())));
					$alasan_belum_sesuai = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(7, $row)->getValue())));

					$verifikasi_btp_data = [
						'id_pengajuan'=>$this->security->xss_clean(htmlspecialchars(stripslashes($id_pengajuan))),
						'status_menggunakan_btp'=>$this->security->xss_clean(htmlspecialchars(stripslashes($Q1))),
						'status_btp_sesuai'=>$this->security->xss_clean(htmlspecialchars(stripslashes($Q2))),
						'status_analisis_btp'=>$this->security->xss_clean(htmlspecialchars(stripslashes($Q3))),
						'saran_btp'=>$this->security->xss_clean(htmlspecialchars(stripslashes($saran_btp))),
						'status_verifikasi'=>$this->security->xss_clean(htmlspecialchars(stripslashes($memenuhi_komitmen))),
					];

					$this->verifikasi_btp_model->insert($verifikasi_btp_data);

					if ($memenuhi_komitmen == "1") {

						$this->pengajuan_sppirt_model->update(array('status_verifikasi_btp'=>1), $id_pengajuan,'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$id_pengajuan,
						// 	'type'=>'Verifikasi Label',
						// 	'status'=>'Pemenuhan Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);


					}else{

						$this->pengajuan_sppirt_model->update(array('status_verifikasi_btp'=>0,'alasan_pengembalian'=>$alasan_belum_sesuai), $id_pengajuan,'id_pengajuan');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$id_pengajuan,
						// 	'type'=>'Verifikasi Label',
						// 	'status'=>'Perbaikan Label',
						// 	'msg'=>'Perbaikan Label',
						// );
						// send_notification($data_notification);

					}
					$berhasil++;
				}else if(strlen($no_sppirt)>20){
					$gagal++;
				}

			}

		}

		$this->session->set_flashdata("success", "Proses import verifikasi btp selesai, Berhasil Verifikasi ".$berhasil.", Gagal Verifikasi ".$gagal);
		redirect("backend/import-verifikasi");


	}

	public function import_verifikasi_pkp(){

		$this->load->library('excel');
	
		$file = $_FILES['file'];

		if($file['size']==0){
			$this->session->set_flashdata("error", "File tidak boleh kosong");
			redirect("backend/import-verifikasi");
		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
			$this->session->set_flashdata("error", "Hannya mengizinkan extensi .xls or xlsx'");
			redirect("backend/import-verifikasi");
		} 

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$header = array("NO","NIB","Q1","JADWAL PENYULUHAN","Q2","JADWAL PENYULUHAN","NOMOR SERTIFIKAT");

		$result=array_diff($heading,$header);
		if(count($result)>0){
			$this->session->set_flashdata("error", "Template yang di import tidak sesuai");
			redirect("backend/import-verifikasi");
		}

		$berhasil = 0;
		$gagal = 0;
		foreach ($object->getWorksheetIterator() as $worksheet) {

			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {

				$nib = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(1, $row)->getValue())));
				$user = $this->user_model->find($nib,'nib');

				if(isset($user->nib)){

					$this->user_model->update(["status_verifikasi_pkp" => null], $nib, 'nib');
					$this->verifikasi_pkp_model->delete($nib, "nib");

					$status = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$jadwal = $worksheet->getCellByColumnAndRow(3, $row)->getValue();

					$status_personil = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$jadwal_pkp = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
					$nomor_sertifikat = $worksheet->getCellByColumnAndRow(6, $row)->getValue();

					$verifikasi_pkp_data = [
						'nib'=>$this->security->xss_clean(htmlspecialchars(stripslashes($nib))),
						'status' => $this->security->xss_clean(htmlspecialchars(stripslashes($status))),
						'jadwal' => $this->security->xss_clean(htmlspecialchars(stripslashes($jadwal))),
						'status_personil' => $this->security->xss_clean(htmlspecialchars(stripslashes($status_personil))),
						'jadwal_pkp' => $this->security->xss_clean(htmlspecialchars(stripslashes($jadwal_pkp))),
						'nomor_sertifikat' => $this->security->xss_clean(htmlspecialchars(stripslashes($nomor_sertifikat))),
					];

					$this->verifikasi_pkp_model->insert($verifikasi_pkp_data);

					if ($nomor_sertifikat != "" && $status_personil==1) {

						$this->user_model->update(array('status_verifikasi_pkp'=>1), $nib,'nib');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi PKP',
						// 	'status'=>'Pemenuhan Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);

					}else{

						$this->user_model->update(array('status_verifikasi_pkp'=>0), $nib,'nib');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi PKP',
						// 	'status'=>'Penjadwalan Penyuluhan',
						// 	'msg'=>'Penjadwalan Penyuluhan',
						// );
						// send_notification($data_notification);

					}
					$berhasil++;
				}else{
					$gagal++;
				}

			}

		}

		$this->session->set_flashdata("success", "Proses import verifikasi PKP selesai, Berhasil Verifikasi ".$berhasil.", Gagal Verifikasi ".$gagal);
		redirect("backend/import-verifikasi");


	}

	public function import_verifikasi_cara_pembuatan(){

		$this->load->library('excel');
	
		$file = $_FILES['file'];

		if($file['size']==0){
			$this->session->set_flashdata("error", "File tidak boleh kosong");
			redirect("backend/import-verifikasi");
		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
			$this->session->set_flashdata("error", "Hannya mengizinkan extensi .xls or xlsx'");
			redirect("backend/import-verifikasi");
		} 

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$header = array("NO","NIB","Q1","ALASAN PEMBEKUAN","Q2","ALASAN PEMBEKUAN","Q3","JADWAL PEMERIKSAAN","HASIL PEMERIKSAAN","LEVEL");

		$result=array_diff($heading,$header);
		if(count($result)>0){
			$this->session->set_flashdata("error", "Template yang di import tidak sesuai");
			redirect("backend/import-verifikasi");
		}

		$berhasil = 0;
		$gagal = 0;
		foreach ($object->getWorksheetIterator() as $worksheet) {

			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {

				$nib =  $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(1, $row)->getValue())));
				$user = $this->user_model->find($nib,'nib');

				if(isset($user->nib)){

					$this->user_model->update(["status_dikembalikan" => null], $nib, 'nib');
					$this->verifikasi_cara_pembuatan_model->delete($nib, "nib");

					$Q1 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(2, $row)->getValue())));
					$alasan_pembekuan_1 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(3, $row)->getValue())));

					$Q2 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(4, $row)->getValue())));
					$alasan_pembekuan_2 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(5, $row)->getValue())));

					$Q3 = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(6, $row)->getValue())));
					$jadwal_pemeriksaan = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(7, $row)->getValue())));
					$hasil_pemeriksaan = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(8, $row)->getValue())));
					$level = $this->security->xss_clean(htmlspecialchars(stripslashes($worksheet->getCellByColumnAndRow(9, $row)->getValue())));

					$verifikasi_cara_pembuatan_data = array(
						'nib'=>$nib
					);

					$next = 1;
					if($Q1==1){
						$verifikasi_cara_pembuatan_data['lokasi_produksi'] = 1;
					}else if($Q1==0){
						$next = 0;
						$verifikasi_cara_pembuatan_data['lokasi_produksi'] = 0;
						$verifikasi_cara_pembuatan_data['alasanPembatalan'] = $alasan_pembekuan_1;
						$alasan_pembatalan_cara_pembuatan = $alasan_pembekuan_1;

						$this->user_model->update(array('alasan_pembatalan_cara_pembuatan'=>$alasan_pembatalan_cara_pembuatan,'status_dikembalikan'=>2), $nib,'nib');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi Cara Pembuatan',
						// 	'status'=>'Tidak Memenuhi Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);

					}

					if($Q2==0 && $next==1){
						$verifikasi_cara_pembuatan_data['peralatan_otomatis'] = 0;
					}else if($Q2==1 && $next==1){
						$next = 0;
						$verifikasi_cara_pembuatan_data['peralatan_otomatis'] = 1;
						$verifikasi_cara_pembuatan_data['alasanPembatalan'] = $alasan_pembekuan_2;
						$alasan_pembatalan_cara_pembuatan = $alasan_pembekuan_2;

						$this->user_model->update(array('alasan_pembatalan_cara_pembuatan'=>$alasan_pembatalan_cara_pembuatan,'status_dikembalikan'=>2), $nib,'nib');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi Cara Pembuatan',
						// 	'status'=>'Tidak Memenuhi Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);

					}

					if($Q3==1 && $next==1){
						$verifikasi_cara_pembuatan_data['status'] = 1;
						$verifikasi_cara_pembuatan_data['hasil_pemeriksaan'] = $hasil_pemeriksaan;
						$verifikasi_cara_pembuatan_data['level'] = $level;
					}else if($Q3==0 && $next==1){
						$verifikasi_cara_pembuatan_data['status'] = 0;
						$verifikasi_cara_pembuatan_data['jadwal'] = $jadwal_pemeriksaan;

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi Cara Pembuatan',
						// 	'status'=>'Penjadwalan Pemeriksaan',
						// 	'msg'=>'Penjadwalan Pemeriksaan',
						// );
						// send_notification($data_notification);

					}

					$this->verifikasi_cara_pembuatan_model->insert($verifikasi_cara_pembuatan_data);

					if ($Q3 == 1 && $next==1) {

						$this->user_model->update(array('status_verifikasi_cara_pembuatan'=>1), $nib,'nib');

						//// SEND NOTIFICATION ///
						// $data_notification = array(
						// 	'id'=>$nib,
						// 	'type'=>'Verifikasi Cara Pembuatan',
						// 	'status'=>'Pemenuhan Komitmen',
						// 	'msg'=>'Pemenuhan Komitmen',
						// );
						// send_notification($data_notification);

					}
					$berhasil++;
				}else{
					$gagal++;
				}

			}

		}

		$this->session->set_flashdata("success", "Proses import verifikasi Cara Pembuatan berhasil, Berhasil Verifikasi ".$berhasil.", Gagal Verifikasi ".$gagal);
		redirect("backend/import-verifikasi");


	}

	public function download_template_verifikasi($type){
		
		if($type=='verifikasi-product'){
			$uploadPath = realpath(APPPATH . '../assets/backend/template_import_verifikasi/sampel-import-product.xlsx');
			$data = file_get_contents($uploadPath); 
			force_download('sampel-import-product.xlsx', $data); 
		}else if($type=='verifikasi-label'){
			$uploadPath = realpath(APPPATH . '../assets/backend/template_import_verifikasi/sampel-import-label.xlsx');
			$data = file_get_contents($uploadPath); 
			force_download('sampel-import-label.xlsx', $data); 
		}else if($type=='verifikasi-pkp'){
			$uploadPath = realpath(APPPATH . '../assets/backend/template_import_verifikasi/sampel-import-pkp.xlsx');
			$data = file_get_contents($uploadPath); 
			force_download('sampel-import-pkp.xlsx', $data); 
		}else if($type=='verifikasi-cara-pembuatan'){
			$uploadPath = realpath(APPPATH . '../assets/backend/template_import_verifikasi/sampel-import-cara-pembuatan.xlsx');
			$data = file_get_contents($uploadPath); 
			force_download('sampel-import-cara-pembuatan.xlsx', $data); 
		}else if($type=='verifikasi-btp'){
			$uploadPath = realpath(APPPATH . '../assets/backend/template_import_verifikasi/sampel-import-btp.xlsx');
			$data = file_get_contents($uploadPath); 
			force_download('sampel-import-btp.xlsx', $data); 
		}

	}



}
