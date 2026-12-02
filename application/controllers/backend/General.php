<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class General extends CI_Controller {

	function getKabkota($id_prov)
	{
		if ($this->input->is_ajax_request()) {
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $this->db->order_by("nama_kota", "ASC")->get_where('tb_kota', ['id_prov' => $id_prov])->result_array()
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}

	function getKecamatan($id_kota)
	{
		if ($this->input->is_ajax_request()) {
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $this->db->order_by("nama_kecamatan", "ASC")->get_where('tb_kecamatan', ['id_kota' => $id_kota])->result_array()
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}

	function getDesa($id_kecamatan)
	{
		if ($this->input->is_ajax_request()) {
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $this->db->order_by("nama_desa", "ASC")->get_where('tb_desa', ['id_kecamatan' => $id_kecamatan])->result_array()
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}

	function getProvinsi($id_prov = null)
	{
		if ($this->input->is_ajax_request()) {
			if ($id_prov) {
				$provinsi = $this->db->get_where('tb_provinsi', ['id_prov' => $id_prov])->row_array();
			}else{
				$provinsi = $this->db->get('tb_provinsi')->result_array();
			}
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $provinsi
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}


	function getJenisPangan($id)
	{
		if ($this->input->is_ajax_request()) {
			$jenis_pangan = $this->db->get_where('tb_jenis_pangan', ['id_kategori_jenis_pangan' => $id, 'deleted_at' => null])->result_array();
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $jenis_pangan
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}

	function getBtp($id_kategori)
	{
		if ($this->input->is_ajax_request()) {
			$btp = $this->db->get_where('tb_btp', ['id_kategori_btp' => $id_kategori, 'deleted_at' => null])->result_array();
			$response = [
				'status' => 200,
				'success' => true,
				'data' => $btp
			];
			echo json_encode($response);
		}else{
			exit('Access denied');
		}
	}

}

/* End of file General.php */
/* Location: ./application/controllers/backend/General.php */