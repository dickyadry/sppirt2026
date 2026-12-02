<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PeringatanController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');
		$this->load->model('Datatable_Model');

		$this->user_model = new GeneralModel("tb_user");
        $this->peringatan_model = new GeneralModel("tb_peringatan");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");
		$this->kategori_jenis_pangan_model = new GeneralModel("tb_kategori_jenis_pangan");
		$this->jenis_pangan_model = new GeneralModel("tb_jenis_pangan");
		$this->jenis_kemasan_model = new GeneralModel("tb_jenis_kemasan");
		$this->analisis_product_model = new GeneralModel("tb_analisis_product");
		$this->monitoring_product_model = new GeneralModel("tb_monitoring_product");
		$this->input_data_produk_model = new GeneralModel("tb_input_data_produk");


		$this->userlog = $this->session->userdata('userData');

		// print_r($this->userlog);
		// die();


	}

	public function index()
	{

		$data = [
			'title' => 'Permohonan Peringatan Akun',
			'breadcrumb' => breadcrumb('Permohonan Peringatan Akun', 'backend/pembatalan-akun/permohonan-peringatan'),
			'provinsi' => $this->provinsi_model->list()
		];

		$where_area = [];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$type = isset($this->input_data['type'])?$this->input_data['type']:"";
		$status_peringatan = isset($this->input_data['status_peringatan'])?$this->input_data['status_peringatan']:"";
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		if ($type != "") {
			$where_area["type"] = $type;
		}

		if ($status_peringatan != "") {
			$where_area["status_peringatan"] = $status_peringatan;
		}

		if ($id_prov != "") {
			$where_area["tb_peringatan.id_prov"] = $id_prov;
		}

		if ($id_kota != "") {
			$where_area["tb_peringatan.id_kota"] = $id_kota;
		}

		// Role Provinsi
		if ($this->userlog['id_role'] == 5) {
			$where_area["tb_peringatan.id_prov"] = $this->userlog['id_prov'];
		}

		// Role Kota
		if ($this->userlog['id_role'] == 3){
			$where_area["tb_peringatan.id_prov"] = $this->userlog['id_prov'];
			$where_area["tb_peringatan.id_kota"] = $this->userlog['id_kota'];
		}

		$query = $this->peringatan_model->source();
		$query->select('tb_peringatan.*');
		$query->join("tb_kota", "tb_kota.id_kota = tb_peringatan.id_kota");
		$query->where($where_area);
		if ($q != "") {
			$query->group_start();
			$query->where("nib", $q);
			$query->or_where("no_sppirt", $q);
			$query->group_end();
		}
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->peringatan_model->source();
		$query->select('tb_peringatan.*, tb_provinsi.nama_prov, tb_kota.nama_kota');
		$query->where($where_area);
		if ($q != "") {
			$query->group_start();
			$query->where("nib", $q);
			$query->or_where("no_sppirt", $q);
			$query->group_end();
		}
		$query->join("tb_provinsi", "tb_provinsi.id_prov = tb_peringatan.id_prov");
		$query->join("tb_kota", "tb_kota.id_kota = tb_peringatan.id_kota");
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$peringatan_data = $query->get()->result();
		$datas = array();

		foreach ($peringatan_data as $key => $value) {
			$datas[] = $value;
		}

		$data['datas'] = $datas;

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/pembatalan-akun/permohonan-peringatan',$limit,$total_data);

		$this->template->load('template/backend', 'backend/peringatan/list-v2', $data);
	}

	function getDataById($id_peringatan)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->peringatan_model->find($id_peringatan, "id_peringatan")
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

	public function pengajuan_peringatan()
	{
		$data = [
			'title' => 'Pengajuan Peringatan Akun',
			'breadcrumb' => breadcrumb('Pengajuan Peringatan Akun', 'backend/pembatalan-akun/pengajuan-peringatan')
		];

		$this->template->load('template/backend', 'backend/peringatan/pengajuan_peringatan', $data);

	}

    public function pengajuan_peringatan_produk()
	{
		$data = [
			'title' => 'Pengajuan Peringatan Akun',
			'breadcrumb' => breadcrumb('Pengajuan Peringatan Akun', 'backend/pembatalan-akun/pengajuan-peringatan-produk')
		];

		$this->template->load('template/backend', 'backend/peringatan/pengajuan_peringatan_produk', $data);

	}

	public function search_nib()
	{
		if ($this->input->is_ajax_request()) {
			$nib = $this->input_data['nib'];
			$where_area = [];

			// Role Provinsi
			if ($this->userlog['id_role'] == 5) {
				$where_area["id_prov"] = $this->userlog['id_prov'];
			}

			// Role Kota
			if ($this->userlog['id_role'] == 3){
				$where_area["id_prov"] = $this->userlog['id_prov'];
				$where_area["id_kota"] = $this->userlog['id_kota'];
			}

			if ($this->input_data["type"] == "produk") {
				$where_area["id_prov_s"] = $where_area["id_prov"] ?? null;
				$where_area["id_kota_s"] = $where_area["id_kota"] ?? null;
				unset(
					$where_area["id_prov"],
					$where_area["id_kota"],
				);

				$where_area = array_filter($where_area);

				$sppirt = $this->pengajuan_sppirt_model->source();
				$sppirt = $sppirt->group_start();
				$sppirt = $sppirt->where("nib", $nib);
				$sppirt = $sppirt->or_where("no_sppirt", $nib);
				$sppirt = $sppirt->group_end();
				$sppirt = $sppirt->where($where_area);
				$sppirt = $sppirt->get()->row();

				if (!$sppirt) {
					$result['status'] = 404;
					$result['message'] = "No. SPPIRT Tidak Ditemukan!";
					
					echo json_encode($result);
					exit;
				}

				$nib = $sppirt->nib;
			}

			$query = $this->user_model->source();
			$query->where('nib', $nib);
			$query->where('id_role', 2);
			if($this->userlog['id_role'] == 5){ //INI KALO LEVEL DINKES PROVINSI
				$query->where('id_prov',$this->userlog['id_prov']);
			}
			if($this->userlog['id_role'] == 3){ //INI KALO LEVEL DINKES KABKOT
				$query->where('id_prov',$this->userlog['id_prov']);
				$query->where('id_kota',$this->userlog['id_kota']);
			}
			$query->where('is_active', '1');
			$user = $query->get()->result();


			if (!empty($user)) {
				$user = array_shift($user);
				$ret = array(
					"id_user"			=>	$user->id_user,
					"nib"				=>	$user->nib,
					"nik"				=>	$user->nik,
					"nama"				=>	$user->nama,
					"nama_pelaku_usaha"	=>	$user->nama_pelaku_usaha,
					"nama_usaha"		=>	$user->nama_usaha,
					"alamat_usaha"		=>	$user->alamat_usaha,
					"no_telp"			=>	$user->no_telp,
					"email"				=>	$user->email
				);
				$result['status'] = 200;
				$result['userData'] = $ret;
				$result['message'] = 'NIB Found';
			}
			else{
				$result['status'] = 404;
				$result['message'] = "NIB Tidak Ditemukan!";
			}
			echo json_encode($result);
		}
		else{
			$result['status'] = false;
			$result['message'] = "Access Denied";
			echo json_encode($result);
		}
	}

	public function tambahperingatan()
	{
		if ($this->input->is_ajax_request()) {
			$peringatan_data = $this->input->post(NULL, TRUE);
			$peringatan_data["status_peringatan"] = 1;
			$peringatan_data["id_peringatan"] = "";
			$peringatan_data["no_sppirt"] = "";

			if ($this->input_data["type"] == "produk") {
				$peringatan_data["no_sppirt"] = $peringatan_data["nib"];
				$sppirt = $this->pengajuan_sppirt_model->find($peringatan_data["no_sppirt"], "no_sppirt");
				if (!$sppirt) {
					$result['status'] = false;
					$result['message'] = "No. SPPIRT Tidak Ditemukan!";
					
					echo json_encode($result);
					exit;
				}

				$peringatan_data["nib"] = $sppirt->nib;
				$peringatan_data["id_prov"] = $sppirt->id_prov_s;
				$peringatan_data["id_kota"] = $sppirt->id_kota_s;
			} else {
				$user = $this->user_model->find($peringatan_data["nib"], "nib");
				if (!$user) {
					$result['status'] = false;
					$result['message'] = "Pelaku Usaha Tidak Ditemukan!";
					
					echo json_encode($result);
					exit;
				}

				$peringatan_data["id_prov"] = $user->id_prov;
				$peringatan_data["id_kota"] = $user->id_kota;
			}

			$this->peringatan_model->insert($peringatan_data);
			
			$result['status'] = 200;
			$result['message'] = 'Peringatan berhasil dikirim';
			echo json_encode($result);
		}
		else{
			$result['status'] = false;
			$result['message'] = "Access Denied";
			echo json_encode($result);
		}
	}

	function ubahperingatan()
    {
        if ($this->input->is_ajax_request()) {
            $id_peringatan = $this->input->post('id_peringatan', TRUE);
			$peringatan_data = $this->input->post(NULL, TRUE);

			if ($this->input_data["type"] == "produk") {
				$peringatan_data["no_sppirt"] = $peringatan_data["nib"];
				$sppirt = $this->pengajuan_sppirt_model->find($peringatan_data["no_sppirt"], "no_sppirt");
				if (!$sppirt) {
					$result['status'] = false;
					$result['message'] = "No. SPPIRT Tidak Ditemukan!";
					
					echo json_encode($result);
					exit;
				}

				$peringatan_data["nib"] = $sppirt->nib;
				$peringatan_data["id_prov"] = $sppirt->id_prov_s;
				$peringatan_data["id_kota"] = $sppirt->id_kota_s;
			} else {
				$user = $this->user_model->find($peringatan_data["nib"], "nib");
				if (!$user) {
					$result['status'] = false;
					$result['message'] = "Pelaku Usaha Tidak Ditemukan!";
					
					echo json_encode($result);
					exit;
				}

				$peringatan_data["id_prov"] = $user->id_prov;
				$peringatan_data["id_kota"] = $user->id_kota;
			}

			$this->peringatan_model->update($peringatan_data, $id_peringatan, "id_peringatan");
			$response = [
				'status' => true,
				'message' => "Diperbarui"
			];

            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

	function read_warning($id_peringatan)
    {
        if ($this->input->is_ajax_request()) {
            $this->peringatan_model->update(["status_peringatan" => 0, "readed_at" => date("Y-m-d H:i:s")], $id_peringatan, "id_peringatan");
            echo json_encode(['sukses' => true, 'alert' => 'Dibaca']);
        } else {
			echo json_encode(['sukses' => true, 'alert' => 'Dibaca']);
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

	function delete($id_peringatan)
    {
        if ($this->input->is_ajax_request()) {
            $this->peringatan_model->delete($id_peringatan, "id_peringatan");
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}