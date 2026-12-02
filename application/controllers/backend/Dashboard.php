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

	/* off dulu per 7 agustus untuk optimasi load prioritas modul
	public function index()
	{
		$data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Dashboard', 'backend/dashboard'),
			'total_pengajuan' => $this->Dashboard_Model->get_pengajuan(),
			'total_terbit' => $this->Dashboard_Model->get_terbit(),
			'total_ditangguhkan' => $this->Dashboard_Model->get_ditangguhkan(),
			'total_ditolak' => $this->Dashboard_Model->get_ditolak(),
			'total_dibatalkan' => $this->Dashboard_Model->get_dibatalkan(),
			'notifications' => $this->Dashboard_Model->get_notifications()
		];
		$this->template->load('template/backend.php', 'backend/home', $data);
	}
	*/

	public function index()
	{
		$data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Dashboard Landing', 'backend/dashboard')
		];
		$this->template->load('template/backend.php', 'backend/dashboard_landing', $data);
	}

	function loadCouterDashbBack(){
		if ($this->input->is_ajax_request()) {

			$data_pengajuan_all = $this->Dashboard_Model->get_pengajuan()['pengajuan'];
			$data_terbit_all = $this->Dashboard_Model->get_terbit()['pengajuan'];
			$data_tangguh_all = $this->Dashboard_Model->get_ditangguhkan()['pengajuan'];
			$data_tolak_all = $this->Dashboard_Model->get_ditolak()['pengajuan'];
			$data_cabut_all = $this->Dashboard_Model->get_dibatalkan()['pengajuan'];

			$response['total_pengajuan'] = number_format($data_pengajuan_all, 0, ",", ".");
			$response['total_terbit'] = number_format($data_terbit_all, 0, ",", ".");
			$response['total_ditangguhkan'] = number_format($data_tangguh_all, 0, ",", ".");
			$response['total_ditolak'] = number_format($data_tolak_all, 0, ",", ".");
			$response['total_dibatalkan'] = number_format($data_cabut_all, 0, ",", ".");
			$response['data_update'] = '*) Data Update: <i>'.date("d/m/Y h:i:s a").'</i>';

			echo json_encode($response);
		}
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