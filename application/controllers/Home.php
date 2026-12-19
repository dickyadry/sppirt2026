<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Polling_Model');
		$this->load->model('KataTerlarang_Model');
		$this->load->model('PopUp_Model');
		$this->berita_model = new GeneralModel("tb_berita");
		$this->simulasi_model = new GeneralModel("tb_simulasi");
		$this->user_model = new GeneralModel("tb_user");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->kecamatan_model = new GeneralModel("tb_kecamatan");
		$this->desa_model = new GeneralModel("tb_desa");
		$this->penyelenggara_pkp_model = new GeneralModel("tb_penyelenggara_pkp");
		$this->pelatihan_pkp_model = new GeneralModel("tb_pelatihan_pkp");
		$this->pelatihan_pkp_peserta_model = new GeneralModel("tb_pelatihan_pkp_peserta");
		$this->pelatihan_pkp_pengajar_model = new GeneralModel("tb_pelatihan_pkp_pengajar");
		$this->pengajar_model = new GeneralModel("tb_pengajar");
		$this->load->library('recaptcha');
		$this->load->model('Dashboard_Model');

		if($_POST){
            $this->input_data = $this->input->post();
        }   
        else if($_GET){
            $this->input_data = $this->input->get();
        } else {
            $this->input_data = json_decode(file_get_contents("php://input"), true);
        }

        if(isset($this->input_data)){
			foreach ($this->input_data as $key => $value) {
				if(isset($this->input_data[$key]) && !is_array($this->input_data[$key])){
					$this->input_data[$key] = $this->security->xss_clean(htmlspecialchars(stripslashes($this->input_data[$key])));
				}
			}
		}
        
	}

	
	function index()
	{
		$title = 'Selamat Datang di Aplikasi SPPIRT Terintegrasi OSS';
		$judul = 'SPPIRT';

		// Berita
		$this->db->select('*');
		$this->db->from('tb_berita');
		$this->db->where('deleted_at', NULL);
		$this->db->order_by('created_at', 'DESC');
		$this->db->limit(3);
		$berita = $this->db->get()->result_array();

		// Galeri
		$this->db->select('*');
		$this->db->from('tb_galeri');
		$this->db->limit(6);
		$galeri = $this->db->get()->result_array();

		// Testimoni
		$this->db->select('*');
		$this->db->from('tb_testimoni');
		$this->db->limit(6);
		$testimoni = $this->db->get()->result_array();

		// Slider
		$slider = $this->db
			->order_by('created_at', 'DESC')
			->get_where('tb_slider', ['deleted_at' => NULL])
			->result_array();

		// IP Address
		$ip = $this->input->ip_address();

		// Pengunjung
		$this->db->select('*');
		$this->db->from('tb_pengunjung');
		$this->db->where('id', 1);
		$pengunjung = $this->db->get()->row();

		$totalPengunjung = $pengunjung->today;
		$totalPengunjungAll = $pengunjung->total + 251378;
		$totalPengunjungKemarin = $pengunjung->yesterday;

		$this->db->where('id', 1)->update('tb_pengunjung', [
			'today' => $pengunjung->today + 1,
			'total' => $pengunjung->total + 1,
		]);

		if (
			!$pengunjung->last_update ||
			date('Y-m-d') > date('Y-m-d', strtotime($pengunjung->last_update))
		) {
			$this->db->set([
				'yesterday' => $pengunjung->today,
				'today' => 0,
				'last_update' => date('Y-m-d')
			])->where('id', 1)->update('tb_pengunjung');
		}

		// Data polling
		$pollingCount = [
			'bintang1' => 0,
			'bintang2' => 0,
			'bintang3' => 0,
			'bintang4' => 0,
			'bintang5' => 0
		];

		$polling = $this->db
			->select('polling, COUNT(*) as total')
			->from('tb_polling')
			->group_by('polling')
			->get()
			->result_array();

		$totalPolling = 0;

		foreach ($polling as $item) {
			$pollingValue = (int) $item['polling'];

			if ($pollingValue >= 1 && $pollingValue <= 5) {
				$pollingCount['bintang' . $pollingValue] = (int) $item['total'];
				$totalPolling += (int) $item['total'];
			}
		}

		// Data untuk view
		$data = [
			'title' => $title,
			'judul' => $judul,
			'berita' => $berita,
			'galeri' => $galeri,
			'slider' => $slider,
			'testimoni' => $testimoni,
			'totalPengunjungAll' => $totalPengunjungAll,
			'totalPengunjungToday' => $totalPengunjung,
			'totalPengunjungKemarin' => $totalPengunjungKemarin,
			'ip' => $ip,
			'chartData' => $pollingCount,
			'pollingCount' => $totalPolling,
			// 'hasPolled' => $hasPolled
		];

		$data['widget'] = $this->recaptcha->getWidget();
		$data['script'] = $this->recaptcha->getScriptTag();

		$this->template->load('template/frontend', 'frontend/index', $data);
	}


	public function getActivePopup()
    {
        if ($this->input->is_ajax_request()) {
            $popup = $this->PopUp_Model->getActivePopup();
            if ($popup) {
                $response['status'] = true;
                $response['data'] = $popup;
            } else {
                $response['status'] = false;
            }
            echo json_encode($response);
        }
    }

	function berita()
	{
		$title = 'Berita | SPPIRT';

		$limit = $this->safe_integer($this->input->get('limit'), 6, 1, 50);
		$page = $this->safe_integer($this->input->get('page'), 1, 1, 2147483647);
		$start = ($page - 1) * $limit;
		$q = $this->safe_string($this->input->get('q'), 200);

		$query = $this->db->from('tb_berita')->where('deleted_at', null);

		if ($q !== '') {
			$query->group_start()
				->like('judul', $q)
				->or_like('isi', $q)
				->group_end();
		}

		$total_data = $query->count_all_results();

		$berita = $this->db
			->from('tb_berita')
			->where('deleted_at', null)
			->limit($limit, $start)
			->order_by('created_at', 'DESC')
			->get()
			->result_array();

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('berita', $limit, $total_data);
		$data['title'] = $title;
		$data['berita'] = $berita;

		$this->template->load('template/frontend', 'frontend/berita', $data);
	}

	
	function detail_berita()
	{
		$title = 'Detail Berita';
		$slug = $this->uri->segment(3);
		$id = $this->safe_encrypted_id($slug);

		if ($id === false) {
			redirect('404_override');
			return;
		}

		$detail_berita = $this->db
			->get_where('tb_berita', ['id_berita' => $id])
			->row_array();

		if (!$detail_berita) {
			redirect('404_override');
			return;
		}

		$berita_terbaru = $this->db
			->select('*')
			->from('tb_berita')
			->where('deleted_at', null)
			->order_by('created_at', 'DESC')
			->limit(6)
			->get()
			->result_array();

		$data = [
			'title' => $title,
			'detail_berita' => $detail_berita,
			'berita_terbaru' => $berita_terbaru
		];

		$this->template->load('template/frontend', 'frontend/detail_berita', $data);
	}

	function galeri()
	{
		$title = 'Galeri | SPPIRT';
		$judul = 'SPPIRT';
		$this->db->select('*');
		$this->db->from('tb_galeri');
		$this->db->where('deleted_at', null);
		$this->db->limit(9, 'DESC');
		$galeri = $this->db->get()->result_array();

		

		$data = [
			'title' => $title,
			'judul' => $judul,
			'galeri' => $galeri
		];
		$this->template->load('template/frontend', 'frontend/galeri', $data);
	}

	function regulasi()
	{
		$data['title'] = 'Regulasi | SPPIRT';
		//$title = 'Regulasi | SPPIRT';
		$this->template->load('template/frontend', 'frontend/regulasi', $data);
	}
	
	function error_register_oss()
	{
		$data['title'] = 'Error Parameter | OSS - SPPIRT';
		//$title = 'Error Parameter | OSS - SPPIRT';

		$this->template->load('template/frontend', 'frontend/error_register_oss', $data);
	}

	function panduan()
	{
		$data['title'] = 'Panduan | SPPIRT';

		$this->template->load('template/frontend', 'frontend/panduan', $data);
	}
	function kontak()
	{
		$data['title'] = 'Kontak Kami | SPPIRT';
		$this->template->load('template/frontend', 'frontend/kontakkami', $data);
	}

	function faq()
	{
		$data['title'] = 'FAQ | SPPIRT';
		
		$this->template->load('template/frontend', 'frontend/faq', $data);
	}

	private function _validation()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('email', 'E-Mail', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('no_telp', 'No. Telpon', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('komentar', 'Komentar', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }
	
	function TambahSaran()
	{
		if ($this->input->is_ajax_request()) {
			if ($this->_validation()) {
				$nama = $this->input->post('nama', TRUE);
				$email = $this->input->post('email', TRUE);
				$no_telp = $this->input->post('no_telp', TRUE);
				$komentar = $this->input->post('komentar', TRUE);
				$data = [
					'nama' => $this->input->post('nama', TRUE),
					'email' => $this->input->post('email', TRUE),
					'no_telp' => $this->input->post('no_telp', TRUE),
					'komentar' => $this->input->post('komentar', TRUE),
				];

				$this->security->xss_clean($data);
				$this->db->insert('tb_saran', $data);
				$response = [
					'status' => true,
					'alert' => "Ditambahkan"
				];
			}
			else{
				$response['error'] = getErrorValidation();
                $response['status'] = false;
                $response['alert'] = 'Gagal Ditambahkan';
			}
			echo json_encode($response);
		} else {
			exit('Proses Tidak Dapat Dilanjutkan');
		}
	}

	function submitPolling()
	{
		$this->load->helper('cookie');

		$catatan = $this->safe_string($this->input->post('catatan', TRUE), 1000);
		$email = $this->safe_string($this->input->post('email', TRUE), 254);
		$polling = $this->safe_integer($this->input->post('polling'), 0, 1, 5);
		$masukan = $this->safe_string($this->input->post('masukan', TRUE), 2000);
		$deviceToken = $this->input->cookie('sppirt_device_token', TRUE);

		if (!is_string($deviceToken) || !preg_match('/\A[a-f0-9]{64}\z/', $deviceToken)) {
			echo json_encode(['status' => 'error', 'message' => 'Identitas perangkat tidak ditemukan. Silakan refresh halaman.']);
			return;
		}

		if ($polling < 1 || $polling > 5) {
			echo json_encode(['status' => 'error', 'message' => 'Rating tidak valid.']);
			return;
		}

		if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			echo json_encode(['status' => 'error', 'message' => 'Email tidak valid.']);
			return;
		}

		$existing = $this->db
			->where('device_token', $deviceToken)
			->get('tb_polling')
			->row();

		if ($existing) {
			echo json_encode(['status' => 'error', 'message' => 'Anda sudah pernah mengisi polling.']);
			return;
		}

		$data = [
			'polling' => $polling,
			'catatan' => $catatan,
			'email' => $email,
			'masukan' => $masukan !== '' ? $masukan : null,
			'ip' => $this->input->ip_address(),
			'device_token' => $deviceToken
		];

		$insert = $this->db->insert('tb_polling', $data);

		echo json_encode(
			$insert
				? ['status' => 'success', 'message' => 'Penilaian berhasil dikirim!']
				: ['status' => 'error', 'message' => 'Gagal menyimpan penilaian atau perangkat sudah pernah mengisi.']
		);
	}

	function cek_sppirt()
	{
		$data['title'] = 'Cek SPPIRT | SPPIRT';

		$limit = $this->safe_integer($this->input->get('limit'), 10, 1, 100);
		$page = $this->safe_integer($this->input->get('page'), 1, 1, 2147483647);
		$start = ($page - 1) * $limit;
		$q = $this->safe_string($this->input->get('q'), 200);
		$key = $this->safe_string($this->input->get('key'), 50);

		$allowed_search_columns = [
			'no_sppirt' => 'tb_pengajuan_sppirt.no_sppirt'
		];

		$data['widget'] = $this->recaptcha->getWidget();
		$data['script'] = $this->recaptcha->getScriptTag();

		if ($this->input->get('q') !== null && $q === '') {
			redirect('cek-sppirt');
			return;
		}

		if ($key !== '' && $q !== '') {
			if (!$this->session->userdata('captcha_verified')) {
				$recaptcha = $this->input->get('g-recaptcha-response');

				if (!is_string($recaptcha) || $recaptcha === '') {
					redirect('cek-sppirt');
					return;
				}

				$response = $this->recaptcha->verifyResponse($recaptcha);

				if (empty($response['success'])) {
					redirect('cek-sppirt');
					return;
				}
			}

			$csrf_name = $this->config->item('csrf_cookie_name');
			$cookie_token = $this->input->cookie($csrf_name);
			$request_token = $this->input->get('csrf_token_sppirt');

			if (
				!is_string($cookie_token) ||
				!is_string($request_token) ||
				!hash_equals($cookie_token, $request_token)
			) {
				redirect('cek-sppirt');
				return;
			}

			if (!array_key_exists($key, $allowed_search_columns)) {
				redirect('cek-sppirt');
				return;
			}

			$search_column = $allowed_search_columns[$key];

			$query = $this->db
				->from('tb_pengajuan_sppirt')
				->select([
					'tb_pengajuan_sppirt.*',
					'tb_user.status_verifikasi_pkp',
					'tb_user.status_verifikasi_cara_pembuatan',
					'tb_user.status_dikembalikan'
				])
				->join('tb_user', 'tb_user.id_user = tb_pengajuan_sppirt.id_user', 'inner')
				->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
				->join('tb_input_label_produk', 'tb_input_label_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
				->where('tb_pengajuan_sppirt.status_pengajuan', '2');

			$query->group_start();
			$query->like($search_column, $q);

			if ($key === 'no_sppirt') {
				$query->or_like('tb_pengajuan_sppirt.no_sppirt_lama', $q);
			}

			$query->group_end();

			$total_data = $query->count_all_results('', false);

			$query->limit($limit, $start);
			$query->order_by('tb_pengajuan_sppirt.created_at', 'DESC');

			$results = $query->get()->result_array();

			$param = [
				'total_data' => $total_data,
				'limit' => $limit,
				'start' => $start,
				'pagination' => $this->paging_page('cek-sppirt', $limit, $total_data),
				'results' => $results,
				'q' => $q
			];

			$this->session->set_userdata('captcha_verified', true);
			$data['search_list'] = $this->load->view('frontend/cek_sppirt/list', $param, true);
		}

		if (!isset($data['search_list'])) {
			$this->session->set_userdata('captcha_verified', false);
		}

		$this->template->load('template/frontend', 'frontend/cek_sppirt/index', $data);
	}

	
	function show_sppirt($id)
	{
		$id = $this->safe_encrypted_id($id);

		if ($id === false) {
			show_404();
			return;
		}

		$result = $this->db
			->from('tb_pengajuan_sppirt')
			->where('id_pengajuan', $id)
			->get()
			->row_array();

		if (!$result) {
			show_404();
			return;
		}

		$result['user'] = $this->db
			->from('tb_user')
			->join('tb_provinsi', 'tb_provinsi.id_prov = tb_user.id_prov')
			->join('tb_kota', 'tb_kota.id_kota = tb_user.id_kota')
			->where('tb_user.id_user', $result['id_user'])
			->get()
			->row_array();

		$result['produk'] = $this->db
			->from('tb_input_data_produk')
			->where('id_pengajuan', $id)
			->get()
			->row_array();

		if (!$result['produk']) {
			show_404();
			return;
		}

		$result['kemasan'] = $this->db
			->get_where('tb_jenis_kemasan', [
				'id_jenis_kemasan' => $result['produk']['id_jenis_kemasan']
			])
			->row_array();

		$result['jenis_pangan'] = $this->db
			->get_where('tb_jenis_pangan', [
				'id_jenis_pangan' => $result['produk']['id_jenis_pangan']
			])
			->row_array();

		$result['kategori_jenis_pangan'] = $this->db
			->get_where('tb_kategori_jenis_pangan', [
				'id_kategori_jenis_pangan' => $result['produk']['id_kategori_jenis_pangan']
			])
			->row_array();

		$data['result'] = $result;

		echo $this->load->view('frontend/cek_sppirt/detail', $data, true);
		exit;
	}

	
	function list_kbli()
	{
		$data['title'] = 'KBLI | SPPIRT';

		$limit = $this->safe_integer($this->input->get('limit'), 50, 1, 100);
		$page = $this->safe_integer($this->input->get('page'), 1, 1, 2147483647);
		$start = ($page - 1) * $limit;
		$q = $this->safe_string($this->input->get('q'), 200);

		$search_columns = [
			'kode',
			'jenis',
			'deskripsi',
			'nama_jenis_pangan',
			'keterangan'
		];

		$query = $this->db
			->from('tb_kbli')
			->where('status', 1)
			->where('deleted_at', null);

		if ($q !== '') {
			$query->group_start();

			foreach ($search_columns as $column) {
				$query->or_like($column, $q);
			}

			$query->group_end();
		}

		$total_data = $query->count_all_results('', false);

		$results = $query
			->limit($limit, $start)
			->order_by('kode', 'ASC')
			->get()
			->result_array();

		$param = [
			'total_data' => $total_data,
			'limit' => $limit,
			'start' => $start,
			'pagination' => $this->paging_page('kbli', $limit, $total_data),
			'results' => $results,
			'q' => $q
		];

		$data['search_list'] = $this->load->view('frontend/list_kbli/list', $param, true);

		$this->template->load('template/frontend', 'frontend/list_kbli/index', $data);
	}


	function simulasi()
	{
		$data['title'] = 'Simulasi | SPPIRT';
		
		$data['provinsi'] = $this->db->order_by('nama_prov', 'ASC')->get('tb_provinsi')->result_array();
		$data['kategorijenispangan'] = $this->db->order_by('id_kategori_jenis_pangan', 'ASC')->get_where('tb_kategori_jenis_pangan', ['deleted_at' => null])->result_array();
		$data['jeniskemasan'] = $this->db->order_by('id_jenis_kemasan', 'ASC')->get_where('tb_jenis_kemasan', ['deleted_at' => null])->result_array();
		$data['prosesproduksi'] = $this->db->order_by('nama_proses_produksi', 'ASC')->get_where('tb_proses_produksi', ['deleted_at' => null])->result_array();
		$data['carapenyimpanan'] = $this->db->order_by('cara_penyimpanan', 'ASC')->get_where('tb_penyimpanan', ['deleted_at' => null])->result_array();

		$this->template->load('template/frontend', 'frontend/simulasi', $data);
	}

	function save_simulasi()
	{
		$id_penyimpanan = $this->safe_integer($this->input->post('id_penyimpanan'), 0, 1);
		$id_jenis_pangan = $this->safe_integer($this->input->post('id_jenis_pangan'), 0, 1);
		$masa_simpan = $this->safe_integer($this->input->post('masa_simpan'), 0, 0, 100000);
		$jenis_simpan = $this->safe_string($this->input->post('satuan_masa_simpan'), 20);

		$nama_produk = $this->safe_string($this->input->post('nama_produk'), 255);
		$ket_komposisi = $this->safe_string($this->input->post('ket_komposisi'), 2000);
		$isi_bersih = $this->safe_string($this->input->post('isi_bersih'), 255);
		$tgl_produksi = $this->safe_string($this->input->post('tgl_produksi'), 50);
		$ket_kadaluarsa = $this->safe_string($this->input->post('ket_kadaluarsa'), 255);
		$nama_produsen = $this->safe_string($this->input->post('nama_produsen'), 255);
		$alamat_produsen = $this->safe_string($this->input->post('alamat_produsen'), 1000);

		$arraylabel = [$nama_produk, $ket_komposisi, $isi_bersih, $tgl_produksi, $ket_kadaluarsa, $nama_produsen, $alamat_produsen];

		if (in_array('', $arraylabel, true)) {
			$response = ['success' => false, 'error' => true, 'msg' => 'Pastikan semua field sudah terisi dengan benar'];
			echo json_encode($response);
			return;
		}

		if (!in_array($jenis_simpan, ['hari', 'bulan', 'tahun'], true)) {
			echo json_encode(['success' => false, 'msg' => 'Satuan masa simpan tidak valid.']);
			return;
		}

		if ($id_penyimpanan == 2 || $id_penyimpanan == 3 || ($jenis_simpan == 'hari' && $masa_simpan < 7)) {
			if ($id_jenis_pangan == 157 && $id_penyimpanan != 2 && $id_penyimpanan != 3) {
				$response = ['success' => true, 'msg' => 'Selamat!! Pengajuan izin PIRT anda BERHASIL...'];
				$status = '2';
			} else {
				$response = ['success' => false, 'msg' => 'Maaf!! Pengajuan izin PIRT anda DITOLAK...'];
				$status = '0';
			}
		} else {
			$response = ['success' => true, 'msg' => 'Selamat!! Pengajuan izin PIRT anda BERHASIL...'];
			$status = '2';
		}

		if ($status != '0' && in_array('0', $arraylabel, true)) {
			$response = ['success' => false, 'msg' => 'Informasi yang harus dicantumkan pada label TIDAK LENGKAP. Silahkan melakukan konsultasi dengan Dinas Kesehatan atau Badan POM terkait kelengkapan informasi label.'];
			$status = '1';
		}

		$data = [
			'nama_pelaku_usaha' => $this->safe_string($this->input->post('nama_pelaku_usaha'), 255),
			'nik' => $this->safe_string($this->input->post('nik'), 30),
			'nama_usaha' => $this->safe_string($this->input->post('nama_usaha'), 255),
			'nib' => $this->safe_string($this->input->post('nib'), 30),
			'no_telp' => $this->safe_string($this->input->post('no_telp'), 30),
			'email' => $this->safe_string($this->input->post('email'), 254),
			'id_prov' => $this->safe_integer($this->input->post('id_prov'), 0, 1),
			'id_kota' => $this->safe_integer($this->input->post('id_kota'), 0, 1),
			'id_kecamatan' => $this->safe_integer($this->input->post('id_kecamatan'), 0, 1),
			'id_desa' => $this->safe_integer($this->input->post('id_desa'), 0, 1),
			'alamat_lengkap' => $this->safe_string($this->input->post('alamat_lengkap'), 1000)
		];

		if ($status == '2') {
			$save = $this->simulasi_model->insert($data);
			if (!$save) $response = ['error' => true, 'msg' => 'Pastikan semua field sudah terisi dengan benar'];
		}

		echo json_encode($response);
		exit;
	}

	function penyelenggara_pkp()
	{
		$data['title'] = 'Penyelenggara PKP | SPPIRT';
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] =  $query->get()->result();

		$data['tenaga_pengajar'][] = array();

		// $data['uuid'] = guidv4();

		$this->template->load('template/frontend', 'frontend/penyelenggara_pkp', $data);
	}

	function save_penyelenggara_pkp()
	{

		$param_data = $this->input_data;

		$user = $this->user_model->find($param_data['email'],'email');
		if(isset($user->id_user)){

			$response = array(
				'status' => 'error', 
				'message' => 'Email anda sudah terdaftar di sistem kami, silahkan gunakan email lain',
				'csrf_token'=>$this->security->get_csrf_hash(),
			);
			echo json_encode($response);
			die();

		}else{

			$query = $this->penyelenggara_pkp_model->source();
			$query->where('email',$param_data['email']);
			$query->where('status','PENDING');
			$penyelenggara_pkp = $query->get()->row();
			if(isset($penyelenggara_pkp->id)){

				$response = array(
					'status' => 'error', 
					'message' => 'Registrasi dengan email '.$param_data['email'].' saat ini sedang dalam proses verifikasi data',
					'csrf_token'=>$this->security->get_csrf_hash(),
				);
				echo json_encode($response);
				die();
			}

		}

		$this->penyelenggara_pkp_model->find($param_data['email']);

		$param_data['noreg'] = $this->generateRandomString();
		$param_data['status'] = 'PENDING';

		$provinsi = $this->provinsi_model->find($param_data['id_prov'],'id_prov');
		$param_data['nama_prov'] = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

		$kota = $this->kab_kota_model->find($param_data['id_kota'],'id_kota');
		$param_data['nama_kota'] = isset($kota->nama_kota)?$kota->nama_kota:'';

		$kecamatan = $this->kecamatan_model->find($param_data['id_kecamatan'],'id_kecamatan');
		$param_data['nama_kecamatan'] = isset($kecamatan->nama_kecamatan)?$kecamatan->nama_kecamatan:'';

		$desa = $this->desa_model->find($param_data['id_desa'],'id_desa');
		$param_data['nama_desa'] = isset($desa->nama_desa)?$desa->nama_desa:'';

		$param_data['nama_penyelenggara'] = replace_special_character($param_data['nama_penyelenggara']);
		$param_data['nama_pic'] = replace_special_character($param_data['nama_pic']);
		$param_data['pimpinan_instansi'] = replace_special_character($param_data['pimpinan_instansi']);

		$id = $this->penyelenggara_pkp_model->insert($param_data);

		if(isset($param_data['nama_pengajar']) && count($param_data['nama_pengajar'])>0){
			foreach ($param_data['nama_pengajar'] as $key => $value) {

				$data_pengajar = array(
					'id_penyelenggara_pkp'=>$id,
					'nama_pengajar'=> isset($param_data['nama_pengajar'][$key])?replace_special_character($param_data['nama_pengajar'][$key]):NULL,
					'pendidikan_pengajar'=>isset($param_data['pendidikan_pengajar'][$key])?$param_data['pendidikan_pengajar'][$key]:NULL,
					'link_ijazah'=>isset($param_data['link_ijazah'][$key])?$param_data['link_ijazah'][$key]:NULL,
					'link_sertifikat'=>isset($param_data['link_sertifikat'][$key])?$param_data['link_sertifikat'][$key]:NULL,
				);
				$this->pengajar_model->insert($data_pengajar);

			}
		}

		// $pelatihan_pkp = array(
		// 	'id_penyelenggara_pkp'=>$id,
		// 	'nama_penyelenggara'=> isset($param_data['nama_penyelenggara'])?$param_data['nama_penyelenggara']:NULL,
		// 	'link_kurikulum'=>isset($param_data['link_kurikulum'])?$param_data['link_kurikulum']:NULL,
		// 	'link_perangkat_penilaian'=>isset($param_data['link_perangkat_penilaian'])?$param_data['link_perangkat_penilaian']:NULL,
		// 	'link_sarana'=>isset($param_data['link_sarana'])?$param_data['link_sarana']:NULL,
		// 	'jadwal_penyelenggaraan'=>isset($param_data['jadwal_penyelenggaraan'])?$param_data['jadwal_penyelenggaraan']:NULL,
		// 	'link_surat_pernyataan'=>isset($param_data['link_surat_pernyataan'])?$param_data['link_surat_pernyataan']:NULL,
		// 	'status_pelatihan'=>'PENDING',
		// );
		// $this->pelatihan_pkp_model->insert($pelatihan_pkp);


		// $this->session->set_flashdata("success", "Data berhasil disimpan");
		// redirect("tracking-status?noreg=".$param_data['noreg']);

		$response = array('status' => 'success', 'data'=>$param_data['noreg'], 'message' => 'Registrasi berhasil');
		echo json_encode($response);

	}

	function tracking_status()
	{
		$data['title'] = 'Tracking Status Penyelenggara PKP | SPPIRT';

		$param_data = $this->input_data;
		$noreg = $this->safe_string($param_data['noreg'] ?? '', 20);

		$data['provinsi'] = $this->db->order_by('nama_prov', 'ASC')->get('tb_provinsi')->result_array();
		$data['penyelenggara_pkp'] = $noreg !== '' ? $this->penyelenggara_pkp_model->find($noreg, 'noreg') : null;

		$this->template->load('template/frontend', 'frontend/tracking_status', $data);
	}

	function verifikasi_sertifikat($id)
	{
		$id = $this->safe_string($id, 512);
		$id = encrypt_decrypt('decrypt', $id);

		if (!is_string($id) || $id === '' || strlen($id) > 100) {
			show_404();
			return;
		}

		$pelatihan_pkp_peserta = $this->pelatihan_pkp_peserta_model->find($id, 'nomor_sertifikat');

		$data['title'] = 'Verifikasi Sertifikat | SPPIRT';
		$data['data'] = $pelatihan_pkp_peserta;

		if (!empty($pelatihan_pkp_peserta->nomor_sertifikat)) {
			$data['pelatihan_pkp'] = $this->pelatihan_pkp_model->find($pelatihan_pkp_peserta->id_pelatihan_pkp);
			$data['penyelenggara_pkp'] = $this->penyelenggara_pkp_model->find($pelatihan_pkp_peserta->id_penyelenggara_pkp);
		}

		$this->template->load('template/frontend', 'frontend/verifikasi_sertifikat', $data);
	}
	
	public function paging_page($url, $perpage, $total_rows) {

		$this->load->library('pagination');
		$base_url = base_url($url);
		$base_url .= get_query_string('page');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total_rows;
		$config['per_page'] = $perpage;
		$config['enable_query_strings'] = TRUE;
		$config['page_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config["use_page_numbers"] = TRUE;

		$config['first_link']       = '<i class="icofont-rounded-double-left"></i></a>';
        $config['last_link']        = '<i class="icofont-rounded-double-right"></i></a>';
        $config['prev_link']        = '<i class="icofont-rounded-left"></i></a>';
        $config['next_link']        = '<i class="icofont-rounded-right"></i></a>';
        $config['full_tag_open']    = '<div class="blog-pagination"><ul class="justify-content-center">';
        $config['full_tag_close']   = '</ul></div>';
        $config['num_tag_open']     = '<li>';
        $config['num_tag_close']    = '</li>';
        $config['cur_tag_open']     = '<li class="active"><a href="#">';
        $config['cur_tag_close']    = '</a></li>';
        $config['next_tag_open']    = '<li>';
        $config['next_tagl_close']  = '</li>';
        $config['prev_tag_open']    = '<li>';
        $config['prev_tagl_close']  = 'Next</li>';
        $config['first_tag_open']   = '<li>';
        $config['first_tagl_close'] = '</li>';
        $config['last_tag_open']    = '<li>';
        $config['last_tagl_close']  = '</li>';

		$this->pagination->initialize($config);
		return $this->pagination->create_links();

	}

	private function generateRandomString($length=10)
	{
		$characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	public function sumPengunjung()
	{
		$pengunjung = $this->db->get_where("tb_pengunjung", ["id" => 1])->row();
		$this->db->set([
			"yesterday" => $pengunjung->today,
			"today" => 0
		])
		->update("tb_pengunjung");

		echo "Sukses update pengunjung";
		exit;
	}

	private function safe_integer($value, $default = 0, $min = 0, $max = null)
	{
		if (!is_scalar($value) || is_bool($value)) return $default;

		$value = filter_var($value, FILTER_VALIDATE_INT);

		if ($value === false || $value < $min) return $default;
		if ($max !== null && $value > $max) return $max;

		return $value;
	}

	private function safe_string($value, $max_length = 255)
	{
		if (!is_string($value)) return '';
		return substr(trim($value), 0, $max_length);
	}

	private function safe_encrypted_id($value)
	{
		if (!is_string($value) || $value === '' || strlen($value) > 512) return false;

		$id = encrypt_decrypt('decrypt', $value);

		if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id <= 0) return false;

		return (int) $id;
	}

	public function view_file_upload($path1,$path2,$filename='')
	{

		if($filename==''){
			$filename = $path2;
			$path = $path1;
		}else{
			$path = $path1.'/'.$path2;
		}

		$filename = basename($filename);
		$file_path = FCPATH . 'uploads/'.$path.'/' . $filename;

		if (!is_file($file_path) || !is_readable($file_path)) {
			show_404();
			return;
		}

		$mime_type = mime_content_type($file_path);
		$disposition = (
			$mime_type === 'application/pdf' ||
			strpos($mime_type, 'image/') === 0
		) ? 'inline' : 'attachment';

		header('Content-Type: ' . $mime_type);
		header('Content-Length: ' . filesize($file_path));
		header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode($filename) . '"');
		header('X-Content-Type-Options: nosniff');
		header('Cache-Control: private, no-store, no-cache, must-revalidate');

		readfile($file_path);
		exit;
	}
}
