<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SurveiController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->survei_model = new GeneralModel("tb_survei");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');

	}

	public function index()
	{

		$data = [
			'title' => 'Survei',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Survei', 'backend/survei')
		];


		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$data['q'] = $q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->survei_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_survei',$q);
			$query->group_end();
		}
		$total_data = $query->count_all_results();

		$query = $this->survei_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('nama_survei',$q);
			$query->group_end();
		}
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$data['datas'] = $query->get()->result();
		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/survei',$limit,$total_data);
		
		$this->template->load('template/backend', 'backend/survei/list', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Survei',
			'breadcrumb' => breadcrumb('Form Survei', 'backend/survei'),
			'id_role' => $this->userlog['id_role'],
			'id_penyelenggara_pkp' => $this->userlog['id_penyelenggara_pkp'],
		];

		$this->template->load('template/backend', 'backend/survei/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;
		if (($this->userlog['id_role'] == '10')) {
			$param_data['id_penyelenggara_pkp'] = $this->userlog['id_penyelenggara_pkp'];
		}

		$id = $this->survei_model->insert($param_data);

		if($param_data['is_active']==1){
			$this->update_status(encrypt_decrypt('encrypt', $id));
		}else{
			$this->session->set_flashdata("success", "Data berhasil disimpan");
			redirect("backend/survei");
		}

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Survei',
			'breadcrumb' => breadcrumb('Form Survei', 'backend/survei'),
			'id_role' => $this->userlog['id_role'],
		];

		$data['data'] = $this->survei_model->find($id);


		$this->template->load('template/backend', 'backend/survei/form', $data);

	}

	public function update($id_encrypt)
	{

		$id = strip_tags($id_encrypt);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;
		$this->survei_model->update($param_data,$id);

		if($param_data['is_active']==1){
			$this->update_status($id_encrypt);
		}else{
			$this->session->set_flashdata("success", "Data berhasil Update");
			redirect("backend/survei");
		}

	}

	public function update_status($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;
		$param_data['is_active'] = 1;
		$this->survei_model->update($param_data,$id);

		$data = [
			'is_active' => 0
		];

		$this->db->where('id !=', $id);
		$this->db->update('tb_survei', $data);

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/survei");

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->survei_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/survei");

	}


}
