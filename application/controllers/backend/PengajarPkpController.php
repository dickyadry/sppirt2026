<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PengajarPkpController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->penyelenggara_pkp_model = new GeneralModel("tb_penyelenggara_pkp");
		$this->pengajar_model = new GeneralModel("tb_pengajar");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');

	}

	public function index()
	{

		$data = [
			'title' => 'Tenaga Pengajar',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Tenaga Pengajar', 'backend/pengajar-pkp')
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

		$query = $this->pengajar_model->source();
		$query->select('tb_pengajar.*, tb_penyelenggara_pkp.nama_penyelenggara');
		$query->join('tb_penyelenggara_pkp','tb_penyelenggara_pkp.id=tb_pengajar.id_penyelenggara_pkp');
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
		}
		
		$total_data = $query->count_all_results();

		$query = $this->pengajar_model->source();
		$query->select('tb_pengajar.*, tb_penyelenggara_pkp.nama_penyelenggara');
		$query->join('tb_penyelenggara_pkp','tb_penyelenggara_pkp.id=tb_pengajar.id_penyelenggara_pkp');
		if($id_penyelenggara_pkp!=""){
			$query->where('id_penyelenggara_pkp',$id_penyelenggara_pkp);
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
		$data['pagination'] = $this->paging_page('backend/pengajar-pkp',$limit,$total_data);
		
		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pengajar_pkp/list', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Tenaga Pengajar',
			'breadcrumb' => breadcrumb('Form Tenaga Pengajar', 'backend/pengajar-pkp'),
			'id_role' => $this->userlog['id_role'],
			'id_penyelenggara_pkp' => $this->userlog['id_penyelenggara_pkp'],
		];

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pengajar_pkp/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;
		if (($this->userlog['id_role'] == '10')) {
			$param_data['id_penyelenggara_pkp'] = $this->userlog['id_penyelenggara_pkp'];
		}

		$id = $this->pengajar_model->insert($param_data);

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/pengajar-pkp");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Pelatihan PKP',
			'breadcrumb' => breadcrumb('Form Tenaga Pengajar', 'backend/pengajar-pkp'),
			'id_role' => $this->userlog['id_role'],
			'id_penyelenggara_pkp' => $this->userlog['id_penyelenggara_pkp'],
		];

		$data['data'] = $this->pengajar_model->find($id);

		$query = $this->penyelenggara_pkp_model->source();
		$data['penyelenggara_pkp'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pengajar_pkp/form', $data);

	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		if (($this->userlog['id_role'] == '10')) {
			$param_data['id_penyelenggara_pkp'] = $this->userlog['id_penyelenggara_pkp'];
		}
		
		$param_data = $this->input_data;

		$this->pengajar_model->update($param_data,$id);

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/pengajar-pkp");

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->pengajar_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/pengajar-pkp");

	}


}
