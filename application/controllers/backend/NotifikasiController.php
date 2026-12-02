<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class NotifikasiController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kota_model = new GeneralModel("tb_kota");
		$this->kecamatan_model = new GeneralModel("tb_kecamatan");
		$this->desa_model = new GeneralModel("tb_desa");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");

		$this->userlog = $this->session->userdata('userData');

		// header('Content-type: application/json');

	}

	public function index()
	{



		if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
			$prov = $this->userlog['id_prov'];
		}

		if (($this->userlog['id_role'] == '2') || ($this->userlog['id_role'] == '8')) {
			$prov = $this->userlog['id_prov'];
		}

		$today = date('Y-m-d');
		$tanggal_2 = new DateTime($today);
		
		$last_1month = date('Y-m-d', strtotime("-1 months", strtotime($today)));
		$last_3month = date('Y-m-d', strtotime("-3 months", strtotime($today)));

		if($this->userlog['id_role']==2){
			
			$query = $this->pengajuan_sppirt_model->source();
			$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.nama_pelaku_usaha, tb_pengajuan_sppirt.nama_usaha, tb_pengajuan_sppirt.nama_produk_pangan, tb_pengajuan_sppirt.created_at');

			if(($this->userlog['id_role'] == '3') || ($this->userlog['id_role'] == '4')) {
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$this->userlog['id_prov']);
				$query->where('tb_user.id_kota',$this->userlog['id_kota']);
			}else if (($this->userlog['id_role'] == '5') || ($this->userlog['id_role'] == '8')) {
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$this->userlog['id_prov']);
			}else if (($this->userlog['id_role'] == '2')) {
				$query->where('id_user',$this->userlog['id']);
			}

			$query->where('status_pengajuan','1');
			$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$last_1month);
			$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$last_3month);
			$pengajuan_sppir = $query->get()->result();
			$penangguhan_arr = array();
			foreach ($pengajuan_sppir as $key => $value) {

				$tanggal_penangguhan = date('Y-m-d', strtotime($value->created_at));
				$tanggal_1  = new DateTime($tanggal_penangguhan);
				$selisih  = $tanggal_1->diff($tanggal_2);
				$value->lama_penangguhan = $selisih->m.' Bulan '.$selisih->d.' Hari';
				$value->link_perbaikan = base_url().'backend/irtp/'.encrypt_decrypt('encrypt',$value->id_pengajuan);
				$penangguhan_arr[] = $value;

			}

			$response = array('status' => 'success', 'data'=>$penangguhan_arr, 'total_data'=>count($penangguhan_arr));

		}else{

			$response = array('status' => 'success', 'data'=>array(), 'total_data'=>0);
			echo json_encode($response);

			
			echo json_encode($response);

		}


	}



}
