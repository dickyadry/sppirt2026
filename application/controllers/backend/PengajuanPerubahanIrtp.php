<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PengajuanPerubahanIrtp extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->library('image_lib');

        $this->user_model = new GeneralModel("tb_user");
        $this->role_model = new GeneralModel("tb_role");
        $this->provinsi_model = new GeneralModel("tb_provinsi");
        $this->kab_kota_model = new GeneralModel("tb_kota");
        $this->kecamatan_model = new GeneralModel("tb_kecamatan");
        $this->desa_model = new GeneralModel("tb_desa");

        $this->load->model('Datatable_Model');
        $this->load->model('PengajuanPerubahanIrtp_Model');
        $this->load->model('Chat_Model');

        $this->userData = $this->session->userdata('userData');
    }

    var $column_order = [null,'created_at', 'nib', 'nama_pelaku_usaha', null, 'status', 'created_at', 'approved_at'];
    var $column_search = ['tb_user.nib', 'tb_user.nama_pelaku_usaha', 'tb_pengajuan_perubahan_irtp.status', 'tb_pengajuan_perubahan_irtp.created_at'];
    var $order = ['id_pengajuan_perubahan' => 'DESC'];

    public function index()
    {
        $data["title"]              = "Pengajuan Perubahan IRTP";
        $data["breadcrumb"]         = breadcrumb('Pengajuan Perubahan IRTP', 'backend/pengajuan-perubahan-irtp');
        $data["is_pelaku_usaha"]    = $this->userData['id_role'] == 2;
     
        if ($this->input->get("mode") && $this->input->get("mode") === "get-user-data") {
            return $this->getUserData();
        }
     
        if ($this->input->get("mode") && $this->input->get("mode") === "get-pirt") {
            return $this->getPirtData($this->input->get("id_pengajuan"));
        }

        $this->template->load('template/backend', 'backend/pengajuan_perubahan_irtp/list', $data);
    }

    public function getDataPengajuanPerubahanIrtp()
    {
        if ($this->input->is_ajax_request()) {
            $is_pelaku_usaha = $this->userData['id_role'] == 2;
            $where = ['tb_pengajuan_perubahan_irtp.deleted_at' => null];

            switch ($this->userData['id_role']) {
                case 2: // Pelaku Usaha
                    $where["tb_pengajuan_perubahan_irtp.id_user"] = $this->userData["id"];
                    break;
                case 3: // Dinkes Kota
                    $where["tb_user.id_kota"] = $this->userData["id_kota"];
                    break;
                case 5: // Dinkes Provinsi
                    $where["tb_user.id_prov"] = $this->userData["id_prov"];
                    break;
                default:
                    break;
            }

            $query = [
                'table' => 'tb_pengajuan_perubahan_irtp',
                'select' => ['tb_pengajuan_perubahan_irtp.*', 'tb_user.nib AS nib', 'tb_user.nama_pelaku_usaha AS nama_pelaku_usaha'],
                'where' => $where,
                'join' => [
                    // ['tb_pengajuan_sppirt', 'tb_pengajuan_sppirt.id_pengajuan = tb_pengajuan_perubahan_irtp.id_pengajuan', 'inner'],
                    ['tb_user', 'tb_user.id_user = tb_pengajuan_perubahan_irtp.id_user', 'inner']
                ]
            ];

            $lists = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];

            /**
             * 0 = menunggu konfirmasi
             * 1 = diterima
             * 2 = ditolak
             */
            $icons = [
                "<i class='fa fa-clock-o fa-lg text-warning'></i>",
                "<i class='fa fa-check-circle fa-lg text-success'></i>",
                "<i class='fa fa-times-circle fa-lg text-danger'></i>",
            ];

            foreach ($lists as $list) {
                $perubahan_data_usaha   = $list->perubahan_data_usaha == 1 ? "<div class='badge badge-primary mr-1'>Data Usaha</div>" : null;
                $perubahan_data_produk  = $list->perubahan_data_produk == 1 ? "<div class='badge badge-success'>Data Produk</div>" : null;
                $no_sppirt = null;
                if ($list->id_pengajuan) {
                    $get_pengajuan = $this->db->get_where("tb_pengajuan_sppirt", ["id_pengajuan" => $list->id_pengajuan])->row();
                    if ($get_pengajuan) {
                        $no_sppirt = $get_pengajuan->no_sppirt;
                    }
                }

                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $no_sppirt ?? "-";
                $row[] = $list->nib;
                $row[] = $list->nama_pelaku_usaha;
                $row[] = implode("", array_filter([$perubahan_data_usaha, $perubahan_data_produk], function($item) { return $item; }));
                $row[] = $icons[$list->status];
                $row[] = date('d-m-Y', strtotime($list->created_at));
                $row[] = $list->approved_at ? date('d-m-Y', strtotime($list->approved_at)) : "-";

                $action = "<div class='text-left'>";
                if ($list->status == 1) $action .= "<a href='". base_url('backend/pengajuan-perubahan-irtp/detail/' . encrypt_decrypt('encrypt', $list->id_pengajuan_perubahan)) ."' class='btn btn-primary shadow btn-xs sharp mr-1'><i class='fa fa-eye'></i></a>";
                if ($list->status != 1) {
                    if ($is_pelaku_usaha === false) {
                        $action .= "<a href='". base_url('backend/pengajuan-perubahan-irtp/verify/' . encrypt_decrypt('encrypt', $list->id_pengajuan_perubahan)) ."' class='btn btn-info shadow btn-xs sharp mr-1'><i class='fa fa-check-square-o'></i></a>";
                    }
                    
                    if ($is_pelaku_usaha === true) {
                        $action .= "<a href='". base_url('backend/pengajuan-perubahan-irtp/edit/' . encrypt_decrypt('encrypt', $list->id_pengajuan_perubahan)) ."' class='btn btn-warning shadow btn-xs sharp mr-1'><i class='fa fa-pencil'></i></a>";
                    }
                    
                    if ($is_pelaku_usaha === false) {
                        $action .= "<a href='#' id='btn-delete-". $list->id_pengajuan_perubahan ."' onclick='ButtonDelete(". $list->id_pengajuan_perubahan .")' class='btn btn-danger shadow btn-xs sharp'><i class='fa fa-trash'></i></a>";
                    }
                }

                $action .= "</div>";

                $row[]  = $action;
                $data[] = $row;
            }

            $output = [
                'draw' => @$_POST['draw'],
                'recordsTotal' => $this->Datatable_Model->countAll($query),
                'recordsFiltered' => $this->Datatable_Model->countFilters($query, $this->column_order, $this->column_search, $this->order),
                'data' => $data,
            ];

            echo json_encode($output);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    public function create()
    {
        $data['title']              = 'Buat Pengajuan Perubahan IRTP';
        $data['breadcrumb']         = breadcrumb('Buat Pengajuan Perubahan IRTP', 'backend/pengajuan-perubahan-irtp/buat-pengajuan');
        $data['target_url']         = base_url('backend/pengajuan-perubahan-irtp/tambah');
        $data['mode']               = "create";
        $data['is_pelaku_usaha']    = $this->userData['id_role'] == 2;
        $data['provinsi']           = $this->db->order_by('nama_prov', 'ASC')->get_where('tb_provinsi', ['deleted_at' => null])->result_array();
        $data['jeniskemasan']       = $this->db->order_by('id_jenis_kemasan', 'ASC')->get_where('tb_jenis_kemasan', ['deleted_at' => null])->result_array();
        $data['irtp']               = $this->db->order_by('created_at', 'DESC')
                                                ->get_where('tb_pengajuan_sppirt', ['nib' => $this->userData['nib'], 'status_pengajuan !=' => '0', 'deleted_at' => null])
                                                ->result_array();
        
        $this->template->load('template/backend', 'backend/pengajuan_perubahan_irtp/form', $data);
    }

    private function _validation()
    {
        $this->form_validation->set_rules('perubahan_data_usaha', 'Perubahan Data Label', 'callback_validate_form');
        $this->form_validation->set_rules('perubahan_data_produk', 'Perubahan Data Produk', 'callback_validate_form');
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    public function validate_form($str) {
        $perubahan_data_usaha = $this->input->post('perubahan_data_usaha', true);
        $perubahan_data_produk = $this->input->post('perubahan_data_produk', true);

        if (empty($perubahan_data_usaha) && empty($perubahan_data_produk)) {
            $this->form_validation->set_message('validate_form', 'Salah satu dari Perubahan Data Label atau Perubahan Data Produk harus diisi.');
            return FALSE;
        }

        return TRUE;
    }

    private function sendNotification($receiver, $status, $message)
    {
        $payload = [
            "user_id"       => $receiver,
            "type"          => "Pengajuan Perubahan IRTP",
            "status"        => $status,
            "keterangan"    => $message,
            "created_at"    => date('Y-m-d H:i:s'),
            "read"          => 0,
        ];

        $this->db->insert("tb_notification", $payload);
    }

    private function uploadFile($name, $path)
	{
		if (!is_dir($path)) mkdir($path);
		
		$this->load->helper('string');
		$random = random_string('alnum', 4);
		$config = [
			'upload_path' => $path,
			'allowed_types' => 'jpg|jpeg|png',
			'max_size' => '5000',
			'encrypt_name' => true,
			'file_name' => $name . '-' . date('d-m-Y') . '-' . $random,
		];

		$this->load->library('upload', $config);
		if (!$this->upload->do_upload($name)) {
			return ['errors' => $this->upload->display_errors(), 'status' => false];
		}

		return ['file_name' => $this->upload->data('file_name'), 'status' => true];;
	}

    public function store()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $payload            = $this->input->post(NULL, true);
                $payload            = $this->security->xss_clean($payload);
                $payload["id_user"] = $this->userData["id"];
                unset(
                    $payload["nama_produk"],
                    $payload["ket_komposisi"],
                    $payload["isi_bersih"],
                    $payload["halal"],
                    $payload["tgl_produksi"],
                    $payload["kode_produksi"],
                    $payload["ket_kadaluarsa"],
                    $payload["asal_usul"],
                    $payload["informasi_nilai_gizi"],
                    $payload["kel_lainnya"],
                    $payload["nama_produsen"],
                    $payload["alamat_produsen"],
                    $payload["upload_rancangan"],
                );

                if (isset($payload["isi_bersih_produk"]) && !empty($payload["isi_bersih_produk"])) {
                    $isi_bersih_produk = json_decode($payload["isi_bersih_produk"]);
                    $data_isi_bersih = [];
                    foreach ($isi_bersih_produk as $key => $value) {
                        $data_isi_bersih[] = $value->value;
                    }

                    $payload["isi_bersih_produk"] = implode(",", $data_isi_bersih);
                }
                
                $payload = array_filter($payload);
                $id_pengajuan_perubahan = $this->PengajuanPerubahanIrtp_Model->insert($payload);
                add_log_activity('INSERT', $this->db->last_query(), ['tb_pengajuan_perubahan_irtp'], $this->session->userdata('userData')["id"]);

                if (isset($payload["perubahan_data_label"]) && $payload["perubahan_data_label"] == 1) {
                    $nama_produk = $this->input->post('nama_produk', true);
                    $ket_komposisi = $this->input->post('ket_komposisi', true);
                    $isi_bersih = $this->input->post('isi_bersih', true);
                    $halal = $this->input->post('halal', true);
                    $tgl_produksi = $this->input->post('tgl_produksi', true);
                    $ket_kadaluarsa = $this->input->post('ket_kadaluarsa', true);
                    $asal_usul = $this->input->post('asal_usul', true);
                    $kel_lainnya = $this->input->post('kel_lainnya', true);
                    $informasi_nilai_gizi = $this->input->post('informasi_nilai_gizi', true);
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
                        $response['error']      = null;
                        $response['status']     = false;
                        $response['message']    = 'Pastikan semua field sudah terisi dengan benar';

                        echo json_encode($response);
                        exit;
                    }

                    $upload_rancangan_label = $this->uploadFile('upload_rancangan', './uploads/pengajuan-perubahan');
                    if ($upload_rancangan_label["status"] === false) {
                        echo json_encode([
                            'success'   => false,
                            'error'     => true,
                            'message'   => 'Gagal upload rancangan label',
                            'track'     => $upload_rancangan_label["errors"]
                        ]);

                        exit;
                    }

                    $rancangan_label = $upload_rancangan_label["file_name"];
                    $datalabelproduk = [
                        'id_pengajuan_perubahan'    => $id_pengajuan_perubahan,
                        'nama_produk'               => $nama_produk,
                        'ket_komposisi'             => $ket_komposisi,
                        'isi_bersih'                => $isi_bersih,
                        'halal'                     => $halal,
                        'tgl_produksi'              => $tgl_produksi,
                        'ket_kadaluarsa'            => $ket_kadaluarsa,
                        'asal_usul'                 => $asal_usul,
                        'informasi_nilai_gizi'      => $informasi_nilai_gizi,
                        'kel_lainnya'               => $kel_lainnya,
                        'nama_produsen'             => $nama_produsen,
                        'alamat_produsen'           => $alamat_produsen,
                        'upload_rancangan'          => $rancangan_label,
                    ];

                    $this->db->insert('tb_input_perubahan_label_produk', $datalabelproduk);
                    add_log_activity('INSERT', $this->db->last_query(), ['tb_input_perubahan_label_produk'], $this->session->userdata('userData')["id"]);
                }

                $response = [
                    'status'    => true,
                    'message'   => "Berhasil membuat pengajuan"
                ];

                // Kirim Notifikasi ke Dinkes Kota User
                $dinkes_user = $this->db->get_where("tb_user", ["id_role" => 3, "id_kota" => $this->userData["id_kota"], "deleted_at" => null])->row();
                if ($dinkes_user && isset($payload["id_pengajuan"])) {
                    $sppirt = $this->db->get_where("tb_pengajuan_sppirt", ["id_pengajuan" => $payload["id_pengajuan"]])->row();
                    $this->sendNotification($dinkes_user->id_user, "Pengajuan Perubahan IRTP", "Pengajuan perubahan data IRTP baru untuk [{$sppirt->no_sppirt}] {$sppirt->nama_produk_pangan}");
                }
            } else {
                $response['error'] = getErrorValidation();
                $response['status'] = false;
                $response['message'] = 'Gagal membuat pengajuan';
            }

            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    private function getFormdata($id_pengajuan_perubahan)
    {
        $pengajuan                  = $this->PengajuanPerubahanIrtp_Model->getDataById($id_pengajuan_perubahan);
        if ($pengajuan == null) return show_404();

        $data['data']               = $pengajuan;
        $data['sppirt']             = $this->db->get_where("tb_pengajuan_sppirt", ["tb_pengajuan_sppirt.id_pengajuan" => $pengajuan["id_pengajuan"]])
                                            ->row_array();

        if (!$data["sppirt"]) {
            $data["sppirt"]["id_user"] = $pengajuan["id_user"];
        }
        
        $data["sppirt"]["user"]         = isset($data["sppirt"]["id_user"]) ? $this->db->get_where("tb_user", ["id_user" => $data["sppirt"]["id_user"]])->row_array() : [];
        $data["sppirt"]["provinsi"]     = isset($data["sppirt"]["user"]["id_prov"]) ? $this->db->get_where("tb_provinsi", ["id_prov" => $data["sppirt"]["user"]["id_prov"]])->row_array() : [];
        $data["sppirt"]["kota"]         = isset($data["sppirt"]["user"]["id_kota"]) ? $this->db->get_where("tb_kota", ["id_kota" => $data["sppirt"]["user"]["id_kota"]])->row_array() : [];
        $data["sppirt"]["kecamatan"]    = isset($data["sppirt"]["user"]["id_kecamatan"]) ? $this->db->get_where("tb_kecamatan", ["id_kecamatan" => $data["sppirt"]["user"]["id_kecamatan"]])->row_array() : [];
        $data["sppirt"]["desa"]         = isset($data["sppirt"]["user"]["id_desa"]) ? $this->db->get_where("tb_desa", ["id_desa" => $data["sppirt"]["user"]["id_desa"]])->row_array() : [];
        $data["sppirt"]["produk"]       = isset($data["sppirt"]["id_pengajuan"]) ? $this->db->get_where("tb_input_data_produk", ["id_pengajuan" => $data["sppirt"]["id_pengajuan"]])->row_array() : [];
        $data["sppirt"]["kemasan"]      = isset($data["sppirt"]["produk"]["id_jenis_kemasan"]) ? $this->db->get_where("tb_jenis_kemasan", ["id_jenis_kemasan" => $data["sppirt"]["produk"]["id_jenis_kemasan"]])->row_array() : [];

        $data['is_pelaku_usaha']    = $this->userData['id_role'] == 2;
        $data['provinsi']           = $this->db->order_by('nama_prov', 'ASC')->get_where('tb_provinsi', ['deleted_at' => null])->result_array();
        $data['kota']               = $pengajuan["id_prov"] ? $this->db->order_by('nama_kota', 'ASC')->get_where('tb_kota', ['id_prov' => $pengajuan["id_prov"]])->result_array() : [];
        $data['kecamatan']          = $pengajuan["id_kota"] ? $this->db->order_by('nama_kecamatan', 'ASC')->get_where('tb_kecamatan', ['id_kota' => $pengajuan["id_kota"]])->result_array() : [];
        $data['desa']               = $pengajuan["id_kecamatan"] ? $this->db->order_by('nama_desa', 'ASC')->get_where('tb_desa', ['id_kecamatan' => $pengajuan["id_kecamatan"]])->result_array() : [];
        $data['jeniskemasan']       = $this->db->order_by('id_jenis_kemasan', 'ASC')->get_where('tb_jenis_kemasan', ['deleted_at' => null])->result_array();
        $data['irtp']               = $this->db->order_by('created_at', 'DESC')
                                                ->get_where('tb_pengajuan_sppirt', ['nib' => $pengajuan["user"]["nib"], 'status_pengajuan !=' => '0', 'deleted_at' => null])
                                                ->result_array();
                    
        return $data;
    }

    private function getUserData()
    {
        $id_user = $this->userData["id"];
        $data["user"]         = isset($id_user) ? $this->db->get_where("tb_user", ["id_user" => $id_user])->row_array() : [];
        $data["provinsi"]     = isset($data["user"]["id_prov"]) ? $this->db->get_where("tb_provinsi", ["id_prov" => $data["user"]["id_prov"]])->row_array() : [];
        $data["kota"]         = isset($data["user"]["id_kota"]) ? $this->db->get_where("tb_kota", ["id_kota" => $data["user"]["id_kota"]])->row_array() : [];
        $data["kecamatan"]    = isset($data["user"]["id_kecamatan"]) ? $this->db->get_where("tb_kecamatan", ["id_kecamatan" => $data["user"]["id_kecamatan"]])->row_array() : [];
        $data["desa"]         = isset($data["user"]["id_desa"]) ? $this->db->get_where("tb_desa", ["id_desa" => $data["user"]["id_desa"]])->row_array() : [];

        echo json_encode($data);
        exit;
    }

    private function getPirtData($id_pengajuan)
    {
        $data["sppirt"]             = $this->db->get_where("tb_pengajuan_sppirt", ["tb_pengajuan_sppirt.id_pengajuan" => $id_pengajuan])->row_array();
        $data["produk"]   = isset($data["sppirt"]["id_pengajuan"]) ? $this->db->get_where("tb_input_data_produk", ["id_pengajuan" => $data["sppirt"]["id_pengajuan"]])->row_array() : [];
        $data["kemasan"]  = isset($data["produk"]["id_jenis_kemasan"]) ? $this->db->get_where("tb_jenis_kemasan", ["id_jenis_kemasan" => $data["produk"]["id_jenis_kemasan"]])->row_array() : [];

        echo json_encode($data);
        exit;
    }

    public function verify($id_pengajuan_perubahan)
    {
        $data['title']              = 'Verifikasi Pengajuan Perubahan IRTP';
        $data['breadcrumb']         = breadcrumb('Verifikasi Pengajuan Perubahan IRTP', 'backend/pengajuan-perubahan-irtp/verifikasi-pengajuan');
        $data['mode']               = "verification";
        $data['target_url']         = base_url('backend/pengajuan-perubahan-irtp');
        $data['approve_url']        = base_url('backend/pengajuan-perubahan-irtp/approve/' . $id_pengajuan_perubahan);
        $data['reject_url']         = base_url('backend/pengajuan-perubahan-irtp/reject/' . $id_pengajuan_perubahan);

        $id_pengajuan_perubahan     = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);
        $data = array_merge($data, $this->getFormdata($id_pengajuan_perubahan));

        $nib = isset($data['data']['user']['nib'])?$data['data']['user']['nib']:'';
        $inqueries = curl_api_oss(["INQUERYNIB" => ["nib" => $nib]]);
        $jenis_perseroan = isset($inqueries['data']->respon->dataNIB->jenis_perseroan)?$inqueries['data']->respon->dataNIB->jenis_perseroan:'';
        // if(!$jenis_perseroan!=17 && $jenis_perseroan!=26 && $jenis_perseroan!=10 && $jenis_perseroan!=07 && $jenis_perseroan!=05 && $jenis_perseroan!=02){
        if($jenis_perseroan!=17 && $jenis_perseroan!=26 && $jenis_perseroan!=10 && $jenis_perseroan!=07 && $jenis_perseroan!=05 && $jenis_perseroan!=02){
            $this->session->set_flashdata("error", "Data ini tidak dizinkan melakukan pengajuan perubahan data");
            redirect("backend/pengajuan-perubahan-irtp");
        }

        $this->template->load('template/backend', 'backend/pengajuan_perubahan_irtp/form', $data);
    }

    public function detail($id_pengajuan_perubahan)
    {     
        $data['title']              = 'Detail Pengajuan Perubahan IRTP';
        $data['breadcrumb']         = breadcrumb('Detail Pengajuan Perubahan IRTP', 'backend/pengajuan-perubahan-irtp/detail-pengajuan');
        $data['mode']               = "detail";
        $data['target_url']         = base_url('backend/pengajuan-perubahan-irtp/update/' . $id_pengajuan_perubahan);
        $data['approve_url']        = base_url('backend/pengajuan-perubahan-irtp/approve/' . $id_pengajuan_perubahan);
        $data['reject_url']         = base_url('backend/pengajuan-perubahan-irtp/reject/' . $id_pengajuan_perubahan);

        $id_pengajuan_perubahan     = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);
        $data = array_merge($data, $this->getFormdata($id_pengajuan_perubahan));

        $this->template->load('template/backend', 'backend/pengajuan_perubahan_irtp/form', $data);
    }
    
    public function edit($id_pengajuan_perubahan)
    {     
        $data['title']              = 'Edit Pengajuan Perubahan IRTP';
        $data['breadcrumb']         = breadcrumb('Edit Pengajuan Perubahan IRTP', 'backend/pengajuan-perubahan-irtp/edit-pengajuan');
        $data['mode']               = "edit";
        $data['target_url']         = base_url('backend/pengajuan-perubahan-irtp/update/' . $id_pengajuan_perubahan);
        $data['approve_url']        = base_url('backend/pengajuan-perubahan-irtp/approve/' . $id_pengajuan_perubahan);
        $data['reject_url']         = base_url('backend/pengajuan-perubahan-irtp/reject/' . $id_pengajuan_perubahan);

        $id_pengajuan_perubahan     = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);
        $data = array_merge($data, $this->getFormdata($id_pengajuan_perubahan));

        $nib = isset($data['data']['user']['nib'])?$data['data']['user']['nib']:'';
        $inqueries = curl_api_oss(["INQUERYNIB" => ["nib" => $nib]]);
        $jenis_perseroan = isset($inqueries['data']->respon->dataNIB->jenis_perseroan)?$inqueries['data']->respon->dataNIB->jenis_perseroan:'';
        // if(!$jenis_perseroan!=17 && $jenis_perseroan!=26 && $jenis_perseroan!=10 && $jenis_perseroan!=07 && $jenis_perseroan!=05 && $jenis_perseroan!=02){
        if($jenis_perseroan!=17 && $jenis_perseroan!=26 && $jenis_perseroan!=10 && $jenis_perseroan!=07 && $jenis_perseroan!=05 && $jenis_perseroan!=02){
            $this->session->set_flashdata("error", "Data ini tidak dizinkan melakukan pengajuan perubahan data");
            redirect("backend/pengajuan-perubahan-irtp");
        }

        $this->template->load('template/backend', 'backend/pengajuan_perubahan_irtp/form', $data);
    }

    public function update($id_pengajuan_perubahan)
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_pengajuan_perubahan = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);

                $payload            = $this->input->post(NULL, true);
                $payload            = $this->security->xss_clean($payload);
                unset(
                    $payload["tipe_pengajuan"],
                    $payload["nama_produk"],
                    $payload["ket_komposisi"],
                    $payload["isi_bersih"],
                    $payload["halal"],
                    $payload["tgl_produksi"],
                    $payload["kode_produksi"],
                    $payload["ket_kadaluarsa"],
                    $payload["asal_usul"],
                    $payload["informasi_nilai_gizi"],
                    $payload["kel_lainnya"],
                    $payload["nama_produsen"],
                    $payload["alamat_produsen"],
                    $payload["upload_rancangan"],
                );

                if (isset($payload["isi_bersih_produk"]) && !empty($payload["isi_bersih_produk"])) {
                    $isi_bersih_produk = json_decode($payload["isi_bersih_produk"]);
                    $data_isi_bersih = [];
                    foreach ($isi_bersih_produk as $key => $value) {
                        $data_isi_bersih[] = $value->value;
                    }

                    $payload["isi_bersih_produk"] = implode(",", $data_isi_bersih);
                }
                
                $payload = array_filter($payload);
                $payload["status"]  = 0;

                $this->PengajuanPerubahanIrtp_Model->update($id_pengajuan_perubahan, $payload);
                add_log_activity('UPDATE', $this->db->last_query(), ['tb_pengajuan_perubahan_irtp'], $this->session->userdata('userData')["id"]);

                if (isset($payload["perubahan_data_label"]) && $payload["perubahan_data_label"] == 1) {
                    $nama_produk = $this->input->post('nama_produk', true);
                    $ket_komposisi = $this->input->post('ket_komposisi', true);
                    $isi_bersih = $this->input->post('isi_bersih', true);
                    $halal = $this->input->post('halal', true);
                    $tgl_produksi = $this->input->post('tgl_produksi', true);
                    $ket_kadaluarsa = $this->input->post('ket_kadaluarsa', true);
                    $asal_usul = $this->input->post('asal_usul', true);
                    $kel_lainnya = $this->input->post('kel_lainnya', true);
                    $informasi_nilai_gizi = $this->input->post('informasi_nilai_gizi', true);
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
                        $response['error']      = null;
                        $response['status']     = false;
                        $response['message']    = 'Pastikan semua field sudah terisi dengan benar';

                        echo json_encode($response);
                        exit;
                    }

                    $datalabelproduk = [
                        'id_pengajuan_perubahan'    => $id_pengajuan_perubahan,
                        'nama_produk'               => $nama_produk,
                        'ket_komposisi'             => $ket_komposisi,
                        'isi_bersih'                => $isi_bersih,
                        'halal'                     => $halal,
                        'tgl_produksi'              => $tgl_produksi,
                        'ket_kadaluarsa'            => $ket_kadaluarsa,
                        'asal_usul'                 => $asal_usul,
                        'informasi_nilai_gizi'      => $informasi_nilai_gizi,
                        'kel_lainnya'               => $kel_lainnya,
                        'nama_produsen'             => $nama_produsen,
                        'alamat_produsen'           => $alamat_produsen,
                    ];

                    if (isset($_FILES["upload_rancangan"]) && $_FILES["upload_rancangan"]["size"] > 0) {
                        $upload_rancangan_label = $this->uploadFile('upload_rancangan', './uploads/pengajuan-perubahan');
                        if ($upload_rancangan_label["status"] === false) {
                            echo json_encode([
                                'success'   => false,
                                'error'     => true,
                                'message'   => 'Gagal upload rancangan label',
                                'track'     => $upload_rancangan_label["errors"]
                            ]);

                            exit;
                        }

                        $payload["upload_rancangan"] = $upload_rancangan_label["file_name"];
                    }

                    $this->db->set($datalabelproduk)->where(["id_pengajuan_perubahan" => $id_pengajuan_perubahan])->update('tb_input_perubahan_label_produk');
                    add_log_activity('UPDATE', $this->db->last_query(), ['tb_input_perubahan_label_produk'], $this->session->userdata('userData')["id"]);
                }

                $response = [
                    'status'    => true,
                    'message'   => "Berhasil mengupdate pengajuan"
                ];
            } else {
                $response['error'] = getErrorValidation();
                $response['status'] = false;
                $response['message'] = 'Gagal mengupdate pengajuan';
            }
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    public function delete($id_pengajuan_perubahan)
    {
        if ($this->input->is_ajax_request()) {
            $this->PengajuanPerubahanIrtp_Model->delete($id_pengajuan_perubahan);
            add_log_activity('DELETE', $this->db->last_query(), ['tb_pengajuan_perubahan_irtp'], $this->session->userdata('userData')["id"]);

            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    public function approve($id_pengajuan_perubahan)
    {
        $id_pengajuan_perubahan = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);
        $pengajuan              = $this->PengajuanPerubahanIrtp_Model->getDataById($id_pengajuan_perubahan);

        $payload            = $pengajuan;
        $payload            = $this->security->xss_clean($payload);

        $userData = null;
        $pengajuanData = null;

        if ($payload["perubahan_data_usaha"] == 1 && $payload["id_user"]) {
            $userData = $this->db->where(["id_user" => $payload["id_user"]])->get("tb_user")->row_array();
        }

        if ($payload["perubahan_data_produk"] == 1 && $payload["id_pengajuan"]) {
            $pengajuanData = $this->db->join("tb_input_data_produk", "tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan", "LEFT")->where(["tb_pengajuan_sppirt.id_pengajuan" => $payload["id_pengajuan"]])->get("tb_pengajuan_sppirt")->row_array();
        }

        $change_no_sppirt   = false;
        $change_no_urut     = false;

        $affect_no_sppirt   = ['id_jenis_kemasan', 'alamat_lengkap', 'komposisi'];
        $affect_no_urut     = ['id_prov', 'id_kota', 'id_kecamatan', 'id_desa'];

        foreach ($affect_no_sppirt as $key => $item) {
            if (isset($payload[$item]) && !empty($payload[$item])) {
                $oldValue = null;

                if ($item === "alamat_lengkap") $item = "alamat_usaha";
                if ($userData && isset($userData[$item])) {
                    $oldValue = $userData[$item];
                } elseif ($pengajuanData && isset($pengajuanData[$item])) {
                    $oldValue = $pengajuanData[$item];
                }

                if ($oldValue !== null && $payload[$item] != $oldValue) {
                    $change_no_sppirt = true;
                    break;
                }
            }
        }

        foreach ($affect_no_urut as $key => $item) {
            if (isset($payload[$item]) && !empty($payload[$item])) {
                $oldValue = null;

                if ($userData && isset($userData[$item])) {
                    $oldValue = $userData[$item];
                } elseif ($pengajuanData && isset($pengajuanData[$item])) {
                    $oldValue = $pengajuanData[$item];
                }
                
                if ($oldValue !== null && $payload[$item] != $oldValue) {
                    $change_no_urut = true;
                    break;
                }
            }
        }

        $this->db->trans_start();
        try {
            $this->PengajuanPerubahanIrtp_Model->update($id_pengajuan_perubahan, ["status" => 1, "approved_at" => date("Y-m-d")]);
            add_log_activity('UPDATE', $this->db->last_query(), ['tb_pengajuan_perubahan_irtp'], $this->session->userdata('userData')["id"]);

            $user   = $this->db->get_where("tb_user", ["id_user" => $pengajuan["id_user"]])->row();
            if ($user == null) throw new Error("User tidak ditemukan");

            $sppirt = $this->db
                            ->join("tb_input_data_produk", "tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan", "LEFT")
                            ->get_where("tb_pengajuan_sppirt", ["tb_pengajuan_sppirt.id_pengajuan" => $pengajuan["id_pengajuan"]])
                            ->row();

            if ($sppirt == null && $pengajuan["perubahan_data_produk"]) throw new Error("Sppirt tidak ditemukan");

            $payload_user = [
                "nama_usaha"    => $pengajuan["nama_usaha"],
                "id_prov"       => $pengajuan["id_prov"],
                "id_kota"       => $pengajuan["id_kota"],
                "id_kecamatan"  => $pengajuan["id_kecamatan"],
                "id_desa"       => $pengajuan["id_desa"],
                "alamat_usaha"        => $pengajuan["alamat_lengkap"],
            ];

            $payload_pirt   = [
                "nama_produk_pangan"    => $pengajuan["nama_produk_pangan"],
                "nama_brand_pangan"     => $pengajuan["nama_brand_pangan"],
            ];

            $payload_produk = [
                "komposisi"         => $pengajuan["komposisi"],
                "id_jenis_kemasan"  => $pengajuan["id_jenis_kemasan"],
                "isi_bersih_produk"  => $pengajuan["isi_bersih_produk"],
            ];

            $label = (isset($pengajuan["label"]) && is_array($pengajuan["label"])) ? $pengajuan["label"] : [];
            $payload_label = [
                "nama_produk" => isset($label["nama_produk"]) ? $label["nama_produk"] : "",
                "ket_komposisi" => isset($label["ket_komposisi"]) ? $label["ket_komposisi"] : "",
                "isi_bersih" => isset($label["isi_bersih"]) ? $label["isi_bersih"] : "",
                "halal" => isset($label["halal"]) ? $label["halal"] : "",
                "tgl_produksi" => isset($label["tgl_produksi"]) ? $label["tgl_produksi"] : "",
                "kode_produksi" => isset($label["kode_produksi"]) ? $label["kode_produksi"] : "",
                "ket_kadaluarsa" => isset($label["ket_kadaluarsa"]) ? $label["ket_kadaluarsa"] : "",
                "asal_usul" => isset($label["asal_usul"]) ? $label["asal_usul"] : "",
                "informasi_nilai_gizi" => isset($label["informasi_nilai_gizi"]) ? $label["informasi_nilai_gizi"] : "",
                "kel_lainnya" => isset($label["kel_lainnya"]) ? $label["kel_lainnya"] : "",
                "nama_produsen" => isset($label["nama_produsen"]) ? $label["nama_produsen"] : "",
                "alamat_produsen" => isset($label["alamat_produsen"]) ? $label["alamat_produsen"] : "",
                "upload_rancangan" => isset($label["upload_rancangan"]) ? $label["upload_rancangan"] : "",
            ];

            $payload_user = array_filter($payload_user);
            $payload_pirt = array_filter($payload_pirt);
            $payload_produk = array_filter($payload_produk);
            $payload_label = array_filter($payload_label);

            if ($pengajuan["perubahan_data_produk"]) {
                $payload_pirt["status_no_sppirt"]           = "1";
                $payload_pirt["keterangan"]                 = "Perubahan data/label produk";
                $payload_pirt["alasan_pembatalan"]          = "Perubahan data/label produk";
                $payload_pirt["status_verifikasi_product"]  = null;
                $payload_pirt["status_verifikasi_label"]    = null;
                $payload_pirt["status_ptsp_product"]        = null;
                $payload_pirt["status_ptsp_label"]          = null;
            }

            if ($change_no_urut === true) {
                $last_user_by_city = $this->db->order_by("no_urut_pelaku_usaha", "DESC")->get_where("tb_user", ["id_kota" => $payload["id_kota"]])->row();
                $last_no_urut = $last_user_by_city ? (int)$last_user_by_city->no_urut_pelaku_usaha : 0;
                $new_no_urut = str_pad($last_no_urut + 1, 4, "0", STR_PAD_LEFT);

                $user->no_urut_pelaku_usaha = $new_no_urut;
                $payload_user["no_urut_pelaku_usaha"] = $new_no_urut;
                $payload_user["status_verifikasi_cara_pembuatan"] = null;
                $payload_user["alasan_pembatalan_cara_pembuatan"] = "Pengajuan perubahan alamat IRTP";
            }

            if ($change_no_sppirt === true && $sppirt) {
                $no_sppirt = explode(" ", $sppirt->no_sppirt);
                $id_jenis_kemasan   = empty($payload["id_jenis_kemasan"]) === false ?$payload["id_jenis_kemasan"] : $sppirt->id_jenis_kemasan;
                $id_kota            = empty($payload["id_kota"]) === false ?$payload["id_kota"] : $user->id_kota;

                $no_sppirt_last_2_digit = substr($no_sppirt[1], -2);
                $no_sppirt[1] = $id_jenis_kemasan . str_pad($sppirt->id_kategori_jenis_pangan, 2, "0", STR_PAD_LEFT)  . $id_kota . str_pad($sppirt->produk_ke, 2, "0", STR_PAD_LEFT) . $user->no_urut_pelaku_usaha . '-' . $no_sppirt_last_2_digit;

                $no_sppirt = implode(" ", $no_sppirt);

                $payload_pirt["no_sppirt"]      = $no_sppirt;
                $payload_pirt["no_sppirt_lama"] = $sppirt->no_sppirt;
            }


            if ($pengajuan["perubahan_data_usaha"]) {
                $this->db->set($payload_user)
                ->where(["id_user" => $pengajuan["id_user"]])
                ->update("tb_user");
                
                add_log_activity('UPDATE', $this->db->last_query(), ['tb_user'], $this->session->userdata('userData')["id"]);
            }

            if ($pengajuan["perubahan_data_produk"]) {
                $this->db->set($payload_pirt)->where(["id_pengajuan" => $pengajuan["id_pengajuan"]])->update("tb_pengajuan_sppirt");
                add_log_activity('UPDATE', $this->db->last_query(), ['tb_pengajuan_sppirt'], $this->session->userdata('userData')["id"]);
                
                if (count($payload_produk)) {
                    $this->db->set($payload_produk)->where(["id_pengajuan" => $pengajuan["id_pengajuan"]])->update("tb_input_data_produk");
                    add_log_activity('UPDATE', $this->db->last_query(), ['tb_input_data_produk'], $this->session->userdata('userData')["id"]);
                }

                if (count($payload_label)) {
                    if (isset($payload_label["upload_rancangan"])) {
                        $file = FCPATH . './uploads/pengajuan-perubahan/' . $payload_label["upload_rancangan"];
                        if (file_exists($file)) {
                            copy($file, FCPATH . './uploads/labelproduk/' . $payload_label["upload_rancangan"]);
                            unlink($file);
                        }
                    }

                    $this->db->set($payload_label)->where(["id_pengajuan" => $pengajuan["id_pengajuan"]])->update("tb_input_label_produk");
                    add_log_activity('UPDATE', $this->db->last_query(), ['tb_input_label_produk'], $this->session->userdata('userData')["id"]);
                }
            }


            $this->db->trans_complete();

            $response['error'] = null;
            $response['status'] = true;
            $response['message'] = 'Pengajuan disetujui';

            // Kirim Notifikasi ke User
            $this->sendNotification($pengajuan["id_user"], "Pengajuan Perubahan IRTP", "Pengajuan perubahan data [{$user->nama_pelaku_usaha}] telah DISETUJUI");

            echo json_encode($response);
            exit;
        } catch (\Error $th) {
            $response['error'] = $th->getMessage();
            $response['status'] = false;
            $response['message'] = 'Ditambahkan';

            echo json_encode($response);
            exit;
        }
    }

    public function reject($id_pengajuan_perubahan)
    {
        if ($this->input->is_ajax_request()) {
            $id_pengajuan_perubahan = encrypt_decrypt("decrypt", $id_pengajuan_perubahan);
            $payload            = $this->input->post(NULL, true);
            $payload            = $this->security->xss_clean($payload);
            $payload["status"]  = 2;
            $this->PengajuanPerubahanIrtp_Model->update($id_pengajuan_perubahan, $payload);
            add_log_activity('UPDATE', $this->db->last_query(), ['tb_pengajuan_perubahan_irtp'], $this->session->userdata('userData')["id"]);

            $pengajuan  = $this->PengajuanPerubahanIrtp_Model->getDataById($id_pengajuan_perubahan);
            $sppirt     = $this->db->get_where("tb_pengajuan_sppirt", ["tb_pengajuan_sppirt.id_pengajuan" => $pengajuan["id_pengajuan"]])->row();

            // Kirim Notifikasi ke User
            $this->sendNotification($pengajuan["id_user"], "Pengajuan Perubahan IRTP", "Pengajuan perubahan data [{$pengajuan['user']['nama_pelaku_usaha']}] DITOLAK");

            $response['error']      = null;
            $response['status']     = true;
            $response['message']    = 'Pengajuan ditolak';
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
