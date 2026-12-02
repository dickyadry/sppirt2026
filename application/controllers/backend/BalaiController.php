<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BalaiController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kota_model = new GeneralModel("tb_kota");
		$this->balai_model = new GeneralModel("tb_balai");
		$this->balai_detail_model = new GeneralModel("tb_balai_detail");
		$this->kategori_jenis_pangan_model = new GeneralModel("tb_kategori_jenis_pangan");

		$this->userlog = $this->session->userdata('userData');

	}

	public function index()
	{

		$data = [
			'title' => 'Balai',
			'breadcrumb' => breadcrumb('Balai', 'backend/balai')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->balai_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		$total_data = $query->count_all_results();

		$query = $this->balai_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$datas = array();
		foreach ($query->get()->result() as $key => $value) {

			$query = $this->balai_detail_model->source();
			if($id_kota!=""){
				$query->where('id_kota',$id_kota);
			}
			$query->where('id_balai',$value->id);
			$value->balai_detail = $query->get()->result();

			$datas[] = $value;
		}
		$data['datas'] = $datas;
		
		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/balai',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/balai/list', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Balai',
			'breadcrumb' => breadcrumb('Form Balai', 'backend/balai')
		];

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->kota_model->source();
		$query->where('id_prov',11);
		$data['kota'] = $query->get()->result();

		$balai_detail_arr = array();
		$data['balai_detail'] = json_encode($balai_detail_arr);

		$this->template->load('template/backend', 'backend/balai/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		$provinsi = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
		$param_data['nama_prov'] = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

		$id = $this->balai_model->insert($param_data);

		if(isset($this->input_data['id_kota'])){
			foreach($this->input_data['id_kota'] as $key=>$value){

				$id_kota = isset($this->input_data['id_kota'][$key])?$this->input_data['id_kota'][$key]:null;

				$kota = $this->kota_model->find($id_kota,'id_kota');
				$nama_kota = isset($kota->nama_kota)?$kota->nama_kota:null;

				$balai_detail_data = array(
					'id_balai'=>$id,
					'id_prov'=>$param_data['id_prov'],
					'id_kota'=>$this->input_data['id_kota'][$key],
					'nama'=>$nama_kota,
				);

				$this->balai_detail_model->insert($balai_detail_data);
					
			}
		}

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/balai");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Balai',
			'breadcrumb' => breadcrumb('Form Balai', 'backend/balai')
		];

		$data['data'] = $this->balai_model->find($id);

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$balai_detail_arr = array();
		$query = $this->balai_detail_model->source();
		$query->where('id_balai',$id);
		$balai_detail = $query->get()->result();
		foreach ($balai_detail as $key => $value) {

			$balai_detail_arr[] = $value->id_kota;

		}
		// $data['balai_detail'] = $balai_detail_arr;
		$data['balai_detail'] = json_encode($balai_detail_arr);

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->kota_model->source();
		$query->where('id_prov',$data['data']->id_prov);
		$data['kota'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/balai/form', $data);


	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;
		$this->balai_model->update($param_data,$id);

		$this->balai_detail_model->delete($id,'id_balai');
		if(isset($this->input_data['id_kota'])){
			foreach($this->input_data['id_kota'] as $key=>$value){

				$id_kota = isset($this->input_data['id_kota'][$key])?$this->input_data['id_kota'][$key]:null;

				$kota = $this->kota_model->find($id_kota,'id_kota');
				$nama_kota = isset($kota->nama_kota)?$kota->nama_kota:null;

				$balai_detail_data = array(
					'id_balai'=>$id,
					'id_prov'=>$param_data['id_prov'],
					'id_kota'=>$this->input_data['id_kota'][$key],
					'nama'=>$nama_kota,
				);
				$this->balai_detail_model->insert($balai_detail_data);
					
			}
		}

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/balai");

	}

	public function view($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$data['data'] = $this->balai_model->find($id);

		$query = $this->balai_detail_model->source();
		$query->where('id_balai',$id);
		$data['balai_detail'] = $query->get()->result();
		
		$c = $this->load->view("contents/balai/view", $data, true);
		$js = $this->load->view("js/balai/js_balai", "", true);
		$this->load_layout($c, $js);

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->balai_detail_model->delete($id,'id_balai');
		$this->balai_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/balai");

	}





}
