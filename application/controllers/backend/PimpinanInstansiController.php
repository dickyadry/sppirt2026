<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PimpinanInstansiController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->balai_model = new GeneralModel("tb_balai");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kota_model = new GeneralModel("tb_kota");
		$this->pimpinan_instansi_model = new GeneralModel("tb_pimpinan_instansi");

		$this->userlog = $this->session->userdata('userData');

	}

	public function index()
	{

		$data = [
			'title' => 'Pimpinan Instansi',
			'breadcrumb' => breadcrumb('Pimpinan Instansi', 'backend/pimpinan-instansi')
		];
		
		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:1000;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";

		$id_role = $data['id_role'] = isset($this->input_data['id_role'])?$this->input_data['id_role']:"";
		$id_balai = $data['id_balai'] = isset($this->input_data['id_balai'])?$this->input_data['id_balai']:"";
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		// if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
		// 	$id_prov = $this->userlog['id_prov'];
		// 	$id_kota = $this->userlog['id_kota'];
		// }else if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
		// 	$id_prov = $this->userlog['id_prov'];
		// }else if ($this->userlog['id_role'] == '9') {
		// 	$id_balai = $this->userlog['id_balai'];
		// }

		$query = $this->user_model->source();
		$query->select('
			tb_user.id_user, 
			tb_user.nama, 
			tb_provinsi.nama_prov,
			tb_kota.nama_kota,
		');
		$query->join('tb_pimpinan_instansi','tb_pimpinan_instansi.id_user=tb_user.id_user','left');
		$query->join('tb_provinsi','tb_provinsi.id_prov=tb_user.id_prov','left');
		$query->join('tb_kota','tb_kota.id_kota=tb_user.id_kota','left');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pimpinan_instansi.nama',$q);
				$query->or_like('tb_pimpinan_instansi.nip',$q);
				$query->or_like('tb_pimpinan_instansi.nik',$q);
				$query->or_like('tb_pimpinan_instansi.jabatan',$q);
				$query->or_like('tb_provinsi.nama_prov',$q);
				$query->or_like('tb_kota.nama_kota',$q);
				$query->or_like('tb_user.nama',$q);
			$query->group_end();
		}
		if($id_balai!=""){
			$query->where('tb_user.id_balai',$id_balai);
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}else if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}else if ($this->userlog['id_role'] == '9') {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}
		$query->where_in('tb_user.id_role',array(1,3,5,9));
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('
			tb_user.id_user, 
			tb_user.nama, 
			tb_provinsi.nama_prov,
			tb_kota.nama_kota,
			tb_pimpinan_instansi.nama as nama_pimpinan,
			tb_pimpinan_instansi.nik,
			tb_pimpinan_instansi.nip,
			tb_pimpinan_instansi.jabatan,
		');
		$query->join('tb_pimpinan_instansi','tb_pimpinan_instansi.id_user=tb_user.id_user','left');
		$query->join('tb_provinsi','tb_provinsi.id_prov=tb_user.id_prov','left');
		$query->join('tb_kota','tb_kota.id_kota=tb_user.id_kota','left');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pimpinan_instansi.nama',$q);
				$query->or_like('tb_pimpinan_instansi.nip',$q);
				$query->or_like('tb_pimpinan_instansi.nik',$q);
				$query->or_like('tb_pimpinan_instansi.jabatan',$q);
				$query->or_like('tb_provinsi.nama_prov',$q);
				$query->or_like('tb_kota.nama_kota',$q);
				$query->or_like('tb_user.nama',$q);
			$query->group_end();
		}
		if($id_balai!=""){
			$query->where('tb_user.id_balai',$id_balai);
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if (($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}else if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}else if ($this->userlog['id_role'] == '9') {
			$query->where('tb_user.id_user',$this->userlog['id']);
		}
		$query->where_in('tb_user.id_role',array(1,3,5,9));
		$query->limit($limit,$start);
		$query->order_by('tb_user.created_at','DESC');

		$datas = array();
		$data['datas'] = $query->get()->result();

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/pimpinan-instansi',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$query = $this->role_model->source();
		$query->where_in('id_role',array(1,3,5,9));
		$data['role'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pimpinan_instansi/list', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Pimpinan Instansi',
			'breadcrumb' => breadcrumb('Form Pimpinan Instansi', 'backend/pimpinan-instansi')
		];

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->role_model->source();
		$query->where_in('id_role',array(1,3,5,9));
		$data['role'] = $query->get()->result();

		$balai_detail_arr = array();
		$data['balai_detail'] = json_encode($balai_detail_arr);

		$this->template->load('template/backend', 'backend/pimpinan_instansi/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		$id_role = isset($param_data['id_role'])?$param_data['id_role']:$this->userlog['id_role'];

		$role = $this->role_model->find($id_role,'id_role');
		$param_data['nama_role'] = isset($role->role)?$role->role:NULL;
		$param_data['id_user'] = $this->userlog['id'];
		
		if(isset($role->id_role) && $role->id_role==9){
			
			$balai = $this->balai_model->find($param_data['id_balai']);
			$param_data['nama_balai'] = isset($balai->name)?$balai->name:NULL;

			$prov = $this->provinsi_model->find($balai->id_prov,'id_prov');
			$param_data['nama_prov'] = isset($prov->nama_prov)?$prov->nama_prov:NULL;

		}else if(isset($role->id_role) && $role->id_role==3){

			$prov = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
			$param_data['nama_prov'] = isset($prov->nama_prov)?$prov->nama_prov:NULL;

			$kota = $this->kota_model->find($param_data['id_kota'],'id_kota');
			$param_data['nama_kota'] = isset($kota->nama_kota)?$kota->nama_kota:NULL;

		}else if(isset($role->id_role) && $role->id_role==5){

			$prov = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
			$param_data['nama_prov'] = isset($prov->nama_prov)?$prov->nama_prov:NULL;

		}

		$id = $this->pimpinan_instansi_model->insert($param_data);

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/pimpinan-instansi");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Pimpinan Instansi',
			'breadcrumb' => breadcrumb('Form Pimpinan Instansi', 'backend/pimpinan-instansi')
		];

		$user = $this->user_model->find($id,'id_user');
		$pimpinan_instansi = $this->pimpinan_instansi_model->find($user->id_user,'id_user');

		$user->nama = isset($pimpinan_instansi->nama)?$pimpinan_instansi->nama:'';
		$user->nik = isset($pimpinan_instansi->nik)?$pimpinan_instansi->nik:'';
		$user->nip = isset($pimpinan_instansi->nip)?$pimpinan_instansi->nip:'';
		$user->jabatan = isset($pimpinan_instansi->jabatan)?$pimpinan_instansi->jabatan:'';

		$data['data'] = $user;

		 

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->role_model->source();
		$query->where_in('id_role',array(1,3,5,9));
		$data['role'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pimpinan_instansi/form', $data);


	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$user = $this->user_model->find($id,'id_user');

		$param_data = $this->input_data;
		$param_data['id_user'] = isset($user->id_user)?$user->id_user:NULL;
		
		$role = $this->role_model->find($user->id_role,'id_role');
		$param_data['id_role'] = isset($role->id_role)?$role->id_role:NULL;
		$param_data['nama_role'] = isset($role->role)?$role->role:NULL;

		$param_data['nama'] = replace_special_character($param_data['nama']);
		$param_data['nip'] = replace_special_character($param_data['nip']);
		$param_data['nik'] = replace_special_character($param_data['nik']);
		$param_data['jabatan'] = replace_special_character($param_data['jabatan']);


		$id_role = isset($role->id_role)?$role->id_role:$this->userlog['id_role'];
		if(isset($role->id_role) && $role->id_role==9){

			$balai = $this->balai_model->find($user->id_balai);
			$param_data['id_balai'] = isset($balai->id)?$balai->id:NULL;
			$param_data['nama_balai'] = isset($balai->name)?$balai->name:NULL;

			$prov = $this->provinsi_model->find($balai->id_prov,'id_prov');
			$param_data['id_prov'] = isset($prov->nama_prov)?$prov->id_prov:NULL;
			$param_data['nama_prov'] = isset($prov->id_prov)?$prov->nama_prov:NULL;

		}else if(isset($role->id_role) && $role->id_role==3){

			$prov = $this->provinsi_model->find($user->id_prov,'id_prov');
			$param_data['id_prov'] = isset($prov->nama_prov)?$prov->id_prov:NULL;
			$param_data['nama_prov'] = isset($prov->nama_prov)?$prov->nama_prov:NULL;

			$kota = $this->kota_model->find($user->id_kota,'id_kota');
			$param_data['id_kota'] = isset($kota->id_kota)?$kota->id_kota:NULL;
			$param_data['nama_kota'] = isset($kota->nama_kota)?$kota->nama_kota:NULL;

		}else if(isset($role->id_role) && $role->id_role==5){

			$balai = $this->balai_model->find($user->id_balai);
			$param_data['id_balai'] = isset($balai->id)?$balai->id:NULL;
			$param_data['nama_balai'] = isset($balai->name)?$balai->name:NULL;

			$prov = $this->provinsi_model->find($user->id_prov,'id_prov');
			$param_data['id_prov'] = isset($prov->nama_prov)?$prov->id_prov:NULL;
			$param_data['nama_prov'] = isset($prov->nama_prov)?$prov->nama_prov:NULL;

		}

		$pimpinan_instansi = $this->pimpinan_instansi_model->find($param_data['id_user'],'id_user');
		if(isset($pimpinan_instansi->id)){
			$this->pimpinan_instansi_model->update($param_data,$pimpinan_instansi->id);
		}else{
			$id = $this->pimpinan_instansi_model->insert($param_data);
		}
		

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/pimpinan-instansi");

	}

	public function view($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data['data'] = $this->pimpinan_instansi_model->find($id);

		$c = $this->load->view("contents/pimpinan_instansi/view", $data, true);
		$js = $this->load->view("js/pimpinan_instansi/js_pimpinan_instansi", "", true);
		$this->load_layout($c, $js);

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->pimpinan_instansi_model->delete($id);

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("pimpinan-instansi");

	}





}
