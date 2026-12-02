<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PelatihanPkpController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->balai_model = new GeneralModel("tb_balai");
		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kota_model = new GeneralModel("tb_kota");
		$this->kecamatan_model = new GeneralModel("tb_kecamatan");
		$this->desa_model = new GeneralModel("tb_desa");
		$this->penyelenggara_pkp_model = new GeneralModel("tb_penyelenggara_pkp");
		$this->pengajar_model = new GeneralModel("tb_pengajar");
		$this->pelatihan_pkp_model = new GeneralModel("tb_pelatihan_pkp");
		$this->pelatihan_pkp_peserta_model = new GeneralModel("tb_pelatihan_pkp_peserta");
		$this->pelatihan_pkp_pengajar_model = new GeneralModel("tb_pelatihan_pkp_pengajar");
		$this->pimpinan_instansi_model = new GeneralModel("tb_pimpinan_instansi");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');

	}

	public function index()
	{

		$data = [
			'title' => 'Pelatihan PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Pelatihan PKP', 'backend/pelatihan-pkp')
		];

		$prov = $kota = '';

		if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
			$prov = $this->userlog['id_prov'];
			$kota = $this->userlog['id_kota'];
		}

		if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
			$prov = $this->userlog['id_prov'];
		}

		$id_penyelenggara_pkp_org = isset($this->userlog['id_penyelenggara_pkp'])?$this->userlog['id_penyelenggara_pkp']:'';


		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$jadwal_pelatihan = $data['jadwal_pelatihan'] = isset($this->input_data['jadwal_pelatihan'])?$this->input_data['jadwal_pelatihan']:"";
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pelatihan_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
		}
		if($status!=""){
			$query->where('status_pelatihan',$status);
		}
		$total_data = $query->count_all_results();

		$query = $this->pelatihan_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
		}
		if($status!=""){
			$query->where('status_pelatihan',$status);
		}
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$datas = array();
		foreach ($query->get()->result() as $key => $value) {
			$datas[] = $value;
		}
		$data['datas'] = $datas;
		
		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/pelatihan-pkp',$limit,$total_data);
		
		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/pelatihan_pkp/list', $data);

	}

	public function pelaporan()
	{

		$data = [
			'title' => 'Pelaporan',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Pelaporan', 'backend/pelaporan')
		];

		$prov = $kota = '';

		if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
			$prov = $this->userlog['id_prov'];
			$kota = $this->userlog['id_kota'];
		}

		if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
			$prov = $this->userlog['id_prov'];
		}

		$id_penyelenggara_pkp_org = isset($this->userlog['id_penyelenggara_pkp'])?$this->userlog['id_penyelenggara_pkp']:'';


		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$jadwal_pelatihan = $data['jadwal_pelatihan'] = isset($this->input_data['jadwal_pelatihan'])?$this->input_data['jadwal_pelatihan']:"";
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pelatihan_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
		}
		if($status!=""){
			$query->where('status_pelaporan',$status);
		}
		$query->where('status_pelatihan','APPROVED');
		$total_data = $query->count_all_results();

		$query = $this->pelatihan_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
		}
		if($status!=""){
			$query->where('status_pelaporan',$status);
		}
		$query->where('status_pelatihan','APPROVED');

		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$datas = array();
		foreach ($query->get()->result() as $key => $value) {
			$datas[] = $value;
		}
		$data['datas'] = $datas;
		
		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/pelaporan',$limit,$total_data);
		
		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/pelatihan_pkp/list_pelaporan', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Pelatihan PKP',
			'breadcrumb' => breadcrumb('Form Pelatihan PKP', 'backend/pelatihan-pkp'),
			'id_role' => $this->userlog['id_role'],
			'id_penyelenggara_pkp' => $this->userlog['id_penyelenggara_pkp'],
		];

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pelatihan_pkp/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		if (($this->userlog['id_role'] == '10')) {
			$param_data['id_penyelenggara_pkp'] = $this->userlog['id_penyelenggara_pkp'];
		}

		$penyelenggara_pkp = $this->penyelenggara_pkp_model->find($param_data['id_penyelenggara_pkp']);
		$param_data['nama_penyelenggara'] = isset($penyelenggara_pkp->nama_penyelenggara)?$penyelenggara_pkp->nama_penyelenggara:'';
		$param_data['status_pelatihan'] = 'PENDING';

		$id = $this->pelatihan_pkp_model->insert($param_data);

		$query = $this->pengajar_model->source();
		$query->where('id_penyelenggara_pkp',$param_data['id_penyelenggara_pkp']);
		$datas = $query->get()->result();
		$total_pengajar = 0;
		foreach ($datas as $key => $value) {

			if(in_array($value->id, $param_data['id_pengajar'])){

				$total_pengajar++;

				$query = $this->pelatihan_pkp_pengajar_model->source();
				$query->where('id_pengajar', $value->id);
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_pengajar = $query->get()->row();
				if(isset($pelatihan_pkp_pengajar->id)){

				}else{

					$data_pengajar = array(
						'id_penyelenggara_pkp'=>$pelatihan_pkp->id_penyelenggara_pkp,
						'id_pelatihan_pkp'=> $id,
						'id_pengajar'=>$value->id,
					);
					$this->pelatihan_pkp_pengajar_model->insert($data_pengajar);

				}

			}else{

				$this->db->where('id_pengajar', $value->id);
				$this->db->where('id_pelatihan_pkp', $id);
				$this->db->delete('tb_pelatihan_pkp_pengajar');

			}

		}

		$data_pelatihan_pkp = array(
			'total_pengajar'=>$total_pengajar
		);

		$this->pelatihan_pkp_model->update($data_pelatihan_pkp,$id);

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/pelatihan-pkp");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Pelatihan PKP',
			'breadcrumb' => breadcrumb('Form Pelatihan PKP', 'backend/pelatihan-pkp'),
			'id_role' => $this->userlog['id_role'],
			'id_penyelenggara_pkp' => $this->userlog['id_penyelenggara_pkp'],
		];

		$data['data'] = $this->pelatihan_pkp_model->find($id);

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pelatihan_pkp/form', $data);

	}

	public function detail($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Detail Pelatiha PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Detail Pelatiha PKP', 'backend/penyelenggara-pkp')
		];

		$data['data'] = $this->pelatihan_pkp_model->find($id);

		$query = $this->pelatihan_pkp_pengajar_model->source();
		$query->join('tb_pengajar','tb_pengajar.id=tb_pelatihan_pkp_pengajar.id_pengajar');
		$query->where('id_pelatihan_pkp', $id);
		$data['pengajar'] = $query->get()->result();

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('id_pelatihan_pkp', $id);
		$data['peserta'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pelatihan_pkp/detail', $data);

	}

	public function detail_pelaporan($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Detail Pelaporan',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Detail Pelatiha Pelaporan', 'backend/pelaporan')
		];

		$data['data'] = $this->pelatihan_pkp_model->find($id);

		$query = $this->pelatihan_pkp_pengajar_model->source();
		$query->join('tb_pengajar','tb_pengajar.id=tb_pelatihan_pkp_pengajar.id_pengajar');
		$query->where('id_pelatihan_pkp', $id);
		$data['pengajar'] = $query->get()->result();

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('id_pelatihan_pkp', $id);
		$data['peserta'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pelatihan_pkp/detail_pelaporan', $data);

	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;

		if (($this->userlog['id_role'] == '10')) {
			$param_data['id_penyelenggara_pkp'] = $this->userlog['id_penyelenggara_pkp'];
		}

		$penyelenggara_pkp = $this->penyelenggara_pkp_model->find($param_data['id_penyelenggara_pkp']);
		$param_data['nama_penyelenggara'] = isset($penyelenggara_pkp->nama_penyelenggara)?$penyelenggara_pkp->nama_penyelenggara:'';a:'';

		if(isset($_POST['perbaikan'])){
			$param_data['status_pelatihan'] = 'PENDING';
		}

		$query = $this->pengajar_model->source();
		$query->where('id_penyelenggara_pkp',$param_data['id_penyelenggara_pkp']);
		$datas = $query->get()->result();
		$total_pengajar = 0;
		foreach ($datas as $key => $value) {

			if(in_array($value->id, $param_data['id_pengajar'])){

				$total_pengajar++;

				$query = $this->pelatihan_pkp_pengajar_model->source();
				$query->where('id_pengajar', $value->id);
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_pengajar = $query->get()->row();
				if(isset($pelatihan_pkp_pengajar->id)){

				}else{

					$data_pengajar = array(
						'id_penyelenggara_pkp'=>$pelatihan_pkp->id_penyelenggara_pkp,
						'id_pelatihan_pkp'=> $id,
						'id_pengajar'=>$value->id,
					);
					$this->pelatihan_pkp_pengajar_model->insert($data_pengajar);

				}

			}else{

				$this->db->where('id_pengajar', $value->id);
				$this->db->where('id_pelatihan_pkp', $id);
				$this->db->delete('tb_pelatihan_pkp_pengajar');

			}

		}

		$param_data['total_pengajar'] = $total_pengajar;

		$this->pelatihan_pkp_model->update($param_data,$id);

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/pelatihan-pkp");

	}

	public function approve($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data['data'] = $pelatihan_pkp = $this->pelatihan_pkp_model->find($id);
		$penyelenggara_pkp = $penyelenggara_pkp = $this->penyelenggara_pkp_model->find($data['data']->id_penyelenggara_pkp);

		$param_data = $this->input_data;

		$pimpinan_instansi = $this->pimpinan_instansi_model->find($this->userlog['id'],'id_user');
		if(!isset($pimpinan_instansi->id) || empty($pimpinan_instansi->nama)){
			$this->session->set_flashdata("error", "Silakan isi data pimpinan instansi terlebih dahulu");
			redirect("backend/pelatihan-pkp");
		}

		// $this->email->from('sppirtbpom2022@gmail.com', 'SPPIRT');
		// $this->email->to($penyelenggara_pkp->email);
		// $this->email->subject('Pengajuan Disetujui');
		// $html_email = $this->load->view('backend/pelatihan_pkp/email-approve', $data,true);
		// $this->email->message($html_email);
		// if (!$this->email->send(FALSE)) {

		// 	// $errors = $this->email->print_debugger();
    	// 	// print_r($errors);
    	// 	// die();

		// 	$this->session->set_flashdata("error", "Email pemberitahuan gagal terkirim");
		// 	redirect("backend/pelatihan-pkp");
		// } else {
			
			$year = date('Y');

			if($this->userlog['id_role']==1){
				$approved_by_name = 'BPOM PUSAT';
			}else if($this->userlog['id_role']==3){
				$approved_by_name = 'DINKES '.$penyelenggara_pkp->nama_kota;
			}else if($this->userlog['id_role']==5){
				$approved_by_name = 'DINKES '.$penyelenggara_pkp->nama_prov;
			}else if($this->userlog['id_role']==9){
				$balai = $this->balai_model->find($this->userlog['id_balai']);
				$approved_by_name = 'BALAI '.isset($balai->name)?$balai->name:'';
			}

			$user = $this->user_model->find($this->userlog['id'],'id_user');
			$param_data = array(
				'status_pelatihan'=>"APPROVED",
				// 'hasil_evaluasi_dinkes'=>isset($param_data['hasil_evaluasi_dinkes'])?$param_data['hasil_evaluasi_dinkes']:'',
				// 'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'])?$param_data['nomor_rekomendasi']:'',
				'approved_by'=>$this->userlog['id'],
				'approved_by_pic'=>isset($user->pic)?$user->pic:'',
				'nama_pimpinan_instansi'=>isset($pimpinan_instansi->nama)?$pimpinan_instansi->nama:'',
				'nip_pimpinan_instansi'=>isset($pimpinan_instansi->nip)?$pimpinan_instansi->nip:'',
				'nik_pimpinan_instansi'=>isset($pimpinan_instansi->nik)?$pimpinan_instansi->nik:'',
				'jabatan_pimpinan_instansi'=>isset($pimpinan_instansi->jabatan)?$pimpinan_instansi->jabatan:'',
				'pimpinan_instansi'=>isset($user->pic)?$user->pic:'',
				'approved_by_role'=>$this->userlog['id_role'],
				'approved_at'=> date('Y-m-d H:i:s'),
			);
			$this->pelatihan_pkp_model->update($param_data,$id);

			$approved_month = sprintf('%02d',date('m',strtotime($param_data['approved_at'])));

			// $query = $this->pelatihan_pkp_peserta_model->source();
			// $query->where('no_urut_sertifikat',NULL);
			// $query->where('YEAR(created_at)',$year);
			// $query->order_by('no_urut_sertifikat','DESC');
			// $data_pelatihan_pkp_peserta = $query->get()->row();
			// $last_number = isset($data_pelatihan_pkp_peserta->no_urut_sertifikat)?(int)$data_pelatihan_pkp_peserta->no_urut_sertifikat:0;

			// $query = $this->pelatihan_pkp_peserta_model->source();
			// $query->where('id_pelatihan_pkp',$id);
			// $pelatihan_pkp_peserta = $query->get()->result();
			// foreach ($pelatihan_pkp_peserta as $key => $value) {
				
			// 	$last_number = $last_number + 1;
			// 	$no_urut_sertifikat = sprintf('%04d',$last_number);
			// 	$nomor_sertifikat = $penyelenggara_pkp->id_kota.'/'.$no_urut_sertifikat.''.$approved_month.'/'.$year.'/'.$approved_by_name;

			// 	// $nomor_sertifikat = $this->generateRandomString(10);
			// 	$param_data = array(
			// 		'nomor_sertifikat'=>$nomor_sertifikat,
			// 		'no_urut_sertifikat'=>$no_urut_sertifikat,
			// 	);
			// 	$this->pelatihan_pkp_peserta_model->update($param_data,$value->id);

			// }

			$this->session->set_flashdata("success", "Data berhasil disetujui");
			redirect("backend/pelatihan-pkp");

		// }
		
	}

	public function cancel(){

		$param_data = $this->input_data;

		$id = strip_tags($param_data['id_pelatihan_pkp']);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);
		$pelatihan_pkp->alasan_penolakan = $param_data['alasan_penolakan'];
		$data['data'] = $pelatihan_pkp;

		// $this->email->from('sppirtbpom2022@gmail.com', 'SPPIRT');
		// $this->email->to($data['data']->email);

		// $this->email->subject('Pengajuan Disetujui');

		// $data['password'] = $this->generateRandomString(8);
		// $html_email = $this->load->view('backend/pelatihan_pkp/email-reject', $data,true);

		// $this->email->message($html_email);
		// if (!$this->email->send(FALSE)) {

		// 	// $errors = $this->email->print_debugger();
    	// 	// print_r($errors);
    	// 	// die();

		// 	$this->session->set_flashdata("error", "Email pemberitahuan gagal terkirim");
		// 	redirect("backend/pelatihan-pkp");

		// } else {
	
			$param_data['status_pelatihan'] = "REJECTED";
			$param_data['rejected_by'] = "REJECTED";
			$param_data['rejected_at'] = date('Y-m-d H:i:s');
			$this->pelatihan_pkp_model->update($param_data,$id);

			$this->session->set_flashdata("success", "Data berhasil ditolak");
			redirect("backend/pelatihan-pkp");

		// }
		
	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->pelatihan_pkp_peserta_model->delete($id,'id_pelatihan_pkp');
		$this->pelatihan_pkp_pengajar_model->delete($id,'id_pelatihan_pkp');
		$this->pelatihan_pkp_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/pelatihan-pkp");

	}

	public function load_pengajar($id)
	{

		$param_data = $this->input_data;

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);
		
		$id_pengajar = array();
		$query = $this->pelatihan_pkp_pengajar_model->source();
		$query->where('id_pelatihan_pkp', $id);
		$pelatihan_pkp_pengajar = $query->get()->result();
		foreach ($pelatihan_pkp_pengajar as $key => $value) {
			$id_pengajar[] = $value->id_pengajar;
		}

		if($this->userlog['id_role'] == '10') {
			$id_penyelenggara_pkp = $this->userlog['id_penyelenggara_pkp'];
		}else if(($this->userlog['id_role'] == '1' || $this->userlog['id_role'] == '3' || $this->userlog['id_role'] == '5') && isset($param_data['id_penyelenggara_pkp']) && !empty($param_data['id_penyelenggara_pkp'])) {
			$id_penyelenggara_pkp = $param_data['id_penyelenggara_pkp'];
		}else{
			$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);
			$id_penyelenggara_pkp = isset($pelatihan_pkp->id_penyelenggara_pkp)?$pelatihan_pkp->id_penyelenggara_pkp:0;
		}

		$query = $this->pengajar_model->source();
		$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		$datas = $query->get()->result();

		$data_pengajar = array();
		foreach ($datas as $key => $value) {

			$data_pengajar[] = array(
				'id'=>$value->id,
				'nama_pengajar'=>$value->nama_pengajar,
				'pendidikan_pengajar'=>$value->pendidikan_pengajar,
				'checked'=>in_array($value->id, $id_pengajar)?'checked':'',
			);
			
		}

		$result = array('status' => 'success', 'data' => $data_pengajar);
		echo json_encode($result);
	}

	public function update_pengajar()
	{

		$param_data = $this->input_data;

		$id = strip_tags($param_data['id_pelatihan_pkp']);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);

		$query = $this->pengajar_model->source();
		$query->where('id_penyelenggara_pkp',$pelatihan_pkp->id_penyelenggara_pkp);
		$datas = $query->get()->result();
		$total_pengajar = 0;
		foreach ($datas as $key => $value) {

			if(in_array($value->id, $param_data['id_pengajar'])){

				$total_pengajar++;

				$query = $this->pelatihan_pkp_pengajar_model->source();
				$query->where('id_pengajar', $value->id);
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_pengajar = $query->get()->row();
				if(isset($pelatihan_pkp_pengajar->id)){

				}else{

					$data_pengajar = array(
						'id_penyelenggara_pkp'=>$pelatihan_pkp->id_penyelenggara_pkp,
						'id_pelatihan_pkp'=> $id,
						'id_pengajar'=>$value->id,
					);
					$this->pelatihan_pkp_pengajar_model->insert($data_pengajar);

				}

			}else{

				$this->db->where('id_pengajar', $value->id);
				$this->db->where('id_pelatihan_pkp', $id);
				$this->db->delete('tb_pelatihan_pkp_pengajar');

			}

		}

		$data_pelatihan_pkp = array(
			'total_pengajar'=>$total_pengajar
		);

		$this->pelatihan_pkp_model->update($data_pelatihan_pkp,$id);

		$this->session->set_flashdata("success", "Data berhasil update");
		redirect("backend/pelatihan-pkp");


	}

	public function load_peserta($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);

		$id_peserta = array();
		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('id_pelatihan_pkp', $id);
		$pelatihan_pkp_peserta = $query->get()->result();
		foreach ($pelatihan_pkp_peserta as $key => $value) {

			$data_peserta[] = array(
				'id'=>$value->id,
				'id_user'=>$value->id_user,
				'nib'=>$value->nib,
				'nama_pelaku_usaha'=>$value->nama_pelaku_usaha,
				'email'=>$value->email,
				'no_whatsapp'=>$value->no_whatsapp,
				'jabatan'=>$value->jabatan,
				'alamat'=>$value->alamat,
				'hasil_evaluasi'=>$value->hasil_evaluasi,
				'nomor_rekomendasi'=>$value->nomor_rekomendasi,
				'checked'=>'checked',
			);

		}
	
		$result = array('status' => 'success', 'data' => $data_peserta,'pelatihan_pkp'=>$pelatihan_pkp);
		echo json_encode($result);
	}

	public function import_peserta($id){

		ini_set('display_errors', 0);
		
		$this->load->library('excel');
		
		$file = $_FILES['file'];

		if($file['size']==0){

			$result = array('status' => 'error', 'msg' => 'File tidak boleh kosong');
			echo json_encode($result);
			die();

		}else if ($file['type'] != 'application/vnd.ms-excel' && $file['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

			$result = array('status' => 'error', 'msg' => 'Hannya mengizinkan extensi .xls or xlsx');
			echo json_encode($result);
			die();

		} 

		$path = $_FILES["file"]["tmp_name"];
		$object = PHPExcel_IOFactory::load($path);
		$sheet = $object->getSheet(0); 
		$highestColumn = $sheet->getHighestColumn();
		$headings = $sheet->rangeToArray('A1:' . $highestColumn . 1,NULL,TRUE,FALSE);
		$heading = array_pop($headings);
		$header = array("NO","NIB","EMAIL","NO WHATSAPP","NAMA PELAKU USAHA","JABATAN","ALAMAT","HASIL EVALUASI","NOMOR REKOMENDASI");

		$result=array_diff($heading,$header);
		if(count($result)>0){

			$result = array('status' => 'error', 'msg' => 'Template yang di import tidak sesuai');
			echo json_encode($result);
			die();

		}

		$data_peserta = array();
		foreach ($object->getWorksheetIterator() as $worksheet) {

			$highestRow = $worksheet->getHighestRow();
			$highestColumn = $worksheet->getHighestColumn();
			for ($row = 2; $row <= $highestRow; $row++) {

				$nib = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
				$email = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
				$no_whatsapp = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
				$nama = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
				$jabatan = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
				$alamat = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
				$hasil_evaluasi = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
				$nomor_rekomendasi = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
				$user = $this->user_model->find($nib,'nib');
				if(isset($user->nib)){

					$email_ex = (isset($user->email) && !empty($user->email))?$user->email:'';
					$no_whatsapp_ex = (isset($user->no_telp) && !empty($user->no_telp))?$user->no_telp:'';

					$data_peserta[] = array(
						'id_user'=>$user->id_user,
						'nib'=>$user->nib,
						'nama_pelaku_usaha'=>!empty($nama)?$nama:'',
						'email'=>!empty($email)?$email:$email_ex,
						'no_whatsapp'=>!empty($no_whatsapp)?$no_whatsapp:$no_whatsapp_ex,
						'jabatan'=>!empty($jabatan)?$jabatan:'',
						'alamat'=>!empty($alamat)?$alamat:'',
						'hasil_evaluasi'=>!empty($hasil_evaluasi)?$hasil_evaluasi:'',
						'nomor_rekomendasi'=>!empty($nomor_rekomendasi)?$nomor_rekomendasi:'',
						'checked'=>'checked',
					);

				}else if(!empty($email)){

					$data_peserta[] = array(
						'id_user'=>0,
						'nib'=>!empty($nib)?$nib:'',
						'nama_pelaku_usaha'=>!empty($nama)?$nama:'',
						'email'=>!empty($email)?$email:'',
						'no_whatsapp'=>!empty($no_whatsapp)?$no_whatsapp:'',
						'jabatan'=>!empty($jabatan)?$jabatan:'',
						'alamat'=>!empty($alamat)?$alamat:'',
						'hasil_evaluasi'=>!empty($hasil_evaluasi)?$hasil_evaluasi:'',
						'nomor_rekomendasi'=>!empty($nomor_rekomendasi)?$nomor_rekomendasi:'',
						'checked'=>'checked',
					);

				}

			}

		}

		$result = array('status' => 'success', 'msg' => 'Succes','data'=>$data_peserta,'heading'=>$heading);
		echo json_encode($result);


	}

	public function update_peserta()
	{

		$param_data = $this->input_data;

		$id = strip_tags($param_data['id_pelatihan_pkp']);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);
		$penyelenggara_pkp = $this->penyelenggara_pkp_model->find($pelatihan_pkp->id_penyelenggara_pkp);

		$approved_month = sprintf('%02d',date('m',strtotime($pelatihan_pkp->approved_at)));

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('no_urut_sertifikat',NULL);
		$query->where('YEAR(created_at)',$year);
		$query->order_by('no_urut_sertifikat','DESC');
		$data_pelatihan_pkp_peserta = $query->get()->row();
		$last_number = isset($data_pelatihan_pkp_peserta->no_urut_sertifikat)?(int)$data_pelatihan_pkp_peserta->no_urut_sertifikat:0;

		$id_peserta = array();
		$total_peserta = 0;
		foreach ($param_data['id_user'] as $key => $value) {

			$year = date('Y');

			if($pelatihan_pkp->approved_by_role==1){
				$approved_by_name = 'BPOM PUSAT';
			}else if($pelatihan_pkp->approved_by_role==3){
				$approved_by_name = 'DINKES '.$penyelenggara_pkp->nama_kota;
			}else if($pelatihan_pkp->approved_by_role==5){
				$approved_by_name = 'DINKES '.$penyelenggara_pkp->nama_prov;
			}else if($pelatihan_pkp->approved_by_role==9){
				$balai = $this->balai_model->find($this->userlog['id_balai']);
				$approved_by_name = 'BALAI '.isset($balai->name)?$balai->name:'';
			}

			$last_number = $last_number + 1;
			$no_urut_sertifikat = sprintf('%04d',$last_number);
			$nomor_sertifikat = $penyelenggara_pkp->id_kota.'/'.$no_urut_sertifikat.''.$approved_month.'/'.$year.'/'.$approved_by_name;

			$user = $this->user_model->find($value,'id_user');
			if(isset($user->nib)){

				$query = $this->pelatihan_pkp_peserta_model->source();
				$query->where('id_user', $value);
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_peserta = $query->get()->row();
				if(isset($pelatihan_pkp_peserta->id)){

					$data_peserta = array(
						'nama_pelaku_usaha'=>$user->nama_pelaku_usaha,
						'no_whatsapp'=>$user->no_telp,
						'email'=>$user->email,
						'alamat'=>isset($param_data['alamat'][$key])?$param_data['alamat'][$key]:$user->alamat,
						'jabatan'=>isset($param_data['jabatan'][$key])?$param_data['jabatan'][$key]:$user->alamat,
						'hasil_evaluasi'=>isset($param_data['hasil_evaluasi'][$key])?$param_data['hasil_evaluasi'][$key]:NULL,
						'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'][$key])?$param_data['nomor_rekomendasi'][$key]:NULL,
						
					);

					if(empty($pelatihan_pkp_peserta->nomor_sertifikat)){
						$data_peserta['nomor_sertifikat'] = $nomor_sertifikat;
						$data_peserta['no_urut_sertifikat'] = $no_urut_sertifikat;
					}
					$this->pelatihan_pkp_peserta_model->update($data_peserta,$pelatihan_pkp_peserta->id);

					$id_peserta[] = $pelatihan_pkp_peserta->id;

				}else{

					$data_peserta = array(
						'id_penyelenggara_pkp'=>$pelatihan_pkp->id_penyelenggara_pkp,
						'id_pelatihan_pkp'=> $id,
						'id_user'=>$user->id_user,
						'nib'=>$user->nib,
						'nama_pelaku_usaha'=>$user->nama_pelaku_usaha,
						'no_whatsapp'=>$user->no_telp,
						'email'=>$user->email,
						'alamat'=>isset($param_data['alamat'][$key])?$param_data['alamat'][$key]:$user->alamat,
						'jabatan'=>isset($param_data['jabatan'][$key])?$param_data['jabatan'][$key]:$user->alamat,
						'hasil_evaluasi'=>isset($param_data['hasil_evaluasi'][$key])?$param_data['hasil_evaluasi'][$key]:NULL,
						'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'][$key])?$param_data['nomor_rekomendasi'][$key]:NULL,
						'nomor_sertifikat'=>$nomor_sertifikat,
						'no_urut_sertifikat'=>$no_urut_sertifikat,
					);
					$id_peserta[] = $this->pelatihan_pkp_peserta_model->insert($data_peserta);

				}

				$total_peserta++;

			}else{

				$query = $this->pelatihan_pkp_peserta_model->source();
				$query->group_start();
					$query->where('email',$param_data['alamat'][$key]);
					$query->or_where('no_whatsapp',$param_data['no_whatsapp'][$key]);
				$query->group_end();
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_peserta = $query->get()->row();
				if(isset($pelatihan_pkp_peserta->id)){

					$data_peserta = array(
						'nama_pelaku_usaha'=>$param_data['nama_pelaku_usaha'][$key],
						'no_whatsapp'=>$param_data['no_whatsapp'][$key],
						'email'=>$param_data['email'][$key],
						'jabatan'=>isset($param_data['jabatan'][$key])?$param_data['jabatan'][$key]:NULL,
						'alamat'=>isset($param_data['alamat'][$key])?$param_data['alamat'][$key]:NULL,
						'hasil_evaluasi'=>isset($param_data['hasil_evaluasi'][$key])?$param_data['hasil_evaluasi'][$key]:NULL,
						'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'][$key])?$param_data['nomor_rekomendasi'][$key]:NULL,
					);

					if(empty($pelatihan_pkp_peserta->nomor_sertifikat)){
						$data_peserta['nomor_sertifikat'] = $nomor_sertifikat;
						$data_peserta['no_urut_sertifikat'] = $no_urut_sertifikat;
					}
					$this->pelatihan_pkp_peserta_model->update($data_peserta,$pelatihan_pkp_peserta->id);

					$id_peserta[] = $pelatihan_pkp_peserta->id;

				}else{

					$data_peserta = array(
						'id_penyelenggara_pkp'=>$pelatihan_pkp->id_penyelenggara_pkp,
						'id_pelatihan_pkp'=> $id,
						'id_user'=>NULL,
						'nib'=>NULL,
						'nama_pelaku_usaha'=>$param_data['nama_pelaku_usaha'][$key],
						'no_whatsapp'=>$param_data['no_whatsapp'][$key],
						'email'=>$param_data['email'][$key],
						'jabatan'=>isset($param_data['jabatan'][$key])?$param_data['jabatan'][$key]:NULL,
						'alamat'=>isset($param_data['alamat'][$key])?$param_data['alamat'][$key]:NULL,
						'hasil_evaluasi'=>isset($param_data['hasil_evaluasi'][$key])?$param_data['hasil_evaluasi'][$key]:NULL,
						'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'][$key])?$param_data['nomor_rekomendasi'][$key]:NULL,
						'nomor_sertifikat'=>$nomor_sertifikat,
						'no_urut_sertifikat'=>$no_urut_sertifikat,
					);
					$id_peserta[] = $this->pelatihan_pkp_peserta_model->insert($data_peserta);

				}

				$total_peserta++;

			}
		}

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('id_pelatihan_pkp', $id);
		$pelatihan_pkp_peserta = $query->get()->result();
		foreach ($pelatihan_pkp_peserta as $key => $value) {
			if(!in_array($value->id, $id_peserta)){
				$this->pelatihan_pkp_peserta_model->delete($value->id);
			}
		}

		$data_pelatihan_pkp = array(
			'status_pelaporan'=>'PENDING',
			'total_peserta'=>$total_peserta,
			'metode_penyampaian_materi'=>$param_data['metode_penyampaian_materi'],
			'link_materi_wajib'=>$param_data['link_materi_wajib'],
			'link_materi_tambahan'=>$param_data['link_materi_tambahan'],
		);
		$this->pelatihan_pkp_model->update($data_pelatihan_pkp,$id);

		$this->session->set_flashdata("success", "Data berhasil update");
		redirect("backend/pelatihan-pkp");


	}

	public function update_peserta_pelaporan()
	{

		$param_data = $this->input_data;

		$id = strip_tags($param_data['id_pelatihan_pkp']);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp = $this->pelatihan_pkp_model->find($id);
		$penyelenggara_pkp = $this->penyelenggara_pkp_model->find($pelatihan_pkp->id_penyelenggara_pkp);

		$approved_month = sprintf('%02d',date('m',strtotime($pelatihan_pkp->approved_at)));

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->where('no_urut_sertifikat',NULL);
		$query->where('YEAR(created_at)',$year);
		$query->order_by('no_urut_sertifikat','DESC');
		$data_pelatihan_pkp_peserta = $query->get()->row();
		$last_number = isset($data_pelatihan_pkp_peserta->no_urut_sertifikat)?(int)$data_pelatihan_pkp_peserta->no_urut_sertifikat:0;

		$id_peserta = array();
		$total_peserta = 0;
		foreach ($param_data['id_user'] as $key => $value) {

			$user = $this->user_model->find($value,'id_user');
			if(isset($user->nib)){

				
				$query = $this->pelatihan_pkp_peserta_model->source();
				$query->where('id_user', $value);
				$query->where('id_pelatihan_pkp', $id);
				$pelatihan_pkp_peserta = $query->get()->row();
				if(isset($pelatihan_pkp_peserta->id)){

					$data_peserta = array(
						'hasil_evaluasi'=>isset($param_data['hasil_evaluasi'][$key])?$param_data['hasil_evaluasi'][$key]:$user->alamat,
						'nomor_rekomendasi'=>isset($param_data['nomor_rekomendasi'][$key])?$param_data['nomor_rekomendasi'][$key]:$user->alamat,
						
					);
					$this->pelatihan_pkp_peserta_model->update($data_peserta,$pelatihan_pkp_peserta->id);

				}

			}
		}

		$this->session->set_flashdata("success", "Data berhasil update");
		redirect("backend/pelaporan");


	}

	private function generateRandomString($length=10)
	{
		$characters = '0123456789BCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	public function download_template_peserta_pkp(){

		$uploadPath = realpath(APPPATH . '../assets/backend/template_import_peserta/sampel-import-peserta.xlsx');
		$data = file_get_contents($uploadPath); 
		force_download('sampel-import-peserta.xlsx', $data); 


	}





}
