<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashboardLanding extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		//$this->load->model('Dashboard_Model');
		cekLogin();
	}

	public function index()
	{
		$data = [
			'title' => 'Dashboard',
			'breadcrumb' => breadcrumb('Dashboard Landing', 'backend/dashboard')
		];
		$this->template->load('template/backend.php', 'backend/dashboard_landing', $data);
	}

}
