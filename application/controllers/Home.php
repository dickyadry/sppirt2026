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

		//load dashboard on public
		$this->load->model('Dashboard_Model');
		// end model dashboard on public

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

		// // Generate atau ambil device token
		// $deviceToken = $this->input->cookie('sppirt_device_token', TRUE);

		// if (!$deviceToken || !preg_match('/^[a-f0-9]{64}$/', $deviceToken)) {
		// 	$deviceToken = bin2hex(random_bytes(32));

		// 	$this->input->set_cookie(
		// 		'sppirt_device_token',
		// 		$deviceToken,
		// 		31536000,
		// 		'',
		// 		'/',
		// 		'',
		// 		is_https(),
		// 		TRUE
		// 	);
		// }

		// // Cek apakah device sudah pernah mengisi polling
		// $existingPolling = $this->db
		// 	->where('device_token', $deviceToken)
		// 	->get('tb_polling')
		// 	->row();

		// $hasPolled = $existingPolling !== NULL;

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
		//$this->db->select('*');
		//$this->db->from('tb_berita');
		//$this->db->limit(9, 'DESC');
		//$berita = $this->db->get()->result_array();
		
		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:6;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$q = isset($this->input_data['q'])?$this->input_data['q']:"";
		$q = $this->security->xss_clean($q);

		$query = $this->berita_model->source();
		
		
		$total_data = $query->count_all_results();

		$query = $this->berita_model->source();
		
		$query->limit($limit,$start);
		$query->where('deleted_at', null);
		$query->order_by('created_at','DESC');
		$berita = $query->get()->result_array();

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('berita',$limit,$total_data);
		$data['title'] = $title;
		$data['berita'] = $berita;
		
		
		$this->template->load('template/frontend', 'frontend/berita', $data);
	}

	function detail_berita()
	{
		$title = 'Detail Berita';
		$slug = $this->uri->segment(3);
		if(!empty($slug)){
			if(strlen($slug) < 30){
				redirect('404_override');
			}
			else{
				$id = encrypt_decrypt('decrypt', $slug);
				$detail_berita = $this->db->get_where('tb_berita', ['id_berita' => $id])->row_array();
				$this->db->select('*');
				$this->db->from('tb_berita');
				$this->db->limit(6, 'DESC');
				$berita_terbaru = $this->db->get()->result_array();
				
				$data = [
					'title' => $title,
					'detail_berita' => $detail_berita,
					'berita_terbaru' => $berita_terbaru,
				];
				$this->template->load('template/frontend', 'frontend/detail_berita', $data);
			}
		}
		else{
			redirect('404_override');
		}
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

	// function submitPolling(){
	// 	$catatan = $this->input->post('catatan');
	// 	$email = $this->input->post('email');
	// 	$polling = $this->input->post('polling');
	// 	$masukan = $this->input->post('masukan');
	// 	$polling = intval($polling);
	// 	$ip = $this->input->post('ip');

	// 	$data = array(
	// 		'polling' => $polling,
	// 		'catatan' => $this->security->xss_clean($catatan),
	// 		'email' => $this->security->xss_clean($email),
	// 		'masukan' => (!empty($masukan))?$masukan:NULL,
	// 		'ip' => $ip
	// 	);

	// 	$this->security->xss_clean($data);
	// 	return $this->db->insert('tb_polling', $data);

	// 	$response = array('status' => 'success', 'message' => 'Penilaian berhasil dikirim!');
	// 	echo json_encode($response);
	// }

	function submitPolling()
	{
		$this->load->helper('cookie');

		// Ambil data dari request
		$catatan = $this->input->post('catatan', TRUE);
		$email = $this->input->post('email', TRUE);
		$polling = intval($this->input->post('polling'));
		$masukan = $this->input->post('masukan', TRUE);

		// Ambil device token dari cookie
		$deviceToken = $this->input->cookie('sppirt_device_token', TRUE);

		// Validasi device token
		if (empty($deviceToken) || !preg_match('/^[a-f0-9]{64}$/', $deviceToken)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Identitas perangkat tidak ditemukan. Silakan refresh halaman.'
			]);
			return;
		}

		// Validasi rating
		if ($polling < 1 || $polling > 5) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Rating tidak valid.'
			]);
			return;
		}

		// Cek apakah perangkat sudah pernah mengisi polling
		$existing = $this->db
			->where('device_token', $deviceToken)
			->get('tb_polling')
			->row();

		if ($existing) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Anda sudah pernah mengisi polling.'
			]);
			return;
		}

		// Ambil IP langsung dari server
		$ip = $this->input->ip_address();

		// Siapkan data polling
		$data = [
			'polling' => $polling,
			'catatan' => $catatan,
			'email' => $email,
			'masukan' => !empty($masukan) ? $masukan : NULL,
			'ip' => $ip,
			'device_token' => $deviceToken
		];

		// Simpan polling
		$insert = $this->db->insert('tb_polling', $data);

		if ($insert) {
			echo json_encode([
				'status' => 'success',
				'message' => 'Penilaian berhasil dikirim!'
			]);
		} else {
			// Termasuk jika terjadi duplicate key pada device_token
			echo json_encode([
				'status' => 'error',
				'message' => 'Gagal menyimpan penilaian atau perangkat sudah pernah mengisi.'
			]);
		}
	}

	function cek_sppirt()
	{
		$data['title'] = 'Cek SPPIRT | SPPIRT';
		
		$limit	= $this->input->get('limit') ? $this->input->get('limit', TRUE) : 10;
		$page	= $this->input->get('page') ? $this->input->get('page', TRUE) : 1;
		$start	= $this->input->get('page') ?(($page-1)*$limit) : 0;

		$q		= $this->input->get('q') ? $this->input->get('q', TRUE) : "";
		$key	= $this->input->get('key') ? $this->input->get('key', TRUE) : "";

		$data['widget'] = $this->recaptcha->getWidget();
		$data['script'] = $this->recaptcha->getScriptTag();

		if ($this->input->get('q') && empty(trim($q))) {
			echo '<script type="text/javascript">'; 
			echo 'alert("Harap isi kata kunci pencarian");'; 
			echo 'window.location.href = "cek-sppirt";';
			echo '</script>';
			die();
		}

		if (!empty($key) && !empty(trim($q))) {

			if (!$this->session->userdata('captcha_verified')) {
				$recaptcha = $this->input->get('g-recaptcha-response');
				if (!$recaptcha) {
					echo '<script type="text/javascript">'; 
					echo 'alert("Harap isi captcha");'; 
					echo 'window.location.href = "cek-sppirt";';
					echo '</script>';
					die();
				}

				$response = $this->recaptcha->verifyResponse($recaptcha);
							
				if (!isset($response['success']) or $response['success'] === false) {
					echo '<script type="text/javascript">'; 
					echo 'alert("Captcha tidak valid");'; 
					echo 'window.location.href = "cek-sppirt";';
					echo '</script>';
					die();
				}
			}

			if(isset($_COOKIE[$this->config->item('csrf_cookie_name')]) && $_COOKIE[$this->config->item('csrf_cookie_name')]==$this->input->get('csrf_token_sppirt')) {

				// $param['token_csrf'] = $_COOKIE[$this->config->item('csrf_cookie_name')];
				// $this->load->helper('cookie');
				// delete_cookie($this->config->item('csrf_cookie_name'));

				// $name   = $this->config->item('csrf_cookie_name');
		        // $value  = $this->security->get_csrf_hash().''.time();
		        // $expire = time()+1000;
		        // $path  = '/';
		        // $secure = TRUE;

		        // setcookie($name,$value,$expire,$path); 

			}else{

				echo '<script type="text/javascript">'; 
				echo 'alert("Token Expired");'; 
				echo 'window.location.href = "cek-sppirt";';
				echo '</script>';
				die();

			}
			
			$this->db->start_cache();
			$query	= $this->db->from("tb_pengajuan_sppirt");
			$query->select(["*", "tb_user.status_verifikasi_pkp", "tb_user.status_verifikasi_cara_pembuatan", "tb_user.status_dikembalikan"]);
			$query->join("tb_user", "tb_user.id_user = tb_pengajuan_sppirt.id_user", "inner");
			$query->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan'); //tambahan per 6 maret 2025
			$query->join('tb_input_label_produk', 'tb_input_label_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan'); //tambahan per 6 maret 2025
			$query->where("tb_pengajuan_sppirt.status_pengajuan", '2');

			$query->group_start();
			$query->like("tb_pengajuan_sppirt.".$key, $q);
			if ($key == "no_sppirt") {
				$query->or_like("tb_pengajuan_sppirt.no_sppirt_lama", $q);
			}
			$query->group_end();

			$this->db->stop_cache();

			$total_data	= $query->count_all_results();

			$query->limit($limit, $start);
			$query->order_by('tb_pengajuan_sppirt.created_at', 'DESC');
			$results = $query->get()->result_array();
 			
			$this->db->flush_cache();

			$param['total_data'] = $total_data;
			$param['limit'] = $limit;
			$param['start'] = $start;
			$param['pagination'] = $this->paging_page('cek-sppirt', $limit, $total_data);
			$param['results'] = $results;
			//$param['q'] = $q;
			$param['q'] = $this->security->xss_clean($q);

			// print_r($param)
			$this->session->set_userdata('captcha_verified', true);
			$data['search_list'] = $this->load->view('frontend/cek_sppirt/list', $param, true);
		}
		
		if (!isset($data["search_list"])) $this->session->set_userdata('captcha_verified', false);
		$this->template->load('template/frontend', 'frontend/cek_sppirt/index', $data);
	}

	function show_sppirt($id)
	{
		$id = encrypt_decrypt("decrypt", $id);
		$query	= $this->db->from("tb_pengajuan_sppirt");
		$query->where("id_pengajuan", $id);
		$result = $query->get()->row_array();

		$data['result'] = $result;
		$data['result']['user'] = $this->db->from("tb_user")->join('tb_provinsi', 'tb_provinsi.id_prov = tb_user.id_prov')->join('tb_kota', 'tb_kota.id_kota = tb_user.id_kota')->where("id_user", $result["id_user"])->get()->row_array();
		$data['result']['produk'] = $this->db->from("tb_input_data_produk")->where("id_pengajuan", $id)->get()->row_array();
		$data['result']['kemasan'] = $this->db->from("tb_jenis_kemasan")->where("id_jenis_kemasan", $data['result']['produk']['id_jenis_kemasan'])->get()->row_array();
		$data['result']['jenis_pangan'] = $this->db->from("tb_jenis_pangan")->where("id_jenis_pangan", $data['result']['produk']['id_jenis_pangan'])->get()->row_array();
		$data['result']['kategori_jenis_pangan'] = $this->db->from("tb_kategori_jenis_pangan")->where("id_kategori_jenis_pangan", $data['result']['produk']['id_kategori_jenis_pangan'])->get()->row_array();
		echo $this->load->view('frontend/cek_sppirt/detail', $data, true);
		exit;
	}

	function list_kbli()
	{
		$data['title'] = 'KBLI | SPPIRT';

		$limit	= $this->input->get('limit') ? $this->input->get('limit', TRUE) : 50;
		$page	= $this->input->get('page') ? $this->input->get('page', TRUE) : 1;
		$start	= $this->input->get('page') ?(($page-1)*$limit) : 0;

		$q		= $this->input->get('q') ? $this->input->get('q', TRUE) : "";
		$search_columns = [
			"kode",
			"jenis",
			"deskripsi",
			"nama_jenis_pangan",
			"keterangan",
		];		

		$this->db->start_cache();
		$query	= $this->db->from("tb_kbli");
		$query->where("status", 1);
		$query->where("deleted_at", null);
		
		if (!empty($q)) {
			$query->group_start();
			foreach ($search_columns as $key => $column) {
				$query->or_like($column, $q);
			}
			$query->group_end();
		}

		$this->db->stop_cache();

		$total_data	= $query->count_all_results();

		$query->limit($limit, $start);
		$query->order_by('kode', 'ASC');
		$results = $query->get()->result_array();
		
		$this->db->flush_cache();

		$param['total_data'] = $total_data;
		$param['limit'] = $limit;
		$param['start'] = $start;
		$param['pagination'] = $this->paging_page('kbli', $limit, $total_data);
		$param['results'] = $results;
		//$param['q'] = $q;
		$param['q'] = $this->security->xss_clean($q);
		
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
		$id_penyimpanan = $this->input->post('id_penyimpanan', true);
		$id_jenis_pangan = $this->input->post('id_jenis_pangan', true);
		$masa_simpan = $this->input->post('masa_simpan', true);
		$jenis_simpan = $this->input->post('satuan_masa_simpan', true);

		$nama_produk = $this->input->post('nama_produk', true);
		$ket_komposisi = $this->input->post('ket_komposisi', true);
		$isi_bersih = $this->input->post('isi_bersih', true);
		$tgl_produksi = $this->input->post('tgl_produksi', true);
		$ket_kadaluarsa = $this->input->post('ket_kadaluarsa', true);
		$nama_produsen = $this->input->post('nama_produsen',TRUE);
		$alamat_produsen = $this->input->post('alamat_produsen',TRUE);

		$arraylabel = [
			$nama_produk,
			$ket_komposisi,
			$isi_bersih,
			$tgl_produksi,
			$ket_kadaluarsa,
			$nama_produsen,
			$alamat_produsen
		];

		if (in_array(null, $arraylabel)) {
			$response =  [
				'success' => false,
				'error' => true,
				'msg' => 'Pastikan semua field sudah terisi dengan benar'
			];
		} else {			
			if ($id_penyimpanan == 2 || $id_penyimpanan == 3 || $jenis_simpan == 'hari'  && $masa_simpan < 7) {
				if ($id_jenis_pangan == 157 && $id_penyimpanan != 2 && $id_penyimpanan != 3) {
					$response =  [
						'success' => true,
						'msg' => 'Selamat!! Pengajuan izin PIRT anda BERHASIL...'
					];
					$status = '2';
				} else {
					$response =  [
						'success' => false,
						'msg' => 'Maaf!! Pengajuan izin PIRT anda DITOLAK...'
					];
					$status = '0';
				}
			} else {
				$response =  [
					'success' => true,
					'msg' => 'Selamat!! Pengajuan izin PIRT anda BERHASIL...'
				];
				$status = '2';
			}
			
			
			if ($status != '0') {
				if (in_array('0', $arraylabel)) {
					$response =  [
						'success' => false,
						'msg' => 'Informasi yang harus dicantumkan pada label TIDAK LENGKAP. Silahkan melakukan konsultasi dengan Dinas Kesehatan atau Badan POM terkait kelengkapan informasi label. Perbaikan data dapat dilakukan paling cepat 24 jam dari waktu pengajuan.'
					];
					$status = '1';
				}
			}

			$data = [
				'nama_pelaku_usaha'	=> $this->input->post("nama_pelaku_usaha", TRUE),
				'nik'				=> $this->input->post("nik", TRUE),
				'nama_usaha'		=> $this->input->post("nama_usaha", TRUE),
				'nib'				=> $this->input->post("nib", TRUE),
				'no_telp'			=> $this->input->post("no_telp", TRUE),
				'email'				=> $this->input->post("email", TRUE),
				'id_prov'			=> $this->input->post("id_prov", TRUE),
				'id_kota'			=> $this->input->post("id_kota", TRUE),
				'id_kecamatan'		=> $this->input->post("id_kecamatan", TRUE),
				'id_desa'			=> $this->input->post("id_desa", TRUE),
				'alamat_lengkap'	=> $this->input->post("alamat_lengkap", TRUE),
			];

			$this->security->xss_clean($data);
			if ($status == 2) {
				$save = $this->simulasi_model->insert($data);
				if ((bool)$save === false) {
					$response = ['error' => true, 'msg' => 'Pastikan semua field sudah terisi dengan benar'];
				}
			}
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
		$noreg = isset($param_data['noreg'])?$param_data['noreg']:'';

		$data['provinsi'] = $this->db->order_by('nama_prov', 'ASC')->get('tb_provinsi')->result_array();
		$data['penyelenggara_pkp'] = $this->penyelenggara_pkp_model->find($noreg,'noreg');
		$this->template->load('template/frontend', 'frontend/tracking_status', $data);

	}

	function verifikasi_sertifikat($id)
	{


		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data['title'] = 'Verifikasi Sertifikat | SPPIRT';
		
		$pelatihan_pkp_peserta = $this->pelatihan_pkp_peserta_model->find($id,'nomor_sertifikat');
		$data['data'] = $pelatihan_pkp_peserta;
		if(isset(($data['data']->nomor_sertifikat)) && !empty($data['data']->nomor_sertifikat)){

			$data['pelatihan_pkp'] = $this->pelatihan_pkp_model->find($pelatihan_pkp_peserta->id_pelatihan_pkp);
			$data['penyelenggara_pkp'] = $this->penyelenggara_pkp_model->find($pelatihan_pkp_peserta->id_penyelenggara_pkp);

			$this->template->load('template/frontend', 'frontend/verifikasi_sertifikat', $data);

		}else{

			$this->template->load('template/frontend', 'frontend/verifikasi_sertifikat', $data);

		}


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
}
