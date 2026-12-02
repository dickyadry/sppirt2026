<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class PesertaPkpController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->pelatihan_pkp_model = new GeneralModel("tb_pelatihan_pkp");
		$this->penyelenggara_pkp_model = new GeneralModel("tb_penyelenggara_pkp");
		$this->pelatihan_pkp_peserta_model = new GeneralModel("tb_pelatihan_pkp_peserta");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');

	}

	public function index()
	{

		$data = [
			'title' => 'Peserta PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Peserta PKP', 'backend/peserta-pkp')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$jadwal_pelatihan = $data['jadwal_pelatihan'] = isset($this->input_data['jadwal_pelatihan'])?$this->input_data['jadwal_pelatihan']:"";

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->select('tb_pelatihan_pkp_peserta.*, tb_pelatihan_pkp.jadwal_penyelenggaraan, tb_pelatihan_pkp.nama_kegiatan, tb_penyelenggara_pkp.nama_penyelenggara');
		$query->join('tb_penyelenggara_pkp','tb_penyelenggara_pkp.id=tb_pelatihan_pkp_peserta.id_penyelenggara_pkp');
		$query->join('tb_pelatihan_pkp','tb_pelatihan_pkp.id=tb_pelatihan_pkp_peserta.id_pelatihan_pkp');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pelatihan_pkp.nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('tb_pelatihan_pkp_peserta.id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
		}
		
		$total_data = $query->count_all_results();

		$query = $this->pelatihan_pkp_peserta_model->source();
		$query->select('tb_pelatihan_pkp_peserta.*, tb_pelatihan_pkp.jadwal_penyelenggaraan, tb_pelatihan_pkp.nama_kegiatan, tb_penyelenggara_pkp.nama_penyelenggara');
		$query->join('tb_penyelenggara_pkp','tb_penyelenggara_pkp.id=tb_pelatihan_pkp_peserta.id_penyelenggara_pkp');
		$query->join('tb_pelatihan_pkp','tb_pelatihan_pkp.id=tb_pelatihan_pkp_peserta.id_pelatihan_pkp');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pelatihan_pkp.nama_kegiatan',$q);
			$query->group_end();
		}
		if($id_penyelenggara_pkp!=""){
			$query->where('tb_pelatihan_pkp_peserta.id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		if($jadwal_pelatihan!=""){
			$query->where('tb_pelatihan_pkp.jadwal_penyelenggaraan',$jadwal_pelatihan);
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
		$data['pagination'] = $this->paging_page('backend/peserta-pkp',$limit,$total_data);
		
		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/peserta_pkp/list', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Peserta PKP',
			'breadcrumb' => breadcrumb('Form Peserta PKP', 'backend/peserta-pkp')
		];

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/peserta_pkp/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		$id = $this->pelatihan_pkp_peserta_model->insert($param_data);

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/peserta-pkp");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Pelatihan PKP',
			'breadcrumb' => breadcrumb('Form Peserta PKP', 'backend/peserta-pkp')
		];

		$data['data'] = $this->pelatihan_pkp_peserta_model->find($id);

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/peserta_pkp/form', $data);

	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;

		$this->pelatihan_pkp_peserta_model->update($param_data,$id);

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/peserta-pkp");

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pelatihan_pkp_peserta = $this->pelatihan_pkp_peserta_model->find($id);
		$pelatihan_pkp = $this->pelatihan_pkp_model->find($pelatihan_pkp_peserta->id_pelatihan_pkp);

		$data_pelatihan_pkp = array(
			'total_peserta'=>$pelatihan_pkp->total_peserta - 1,
		);
		$this->pelatihan_pkp_model->update($data_pelatihan_pkp,$pelatihan_pkp_peserta->id_pelatihan_pkp);

		$this->pelatihan_pkp_peserta_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/peserta-pkp");

	}

	public function sertifikat($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);
		
		$pelatihan_pkp_peserta = $this->pelatihan_pkp_peserta_model->find($id);
		$data['data'] = $pelatihan_pkp_peserta;

		if(isset(($data['data']->nomor_sertifikat)) && !empty($data['data']->nomor_sertifikat)){

			$data['pelatihan_pkp'] = $this->pelatihan_pkp_model->find($pelatihan_pkp_peserta->id_pelatihan_pkp);
			$data['penyelenggara_pkp'] = $this->penyelenggara_pkp_model->find($pelatihan_pkp_peserta->id_penyelenggara_pkp);

			include APPPATH.'../application/libraries/phpqrcode/qrlib.php'; 

			$dir = APPPATH.'../assets/backend/public/qrcode';
			if (!file_exists($dir))
	    		mkdir($dir);

			$encrypt_nomor_sertifikat = encrypt_decrypt('encrypt',$data['data']->nomor_sertifikat);
			$codeContents = base_url().'sertifikat/verifikasi/'.$encrypt_nomor_sertifikat;
			
			QRcode::png($codeContents,$dir."/".encrypt_decrypt('encrypt',$data['data']->nomor_sertifikat).".png", QR_ECLEVEL_L, 4); 

			// $html = $this->load->view("backend/peserta_pkp/sertifikat", $data);
			$html = $this->load->view("backend/peserta_pkp/sertifikat", $data, true);

			$options = new Options();
			$options->setChroot(PATH_ROOT);
			$options->set('isRemoteEnabled', TRUE);
			$dompdf = new Dompdf($options);
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'landscape');
			$dompdf->render();
			$dompdf->stream('sertifikat.pdf', array("Attachment" => false));

		}else{

			redirect("backend/404");

		}



	}




}
