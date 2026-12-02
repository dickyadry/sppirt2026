<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StatistikController extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		//$this->load->model('Dashboard_Model');

		$this->report_penerbitan_sppirt_model = new GeneralModel("tb_report_penerbitan_sppirt");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pelaku_usaha_model = new GeneralModel("tb_pelaku_usaha");
		$this->user_model = new GeneralModel("tb_user");

		$this->userData = $this->session->userdata('userData');

		cekLogin();
	}

	public function index()
	{
		$data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Statistik', 'backend/statistik')
		];

		$data['userData'] = $this->userData;

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$data['tahun'] = $tahun	= isset($this->input_data['tahun']) && !empty($this->input_data['tahun']) ? $this->input_data['tahun'] : "";
		$data['id_prov'] = $id_prov = isset($this->input_data['id_prov']) ? $this->input_data['id_prov'] : "";

		if($this->userData['id_role']==5 || $this->userData['id_role']==8 || $this->userData['id_role']==9 || $this->userData['id_role']==11){
			$id_prov = $this->userData['id_prov'];
		}else{
			$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
		}


		$total_pirt_terbit_data_arr = array();
		$total_usulan_ditolak_data_arr = array();
		$total_usulan_ditangguhkan_data_arr = array();
		$total_usulan_dibatalkan_data_arr = array();
		$lebals = array();
		$datas = array();

		$total_pirt_terbit_data = 0;
		$total_usulan_ditolak_data = 0;
		$total_usulan_ditangguhkan_data = 0;
		$total_usulan_dibatalkan_data = 0;

		$query = $this->provinsi_model->source();
		if($id_prov!=""){
			$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
			$query->where('tb_provinsi.id_prov',$id_prov);
		}
		$provinsi = $query->get()->result();
		foreach ($provinsi as $key => $value) {

			$query = $this->report_penerbitan_sppirt_model->source();
			$query->where('id_prov',$value->id_prov);
			if($id_prov!=""){
				$query->where('id_kota',$value->id_kota);
			}
			if($tahun!=""){
				$query->where('tahun',$tahun);
			}
			$query->select_sum('total_pirt_terbit');
			$query->select_sum('total_usulan_ditolak');
			$query->select_sum('total_usulan_ditangguhkan');
			$query->select_sum('total_usulan_dibatalkan');
			$v = $query->get()->row();
			
			$total_pirt_terbit = isset($v->total_pirt_terbit)?$v->total_pirt_terbit:0;
			$total_usulan_ditolak = isset($v->total_usulan_ditolak)?$v->total_usulan_ditolak:0;
			$total_usulan_ditangguhkan = isset($v->total_usulan_ditangguhkan)?$v->total_usulan_ditangguhkan:0;
			$total_usulan_dibatalkan = isset($v->total_usulan_dibatalkan)?$v->total_usulan_dibatalkan:0;

			$data_statistik = (object)array(
				'total_pirt_terbit'=>$total_pirt_terbit,
				'total_usulan_ditolak'=>$total_usulan_ditolak,
				'total_usulan_ditangguhkan'=>$total_usulan_ditangguhkan,
				'total_usulan_dibatalkan'=>$total_usulan_dibatalkan,
			); 

			if($id_prov!=""){
				$lebals[] = $value->nama_kota;
				$data_statistik->kota = $value->nama_kota;
				$data_statistik->provinsi = $value->nama_prov;
			}else{
				$lebals[] = $value->nama_prov;
				$data_statistik->provinsi = $value->nama_prov;
			}

			$datas[] = $data_statistik;

			$total_pirt_terbit_data_arr[] = $total_pirt_terbit;
			$total_usulan_ditolak_data_arr[] = $total_usulan_ditolak;
			$total_usulan_ditangguhkan_data_arr[] = $total_usulan_ditangguhkan;
			$total_usulan_dibatalkan_data_arr[] = $total_usulan_dibatalkan;

			$total_pirt_terbit_data = $total_pirt_terbit_data + $total_pirt_terbit;
			$total_usulan_ditolak_data = $total_usulan_ditolak_data + $total_usulan_ditolak;
			$total_usulan_ditangguhkan_data = $total_usulan_ditangguhkan_data + $total_usulan_ditangguhkan;
			$total_usulan_dibatalkan_data = $total_usulan_dibatalkan_data + $total_usulan_dibatalkan;
		}

		$data['lebals'] = json_encode($lebals);
		$data['total_pirt_terbit'] = json_encode($total_pirt_terbit_data_arr);
		$data['total_usulan_ditolak'] = json_encode($total_usulan_ditolak_data_arr);
		$data['total_usulan_ditangguhkan'] = json_encode($total_usulan_ditangguhkan_data_arr);
		$data['total_usulan_dibatalkan'] = json_encode($total_usulan_dibatalkan_data_arr);

		$data['datas'] = $datas;
		$data['total_pirt_terbit_data'] = $total_pirt_terbit_data;
		$data['total_usulan_ditolak_data'] = $total_usulan_ditolak_data;
		$data['total_usulan_ditangguhkan_data'] = $total_usulan_ditangguhkan_data;
		$data['total_usulan_dibatalkan_data'] = $total_usulan_dibatalkan_data;

		$this->template->load('template/backend', 'backend/statistik/index', $data);
	}

	public function export_excel()
	{
		$data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Statistik', 'backend/statistik')
		];

		$data['userData'] = $this->userData;

		$data['tahun'] = $tahun	= isset($this->input_data['tahun']) && !empty($this->input_data['tahun']) ? $this->input_data['tahun'] : "";
		$data['id_prov'] = $id_prov	= isset($this->input_data['id_prov']) ? $this->input_data['id_prov'] : "";

		if($this->userData['id_role']==5 || $this->userData['id_role']==8 || $this->userData['id_role']==9 || $this->userData['id_role']==11){
			$id_prov = $this->userData['id_prov'];
		}else{
			$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
		}

		$query = $this->provinsi_model->source();
		if($id_prov!=""){
			$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
			$query->where('tb_provinsi.id_prov',$id_prov);
		}
		$provinsi = $query->get()->result();

		$total_pirt_terbit_data = 0;
		$total_usulan_ditolak_data = 0;
		$total_usulan_ditangguhkan_data = 0;
		$total_usulan_dibatalkan_data = 0;

		foreach ($provinsi as $key => $value) {

			$total_pirt_terbit = 0;
			$total_usulan_ditolak = 0;
			$total_usulan_ditangguhkan = 0;
			$total_usulan_dibatalkan = 0;

			$query = $this->report_penerbitan_sppirt_model->source();
			$query->where('id_prov',$value->id_prov);
			if($id_prov!=""){
				$query->where('id_kota',$value->id_kota);
			}
			if($tahun!=""){
				$query->where('tahun',$tahun);
			}
			$report_penerbitan_sppirt = $query->get()->result();
			foreach ($report_penerbitan_sppirt as $k => $v) {
				
				$v->total_pirt_terbit = isset($v->total_pirt_terbit)?$v->total_pirt_terbit:0;
				$v->total_usulan_ditolak = isset($v->total_usulan_ditolak)?$v->total_usulan_ditolak:0;
				$v->total_usulan_ditangguhkan = isset($v->total_usulan_ditangguhkan)?$v->total_usulan_ditangguhkan:0;
				$v->total_usulan_dibatalkan = isset($v->total_usulan_dibatalkan)?$v->total_usulan_dibatalkan:0;
		
				$total_pirt_terbit = $total_pirt_terbit + $v->total_pirt_terbit;
				$total_usulan_ditolak = $total_usulan_ditolak + $v->total_usulan_ditolak;
				$total_usulan_ditangguhkan = $total_usulan_ditangguhkan + $v->total_usulan_ditangguhkan;
				$total_usulan_dibatalkan = $total_usulan_dibatalkan + $v->total_usulan_dibatalkan;

			}

			$data_statistik = (object)array(
				'total_pirt_terbit'=>$total_pirt_terbit,
				'total_usulan_ditolak'=>$total_usulan_ditolak,
				'total_usulan_ditangguhkan'=>$total_usulan_ditangguhkan,
				'total_usulan_dibatalkan'=>$total_usulan_dibatalkan,
			); 

			if($id_prov!=""){
				$data_statistik->kota = $value->nama_kota;
				$data_statistik->provinsi = $value->nama_prov;
			}else{
				$data_statistik->provinsi = $value->nama_prov;
			}

			$datas[] = $data_statistik;

			$total_pirt_terbit_data = $total_pirt_terbit_data + $total_pirt_terbit;
			$total_usulan_ditolak_data = $total_usulan_ditolak + $total_usulan_ditolak;
			$total_usulan_ditangguhkan_data = $total_usulan_ditangguhkan + $total_usulan_ditangguhkan;
			$total_usulan_dibatalkan_data = $total_usulan_dibatalkan + $total_usulan_dibatalkan;
	
		}

		$data['datas'] = $datas;
		$data['total_pirt_terbit_data'] = $total_pirt_terbit_data;
		$data['total_usulan_ditolak_data'] = $total_usulan_ditolak_data;
		$data['total_usulan_ditangguhkan_data'] = $total_usulan_ditangguhkan_data;
		$data['total_usulan_dibatalkan_data'] = $total_usulan_dibatalkan_data;

		$this->load->view('backend/statistik/export_excel', $data);
	}

}
