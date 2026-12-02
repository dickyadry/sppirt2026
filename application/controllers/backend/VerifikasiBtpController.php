<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VerifikasiBtpController extends MY_Controller {

	public function __construct(){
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


		$this->userlog = $this->session->userdata('userData');

	}

	public function index()
	{

		$data = [
			'title' => 'Verifikasi BTP',
			'breadcrumb' => breadcrumb('Verifikasi BTP', 'backend/verifikasi-btp')
		];

		$prov = $kota = '';

		if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
			$prov = $this->userlog['id_prov'];
			$kota = $this->userlog['id_kota'];
		}

		if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')  || ($this->userlog['id_role'] == '9') || ($this->userlog['id_role'] == '11')) {
			$prov = $this->userlog['id_prov'];
		}

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$limitExportsAll = isset($this->input_data['limit'])?$this->input_data['limit']:100;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = isset($this->input_data['status'])?$this->input_data['status']:"3";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		/*
			STATUS
			0 = Verifikasi Belum Lengkap
			1 = Sudah Diverifikasi
			2 = Verifikasi Belum Memenuhi Komitmen
			3 = Menunggu Verifikasi (default value)
			4 = Pengajuan Pembatalan ke PTSP
			5 = Akun Dibekukan
			6 = Verifikasi Ulang
		*/

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.menggunakan_btp, tb_pengajuan_sppirt.status_verifikasi_btp, tb_pengajuan_sppirt.status_verifikasi_btp, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, id_kota, id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if($status!=4){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_btp',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_btp',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_btp',$status);
			}
		}
		$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
		$query->where('status_ptsp_product',NULL); //filter kalau statusnya dibatalkan, produknya ga muncul di verifikasi label lagi
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.menggunakan_btp, tb_pengajuan_sppirt.status_verifikasi_btp, tb_pengajuan_sppirt.status_verifikasi_btp, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, id_kota, id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if($status!=4){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_btp',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_btp',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_btp',$status);
			}
		}
		
		$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
		$query->where('status_ptsp_product',NULL); //filter kalau statusnya dibatalkan, produknya ga muncul di verifikasi label lagi
		
		if(isset($_GET['export']) && $_GET['export']=true){
			

			if($status == 4 && $id_prov == "" && $id_prov == ""){
				$query->limit($limitExportsAll,$start);	
				$query->order_by('created_at','DESC');
				$verifikasi_produk = $query->get()->result();
				$datas = array();
				foreach ($verifikasi_produk as $key => $value) {
	
					$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
					$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
					$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
					$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
					$datas[] = $value;
				}
				$data['datas'] = $datas;
	
	
				$this->load->view('backend/verifikasi_btp/export', $data);
			} else {
				$query->order_by('created_at','DESC');
				$verifikasi_produk = $query->get()->result();
				$datas = array();
				foreach ($verifikasi_produk as $key => $value) {
	
					$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
					$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
					$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
					$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
					$datas[] = $value;
				}
				$data['datas'] = $datas;
	
	
				$this->load->view('backend/verifikasi_btp/export', $data);	
			}
		}else{
			$query->limit($limit,$start);
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {

				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

				$datas[] = $value;
			}
			$data['datas'] = $datas;

			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/verifikasi-btp',$limit,$total_data);
			
			$query = $this->provinsi_model->source();
			$data['provinsi'] = $query->get()->result();

			$this->template->load('template/backend', 'backend/verifikasi_btp/list', $data);

		}

	}

	public function verifikasi($id){
		
		$id = strip_tags($id);
		$id_pengajuan = encrypt_decrypt('decrypt', $id);

		$this->db->select('tb_pengajuan_sppirt.no_sppirt, tb_pengajuan_sppirt.no_sppirt_lama, tb_pengajuan_sppirt.status_ptsp_product, tb_pengajuan_sppirt.menggunakan_btp, tb_pengajuan_sppirt.status_verifikasi_btp, nama_produk_pangan,nib,tb_input_label_produk.*, tb_kategori_jenis_pangan.*,tb_jenis_pangan.*,tb_input_data_produk.*,tb_pengajuan_sppirt.id_pengajuan as id, tb_jenis_kemasan.nama_kemasan, upload_rancangan, tb_proses_produksi.nama_proses_produksi as proses_produksi, tb_verifikasi_btp.*')
			->join('tb_verifikasi_btp','tb_pengajuan_sppirt.id_pengajuan = tb_verifikasi_btp.id_pengajuan', 'LEFT')
			->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
			->join('tb_input_label_produk', 'tb_input_label_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
			->join('tb_jenis_pangan', 'tb_jenis_pangan.id_jenis_pangan = tb_input_data_produk.id_jenis_pangan')
			->join('tb_kategori_jenis_pangan', 'tb_jenis_pangan.id_kategori_jenis_pangan = tb_kategori_jenis_pangan.id_kategori_jenis_pangan')
			->join('tb_jenis_kemasan', 'tb_input_data_produk.id_jenis_kemasan = tb_jenis_kemasan.id_jenis_kemasan')
			->join('tb_proses_produksi','tb_proses_produksi.id_proses_produksi=tb_input_data_produk.id_proses_produksi')
			->where('tb_pengajuan_sppirt.id_pengajuan', $id_pengajuan);
		$verifikasi = $this->db->get('tb_pengajuan_sppirt')->row_array();

		$data = [
			'title' => 'Verifikasi PIRT',
			'jenis_pangan' => $this->kategori_jenis_pangan_model->list('deleted_at', null),
			'breadcrumb' => breadcrumb('Verifikasi PIRT', 'backend/verifikasi-produk/form-verifikasi-btp'),
			'data' => $verifikasi,
		];

		$data['kategori'] = $this->db->get_where("tb_kategori_btp", ["deleted_at" => null])->result();		
		$this->template->load('template/backend', 'backend/verifikasi_btp/form-verifikasi-btp', $data);	

	}

	function prosesVerifikasi()
	{

		if ($this->input->is_ajax_request()) {
			$id_pengajuan = encrypt_decrypt("decrypt", $this->input->post('id_pengajuan'));
			$where = ['id_pengajuan' => $id_pengajuan];

			$validate = $this->_validation();
			$jenis = $this->input->post('jenis');

			$return	= $this->cekForm();
			if ($return == null) {
				$response = [
					'errors' => "Form Error",
					'status' => false,
					'alert' => 'Data saran BTP belum terisi'
				];

				echo json_encode($response);
				exit;
			}

			$data 	= $return[0];
			$table	= $return[1];
			$cek 	= $this->db->get_where($table, $where)->row();

			if ($validate) {
				if ($cek) {
					$this->db->update($table, $data, $where);

					$data_pengajuan = array(
						'status_verifikasi_btp'=>$this->input->post('status_verifikasi'),
						'tanggal_verifikasi_btp'=>$this->input->post('status_verifikasi') == 1 ? date("Y-m-d H:i:d") : null,
						'alasan_pengembalian'=>$this->input->post('alasan_pengembalian')
					);

					$this->db->update('tb_pengajuan_sppirt', $data_pengajuan, $where);
				} else {
					$data['id_pengajuan'] = $id_pengajuan;
					$this->db->insert($table, $data);

					$data_pengajuan = array(
						'status_verifikasi_btp'=>$this->input->post('status_verifikasi'),
						'tanggal_verifikasi_btp'=>$this->input->post('status_verifikasi') == 1 ? date("Y-m-d H:i:d") : null,
						'alasan_pengembalian'=>$this->input->post('alasan_pengembalian')
					);
					$this->db->update('tb_pengajuan_sppirt', $data_pengajuan, $where);
				}

				if ($this->input->post('status_verifikasi') == "1") {
					$response = [
						'status' => true,
						'alert' => 'Proses verifikasi berhasil <br><b>Telah memenuhi komitmen</b>'
					];

					//// SEND NOTIFICATION ///
					$data_notification = array(
						'id'=>$id_pengajuan,
						'type'=>'Verifikasi BTP',
						'status'=>'Pemenuhan Komitmen',
						'msg'=>'Pemenuhan Komitmen',
					);
					send_notification($data_notification);

				}else{
					$response = [
						'status' => true,
						'alert' => 'Proses verifikasi berhasil<br> <b><i>Tidak memenuhi komitmen</i></b>'
					];

					//// SEND NOTIFICATION ///
					$data_notification = array(
						'id'=>$id_pengajuan,
						'type'=>'Verifikasi BTP',
						'status'=>'Perbaikan BTP',
						'msg'=>'Perbaikan BTP',
					);

					send_notification($data_notification);
				}

		
				
			} else {
				$response = [
					'errors' => getErrorValidation(),
					'status' => false,
					'alert' => 'Status verifikasi Masih ada yang belum dipilih'
				];
			}

			echo json_encode($response);
		} else {
			$data = [
				'title' => 'Access Denied',
				'breadcrumb' => breadcrumb('Access Denied', 'backend/Dashboard')
			];
			$this->template->load('template/backend', 'errors/403', $data);
		}
	}


	function cekForm()
	{
		$menggunakan_btp = $this->input->post('menggunakan_btp', true) ?? 0;
		$btp_sesuai = $this->input->post('btp_sesuai', true) ?? 0;
		$analisis_btp = $this->input->post('analisis_btp', true) ?? 0;
		$saran_btp = $this->input->post('saran_btp', true);

		$arrayCheck= [$menggunakan_btp, $btp_sesuai];

		$table = 'tb_verifikasi_btp';
		$data = [
			'status_menggunakan_btp' => $menggunakan_btp,
			'status_btp_sesuai' => $btp_sesuai,
			'status_analisis_btp' => $analisis_btp,
		];

		if (is_array($saran_btp)) {			
			foreach ($saran_btp as $key => $saran) {
				if ((!isset($saran["id_btp"]) || empty($saran["id_btp"])) || (!isset($saran["berat"]) || empty($saran["berat"]))) return null;
			}
			
			$saran_btp = implode(
				",",
				array_map(
					function($item) {
						unset($item["id_kategori_btp"]);
						return implode(":", $item);
					},
					$saran_btp
				)
			);
			$data["saran_btp"] = $saran_btp;
		}

		if ($analisis_btp == '0') {
			$arrayCheck[] = $saran_btp;
		} else if ($analisis_btp == null) {
			$arrayCheck[] = $analisis_btp;
		}

		$cekValue = true;
		foreach ($arrayCheck as $key => $value) {
			if ($value == null) {
				$cekValue = false;
			}
		}

		if ($cekValue) {
			$data['status_verifikasi'] = '1';
		} else{
			$data['status_verifikasi'] = '0';
		}

		return [$data, $table];
	}

	function _validation()
	{
		$input = $this->input->post();
		$analisis_btp = $this->input->post('analisis_btp');

		if ($analisis_btp == 1) {
			if (is_array($input["saran_btp"]) === false) return false;
			foreach ($input["saran_btp"] as $key => $value) {
				if ($value["id_btp"] == "" || $value["berat"] == "") return false;
			}
		}

		$this->form_validation->set_rules('menggunakan_btp', 'Menggunakan BTP', 'xss_clean|trim|required', rules());
		if ($input["menggunakan_btp"] == 1) {
			$this->form_validation->set_rules('btp_sesuai', 'BTP Sesuai', 'xss_clean|trim|required', rules());
			$this->form_validation->set_rules('analisis_btp', 'Analisis Jumlah BTP', 'xss_clean|trim|required', rules());
		}
		
        $this->form_validation->set_error_delimiters('', '');
		return $this->form_validation->run();
	}

	public function pemenuhan_komitmen($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pambatalan_data = array(
			'status_verifikasi_product'=>"1",
		);
		$this->pengajuan_sppirt_model->update($pambatalan_data,$id,'id_pengajuan');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Label',
			'status'=>'Pemenuhan Komitmen',
			'msg'=>'Pemenuhan Komitmen',
		);
		send_notification($data_notification);
				
		$this->session->set_flashdata("success", "Pemenuhan komitmen berhasil");
		redirect("backend/verifikasi-produk");
	}

	public function reset_verifikasi($id_pengajuan)
	{
		$id_pengajuan = encrypt_decrypt('decrypt', $id_pengajuan);
		try {
			$this->pengajuan_sppirt_model->update(["status_verifikasi_btp" => null, "tanggal_verifikasi_btp" => null], $id_pengajuan, 'id_pengajuan');

			$this->session->set_flashdata("success", "Reset verifikasi berhasil");
			redirect("backend/verifikasi-btp");
		} catch (Exception $e) {
			$this->session->set_flashdata("error", "Gagal reset verifikasi");
			redirect("backend/verifikasi-btp");
		}
	}

}
