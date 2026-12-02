<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RekapVerifikasi extends MY_Controller {

	public function __construct(){
		parent::__construct();
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->userData = $this->session->userdata('userData');
	}

	public function index()
	{

		$data = [
			'title' => 'Rekap Verifikasi',
			'breadcrumb' => breadcrumb('Rekap Verifikasi', 'backend/rekap-verifikasi')
		];

		$limit		= isset($this->input_data['limit']) ? $this->input_data['limit'] : 10;
		$page		= isset($this->input_data['page']) ? $this->input_data['page'] : 1;
		$start		= isset($this->input_data['page']) ? (($page-1)*$limit) : 0;
		$id_prov	= isset($this->input_data['id_prov']) ? $this->input_data['id_prov'] : "";
		$id_kota	= isset($this->input_data['id_kota']) ? $this->input_data['id_kota'] : "";
		$date_start		= isset($this->input_data['date_start']) && !empty($this->input_data['date_start']) ? $this->input_data['date_start'] : date("Y-m-d H:i:s", mktime(0, 0, 0, 1, 1, date("Y")));
		$date_end		= isset($this->input_data['date_end']) && !empty($this->input_data['date_end']) ? $this->input_data['date_end'] : date("Y-m-d H:i:s", mktime(23, 59, 59, 12, 31, date("Y")));

		$total_data = $this->db->from("tb_kota");
		if ($id_prov) {
			$total_data = $total_data->where("id_prov", $id_prov);
		}

		if ($id_kota) {
			$total_data = $total_data->where("id_kota", $id_kota);
		}

		$total_data = $total_data->count_all_results();

		if(isset($_GET['export']) && $_GET['export'] = true) {
			log_message('error', 'Exporting data: ' . print_r($_GET, true));
			
			$query = $this->query([$date_start, $date_end], 9999, $start, $id_prov, $id_kota);
			$data['datas'] = $query;
			$data["date_start"] = date("d F Y", strtotime($date_start));
			$data["date_end"] = date("d F Y", strtotime($date_end));

			$this->load->view('backend/rekap-verifikasi/export', $data);
			return;
		}

		$query = $this->query([$date_start, $date_end], $limit, $start, $id_prov, $id_kota);
		$data['datas'] = $query;

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/rekap-verifikasi', $limit, $total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$data['userData'] = $this->userData;

		$this->template->load('template/backend', 'backend/rekap-verifikasi/list', $data);
		
	}

	private function query($date_range, $limit = null, $start = null, $id_prov = null, $id_kota = null)
	{
		// Main Query: Get the list of provinces and cities
		$this->db->select('tb_provinsi.nama_prov AS nama_prov');
		$this->db->select('tb_provinsi.id_prov AS kode_prov');
		$this->db->select('tb_kota.nama_kota AS nama_kota');
		$this->db->select('tb_kota.id_kota AS kode_kota');
		$this->db->from('tb_kota');
		$this->db->join('tb_provinsi', 'tb_provinsi.id_prov = tb_kota.id_prov');

		if ($id_prov) {
			$this->db->where("tb_provinsi.id_prov", $id_prov);
		}

		if ($id_kota) {
			$this->db->where("tb_kota.id_kota", $id_kota);
		}

		if ($limit) {
			$this->db->limit($limit, $start);
		}

		$kota_query = $this->db->get();
		$kota_result = $kota_query->result();

		// Prepare empty array for final result
		$final_result = [];

		foreach ($kota_result as $row) {
			$id_kota = $row->kode_kota;
			
			// Query 1: Get jumlah_pelaku_usaha
			$this->db->select('COUNT(id_user) AS jumlah_pelaku_usaha');
			$this->db->from('tb_user');
			$this->db->where('id_kota', $id_kota);
			$this->db->where('id_role', 2);
			$this->db->where('no_urut_pelaku_usaha !=', '');
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('created_at <=', $date_range[1]);

			$pelaku_usaha_query = $this->db->get();
			$pelaku_usaha_count = $pelaku_usaha_query->row()->jumlah_pelaku_usaha;

			// Query 2: Get jumlah_sppirt_terbit
			$this->db->select('COUNT(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit');
			$this->db->from('tb_pengajuan_sppirt');
			$this->db->join('tb_user', 'tb_pengajuan_sppirt.nib = tb_user.nib');
			$this->db->where('tb_user.id_kota', $id_kota);
			$this->db->where('tb_pengajuan_sppirt.status_pengajuan', '2');
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('tb_pengajuan_sppirt.created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('tb_pengajuan_sppirt.created_at <=', $date_range[1]);

			$sppirt_terbit_query = $this->db->get();
			$sppirt_terbit_count = $sppirt_terbit_query->row()->jumlah_sppirt_terbit;

			// Query 3: Get produk_diverifikasi
			$this->db->select('COUNT(tb_pengajuan_sppirt.id_pengajuan) AS produk_diverifikasi');
			$this->db->from('tb_pengajuan_sppirt');
			$this->db->join('tb_user', 'tb_pengajuan_sppirt.nib = tb_user.nib');
			$this->db->where('tb_user.id_kota', $id_kota);
			$this->db->where('tb_pengajuan_sppirt.status_verifikasi_product !=', 3);
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('tb_pengajuan_sppirt.created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('tb_pengajuan_sppirt.created_at <=', $date_range[1]);

			$produk_diverifikasi_query = $this->db->get();
			$produk_diverifikasi_count = $produk_diverifikasi_query->row()->produk_diverifikasi;

			// Query 4: Get label_diverifikasi
			$this->db->select('COUNT(tb_pengajuan_sppirt.id_pengajuan) AS label_diverifikasi');
			$this->db->from('tb_pengajuan_sppirt');
			$this->db->join('tb_user', 'tb_pengajuan_sppirt.nib = tb_user.nib');
			$this->db->where('tb_user.id_kota', $id_kota);
			$this->db->where('tb_pengajuan_sppirt.status_verifikasi_label !=', 3);
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('tb_pengajuan_sppirt.created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('tb_pengajuan_sppirt.created_at <=', $date_range[1]);

			$label_diverifikasi_query = $this->db->get();
			$label_diverifikasi_count = $label_diverifikasi_query->row()->label_diverifikasi;

			// Query 5: Get pkp_diverifikasi
			$this->db->select('COUNT(id_user) AS pkp_diverifikasi');
			$this->db->from('tb_user');
			$this->db->where('id_kota', $id_kota);
			$this->db->where('status_verifikasi_pkp', 1);
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('created_at <=', $date_range[1]);

			$pkp_diverifikasi_query = $this->db->get();
			$pkp_diverifikasi_count = $pkp_diverifikasi_query->row()->pkp_diverifikasi;

			// Query 6: Get sarana_diverifikasi
			$this->db->select('COUNT(id_user) AS sarana_diverifikasi');
			$this->db->from('tb_user');
			$this->db->where('id_kota', $id_kota);
			$this->db->where('status_verifikasi_cara_pembuatan', 1);
			if (isset($date_range[0]) && !empty($date_range[0])) $this->db->where('created_at >=', $date_range[0]);
			if (isset($date_range[1]) && !empty($date_range[1])) $this->db->where('created_at <=', $date_range[1]);
			
			$sarana_diverifikasi_query = $this->db->get();
			$sarana_diverifikasi_count = $sarana_diverifikasi_query->row()->sarana_diverifikasi;

			// Build the final result for each city
			$final_result[] = [
				'nama_prov' => $row->nama_prov,
				'kode_prov' => $row->kode_prov,
				'nama_kota' => $row->nama_kota,
				'kode_kota' => $row->kode_kota,
				'jumlah_pelaku_usaha' => $pelaku_usaha_count,
				'jumlah_sppirt_terbit' => $sppirt_terbit_count,
				'produk_diverifikasi' => $produk_diverifikasi_count,
				'label_diverifikasi' => $label_diverifikasi_count,
				'pkp_diverifikasi' => $pkp_diverifikasi_count,
				'sarana_diverifikasi' => $sarana_diverifikasi_count
			];
		}

		// Return the final result
		return $final_result;
	}

}