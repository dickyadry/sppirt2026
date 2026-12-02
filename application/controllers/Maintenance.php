<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Maintenance extends CI_Controller
{
	public function __construct()
    {
        parent::__construct();
    }

    public function maintenance() {
        //$this->output->set_status_header('503'); 
        $this->load->view('maintenance/maintenance_view');
   	}

	function index()
	{
		$this->load->view('under/index');
	}
}