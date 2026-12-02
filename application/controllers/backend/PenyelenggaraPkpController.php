<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PenyelenggaraPkpController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kota_model = new GeneralModel("tb_kota");
		$this->kecamatan_model = new GeneralModel("tb_kecamatan");
		$this->desa_model = new GeneralModel("tb_desa");
		$this->penyelenggara_pkp_model = new GeneralModel("tb_penyelenggara_pkp");
		$this->pengajar_model = new GeneralModel("tb_pengajar");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');

		if($this->userlog['id_role']!=1 && $this->userlog['id_role']!=3 && $this->userlog['id_role']!=5 && $this->userlog['id_role']!=9 && $this->userlog['id_role']!=10){
			redirect('backend/403');
		}

	}

	public function index()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Penyelenggara PKP', 'backend/penyelenggara-pkp')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		if($status!=""){
			$query->where('status',$status);
		}
		$total_data = $query->count_all_results();

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		if($status!=""){
			$query->where('status',$status);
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
		$data['pagination'] = $this->paging_page('backend/penyelenggara-pkp',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/penyelenggara_pkp/list', $data);

	}

	public function pengajuan_all()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Penyelenggara PKP', 'backend/penyelenggara-pkp-all')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		if($status!=""){
			$query->where('status',$status);
		}
		$total_data = $query->count_all_results();

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		if($status!=""){
			$query->where('status',$status);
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
		$data['pagination'] = $this->paging_page('backend/penyelenggara-pkp-all',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/penyelenggara_pkp/list_pengajuan_all', $data);

	}

	public function pengajuan_baru()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Penyelenggara PKP', 'backend/penyelenggara-pkp-baru')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','PENDING');
		$total_data = $query->count_all_results();

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','PENDING');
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
		$data['pagination'] = $this->paging_page('backend/penyelenggara-pkp-baru',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/penyelenggara_pkp/list_pengajuan_baru', $data);

	}

	public function pengajuan_disetujui()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Penyelenggara PKP', 'backend/penyelenggara-pkp-disetujui')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','APPROVED');
		$total_data = $query->count_all_results();

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','APPROVED');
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
		$data['pagination'] = $this->paging_page('backend/penyelenggara-pkp-baru',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/penyelenggara_pkp/list_pengajuan_disetujui', $data);

	}

	public function pengajuan_ditolak()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'id_role' => $this->userlog['id_role'],
			'breadcrumb' => breadcrumb('Penyelenggara PKP', 'backend/penyelenggara-pkp-ditolak')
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
		$q = $data['q'] = isset($this->input_data['q'])?$this->input_data['q']:"";
		$id_penyelenggara_pkp = $data['id_penyelenggara_pkp'] = isset($this->input_data['id_penyelenggara_pkp'])?$this->input_data['id_penyelenggara_pkp']:$id_penyelenggara_pkp_org;
		$id_prov = $data['id_prov'] = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:$prov;
		$id_kota = $data['id_kota'] = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:$kota;
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','REJECTED');
		$total_data = $query->count_all_results();

		$query = $this->penyelenggara_pkp_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('name_penyelenggara',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if(isset($this->userlog['id_balai']) && !empty($this->userlog['id_balai'])){
			$query->where_in('id_kota',$this->userlog['id_balai_detail']);
		}
		if($this->userlog['id_role'] == '10') {
			$query->where_in('id',$id_penyelenggara_pkp);
		}
		$query->where('status','REJECTED');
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
		$data['pagination'] = $this->paging_page('backend/penyelenggara-pkp-ditolak',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/penyelenggara_pkp/list_pengajuan_ditolak', $data);

	}

	public function add()
	{

		$data = [
			'title' => 'Penyelenggara PKP',
			'breadcrumb' => breadcrumb('Form Penyelenggara PKP', 'backend/penyelenggara-pkp')
		];

		$data['redirect'] = $redirect = isset($_GET['redirect'])?$_GET['redirect']:'penyelenggara-pkp';

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->kota_model->source();
		$query->where('id_prov',11);
		$data['kota'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/penyelenggara_pkp/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		$provinsi = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
		$param_data['nama_prov'] = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

		$id = $this->penyelenggara_pkp_model->insert($param_data);

		$this->session->set_flashdata("success", "Data berhasil disimpan");
		redirect("backend/penyelenggara-pkp-baru");

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Penyelenggara PKP',
			'breadcrumb' => breadcrumb('Form Penyelenggara PKP', 'backend/penyelenggara-pkp')
		];

		$data['redirect'] = $redirect = isset($_GET['redirect'])?$_GET['redirect']:'penyelenggara-pkp';

		$data['data'] = $this->penyelenggara_pkp_model->find($id);

		if(isset($data['data']->is_pelatihan) && $data['data']->is_pelatihan==0){

			$query = $this->pengajar_model->source();
			$query->where('id_penyelenggara_pkp',$id);
			$data['pengajar'] = $query->get()->result();

		}

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->kota_model->source();
		$query->where('id_prov',$data['data']->id_prov);
		$data['kota'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/penyelenggara_pkp/form', $data);

	}

	public function detail($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Detail Pengelenggara PKP',
			'breadcrumb' => breadcrumb('Detail Pengelenggara PKP', 'backend/penyelenggara-pkp')
		];

		$data['redirect'] = $redirect = isset($_GET['redirect'])?$_GET['redirect']:'penyelenggara-pkp';

		$data['data'] = $this->penyelenggara_pkp_model->find($id);

		$query = $this->pengajar_model->source();
		$query->where('id_penyelenggara_pkp',$id);
		$data['pengajar'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->kota_model->source();
		$query->where('id_prov',$data['data']->id_prov);
		$data['kota'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/penyelenggara_pkp/detail', $data);
		// $this->load->view('backend/penyelenggara_pkp/email-reject', $data);

	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;

		$provinsi = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
		$param_data['nama_prov'] = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

		$kota = $this->kota_model->find($param_data['id_kota'],'id_kota');
		$param_data['nama_kota'] = isset($kota->nama_kota)?$kota->nama_kota:'';

		$kecamatan = $this->kecamatan_model->find($param_data['id_kecamatan'],'id_kecamatan');
		$param_data['nama_kecamatan'] = isset($kecamatan->nama_kecamatan)?$kecamatan->nama_kecamatan:'';

		$desa = $this->desa_model->find($param_data['id_desa'],'id_desa');
		$param_data['nama_desa'] = isset($desa->nama_desa)?$desa->nama_desa:'';

		$param_data['nama_penyelenggara'] = replace_special_character($param_data['nama_penyelenggara']);
		$param_data['nama_pic'] = replace_special_character($param_data['nama_pic']);
		$param_data['pimpinan_instansi'] = replace_special_character($param_data['pimpinan_instansi']);
		
		if(isset($param_data['perbaikan'])){
			$param_data['status'] = 'PENDING';
		}
		
		$this->penyelenggara_pkp_model->update($param_data,$id);

		// $this->pengajar_model->delete($id,'id_penyelenggara_pkp');

		// if(isset($param_data['nama_pengajar']) && count($param_data['nama_pengajar'])>0){
		// 	foreach ($param_data['nama_pengajar'] as $key => $value) {

		// 		$data_pengajar = array(
		// 			'id_penyelenggara_pkp'=>$id,
		// 			'nama_pengajar'=> isset($param_data['nama_pengajar'][$key])?$param_data['nama_pengajar'][$key]:NULL,
		// 			'pendidikan_pengajar'=>isset($param_data['pendidikan_pengajar'][$key])?$param_data['pendidikan_pengajar'][$key]:NULL,
		// 			'link_ijazah'=>isset($param_data['link_ijazah'][$key])?$param_data['link_ijazah'][$key]:NULL,
		// 			'link_sertifikat'=>isset($param_data['link_sertifikat'][$key])?$param_data['link_sertifikat'][$key]:NULL,
		// 		);
		// 		$this->pengajar_model->insert($data_pengajar);

		// 	}

		// }

		$redirect = isset($_GET['redirect'])?$_GET['redirect']:'penyelenggara-pkp-baru';
		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/".$redirect);

	}

	public function approve($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;

		$data['data'] = $penyelenggara_pkp = $this->penyelenggara_pkp_model->find($id);
		$data['password'] = $this->generateRandomString(12);

		$this->email->from('sppirtbpom2022@gmail.com', 'SPPIRT');
		$this->email->to($data['data']->email);
		$this->email->subject('Pengajuan Disetujui');
		$html_email = $this->load->view('backend/penyelenggara_pkp/email-approve', $data,true);
		$this->email->message($html_email);
		if (!$this->email->send(FALSE)) {

			// $errors = $this->email->print_debugger();
    		// print_r($errors);
    		// die();

			$this->session->set_flashdata("error", "Email pemberitahuan gagal terkirim");
			redirect("backend/penyelenggara-pkp-baru");
		} else {
	
			$param_data_user['id_penyelenggara_pkp'] = $id;
			$param_data_user['id_prov'] = $penyelenggara_pkp->id_prov;
			$param_data_user['id_kota'] = $penyelenggara_pkp->id_kota;
			$param_data_user['id_kecamatan'] = $penyelenggara_pkp->id_kecamatan;
			$param_data_user['id_desa'] = $penyelenggara_pkp->id_desa;
			$param_data_user['alamat'] = $penyelenggara_pkp->alamat;
			$param_data_user['id_role'] = 10;
			$param_data_user['nama'] = $penyelenggara_pkp->nama_penyelenggara;
			$param_data_user['no_telp'] = $penyelenggara_pkp->no_whatsapp;
			$param_data_user['email'] = $penyelenggara_pkp->email;
			$param_data_user['username'] = $penyelenggara_pkp->email;
			$param_data_user['is_active'] = 1;
			$param_data_user['password'] = md5($data['password']);
			$param_data_user['status'] = 'ACTIVE';
			$id_user = $this->user_model->insert($param_data_user);

			$param_data = array(
				'status'=>"APPROVED",
				'id_user'=>$id_user,
				'password'=>$data['password'],
			);
			$this->penyelenggara_pkp_model->update($param_data,$id);

			$redirect = isset($this->input_data['redirect'])?$this->input_data['redirect']:'penyelenggara-pkp-disetujui';

			$this->session->set_flashdata("success", "Data berhasil disetujui");
			redirect("backend/".$redirect);

		}
		
	}

	public function cancel(){

		$param_data = $this->input_data;

		$id = strip_tags($param_data['id_penyelenggara_pkp']);
		$id = encrypt_decrypt('decrypt', $id);

		$penyelenggara_pkp = $this->penyelenggara_pkp_model->find($id);
		$penyelenggara_pkp->alasan_penolakan = $param_data['alasan_penolakan'];
		$data['data'] = $penyelenggara_pkp;

		$this->email->from('sppirtbpom2022@gmail.com', 'SPPIRT');
		$this->email->to($data['data']->email);
		$this->email->subject('Pengajuan Ditolak');
		$html_email = $this->load->view('backend/penyelenggara_pkp/email-reject', $data,true);
		$this->email->message($html_email);
		if (!$this->email->send(FALSE)) {

			// $errors = $this->email->print_debugger();
    		// print_r($errors);
    		// die();

			$this->session->set_flashdata("error", "Email pemberitahuan gagal terkirim");
			redirect("backend/penyelenggara-pkp-baru");

		} else {
	
			$param_data['status'] = "REJECTED";
			$this->penyelenggara_pkp_model->update($param_data,$id);

			$redirect = isset($this->input_data['redirect'])?$this->input_data['redirect']:'penyelenggara-pkp-ditolak';

			$this->session->set_flashdata("success", "Data berhasil ditolak");
			redirect("backend/".$redirect);

		}
		
	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->pengajar_model->delete($id,'id_penyelenggara_pkp');
		$this->penyelenggara_pkp_model->delete($id);

		$redirect = isset($_GET['redirect'])?$_GET['redirect']:'penyelenggara-pkp';

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("backend/".$redirect);

	}

	private function generateRandomString($length=10)
	{
		$characters = '0123456789abcdefghizklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$&%';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}





}
