<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Dashboard_Model');
		cekLogin();
	}

	public function index()
	{

		$this->user_model = new GeneralModel("tb_user");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");

		$nib = $this->session->userdata('userData')['id'];
		$role_id = $this->session->userdata('userData')['id_role'];
		$id_kota  = $this->session->userdata('userData')['id_kota'];
        $id_prov = $this->session->userdata('userData')['id_prov'];

        $data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Dashboard', 'backend/dashboard'),
    	];

        $query = $this->pengajuan_sppirt_model->source();
        $query->select('id_pengajuan');
        $query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if ($role_id == 2) {
            $query->where('tb_pengajuan_sppirt.id_user',$nib);
        }else if($role_id == 3 || $role_id == 4) {
            $query->where('tb_user.id_kota', $id_kota);
        }else if($role_id == 5) {
            $query->where('tb_user.id_prov', $id_prov);
        }else if($role_id == 8) {
            $query->where('tb_user.id_prov', $id_prov);
        }
		$data['total_pengajuan'] = $query->count_all_results();


		$query = $this->pengajuan_sppirt_model->source();
        $query->select('id_pengajuan');
        $query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($role_id == 1 || $role_id == 6 ) {
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
        }else if($role_id == 2) {
            $query->where('tb_pengajuan_sppirt.id_user',$nib);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
        }else if($role_id == 3 || $role_id == 4) {
        	$query->where('tb_user.id_kota', $id_kota);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
        }else if($role_id == 5) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
        }else if($role_id == 8) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
        }
        $data['total_pirt_terbit'] = $query->count_all_results();


        $query = $this->pengajuan_sppirt_model->source();
        $query->select('id_pengajuan');
        $query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($role_id == 1 || $role_id == 6 ) {
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '1');
        }else if($role_id == 2) {
            $query->where('tb_pengajuan_sppirt.id_user',$nib);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '1');
        }else if($role_id == 3 || $role_id == 4) {
        	$query->where('tb_user.id_kota', $id_kota);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '1');
        }else if($role_id == 5) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '1');
        }else if($role_id == 8) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '1');
        }
        $data['total_pirt_ditangguhkan'] = $query->count_all_results();


        $query = $this->pengajuan_sppirt_model->source();
        $query->select('id_pengajuan');
        $query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($role_id == 1 || $role_id == 6 ) {
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '0');
        }else if($role_id == 2) {
            $query->where('tb_pengajuan_sppirt.id_user',$nib);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '0');
        }else if($role_id == 3 || $role_id == 4) {
        	$query->where('tb_user.id_kota', $id_kota);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '0');
        }else if($role_id == 5) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '0');
        }else if($role_id == 8) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '0');
        }
        $data['total_pirt_ditolak'] = $query->count_all_results();

        $query = $this->pengajuan_sppirt_model->source();
        $query->select('id_pengajuan');
        $query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($role_id == 1 || $role_id == 6 ) {
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '3');
        }else if($role_id == 2) {
            $query->where('tb_pengajuan_sppirt.id_user',$nib);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '3');
        }else if($role_id == 3 || $role_id == 4) {
        	$query->where('tb_user.id_kota', $id_kota);
            $query->where('tb_pengajuan_sppirt.status_pengajuan', '3');
        }else if($role_id == 5) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '3');
        }else if($role_id == 8) {
        	$query->where('tb_user.id_prov', $id_prov);
        	$query->where('tb_pengajuan_sppirt.status_pengajuan', '3');
        }
        $data['total_pirt_dibatalkan'] = $query->count_all_results();

        $data['notifications'] = $this->Dashboard_Model->get_notifications();
        
        $this->template->load('template/backend.php', 'backend/home', $data);

		// $data = [
		// 	'title' => 'Dashboard',
		// 	'breadcrumb' => breadcrumb('Dashboard', 'backend/dashboard'),
		// 	'total_pengajuan' => $this->Dashboard_Model->get_pengajuan(),
		// 	'total_terbit' => $this->Dashboard_Model->get_terbit(),
		// 	'total_ditangguhkan' => $this->Dashboard_Model->get_ditangguhkan(),
		// 	'total_ditolak' => $this->Dashboard_Model->get_ditolak(),
		// 	'total_dibatalkan' => $this->Dashboard_Model->get_dibatalkan(),
		// 	'notifications' => $this->Dashboard_Model->get_notifications()
		// ];
		// $this->template->load('template/backend.php', 'backend/home', $data);
	}

	public function read_notifications()
	{
		$cb = '';

		if (!empty($this->input->post('cb'))) {
			$cb = encrypt_decrypt("decrypt", $this->input->post('cb'));
		}
		$update = $this->Dashboard_Model->update_notification($this->input->post('type'), $this->input->post('ids'));

		$response = array(
			'status'	=>	true,
			'text'		=>	"Berhasil menandai notifikasi telah dibaca!",
			'callback'	=>	$cb
		);
		echo json_encode($response);
	}
}

/* End of file Dashboard.php */
/* Location: ./application/controllers/backend/Dashboard.php */