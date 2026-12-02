<?php
defined('BASEPATH') or exit('No direct script access allowed');

// require 'vendor/autoload.php';
// use \Mailjet\Resources;


class GenerateReportController extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->user_model = new GeneralModel("tb_user");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");
		$this->report_verifikasi_model = new GeneralModel("tb_report_verifikasi");

		if($_POST){
            $this->input_data = $this->input->post();
        }   
        else if($_GET){
            $this->input_data = $this->input->get();
        } else {
            $this->input_data = json_decode(file_get_contents("php://input"), true);
        }

        ini_set('memory_limit', '-1');
		ini_set('max_execution_time', '0');

        // echo $token = SHA1('sppirt'.'tikbp0m2021'.date('Ymd'));
        // die();


	}

	public function verifikasi()
	{

		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', '0');

		$this_year = date('Y');

		$this->db->truncate('tb_report_verifikasi');

		for ($year=($this_year-2); $year <= $this_year; $year++) { 

			$query = $this->provinsi_model->source();
			$query->select('tb_kota.id_prov, tb_kota.id_kota');
			$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
			$provinsi = $query->get()->result();
			foreach ($provinsi as $key => $value) {
			
				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->where('YEAR(tb_user.created_at)',$year);
				$value->total_pelaku_usaha = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('status_pengajuan','2');
				$query->where('YEAR(tb_pengajuan_sppirt.created_at)',$year);
				$value->jumlah_sppirt_terbit = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_input_label_produk','tb_input_label_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('halal','1');
				$query->where('YEAR(tb_pengajuan_sppirt.created_at)',$year);
				$value->jumlah_halal = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product !=', '3');
				$query->where('YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_product)',$year);
				$value->produk_diverifikasi = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label !=', '3');
				$query->where('YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_label)',$year);
				$value->label_diverifikasi = $query->count_all_results();

				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->where('status_verifikasi_pkp', 1);
				$query->where('YEAR(tb_user.tanggal_verifikasi_pkp)',$year);
				$value->pkp_diverifikasi = $query->count_all_results();

				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->where('status_verifikasi_cara_pembuatan', 1);
				$query->where('YEAR(tb_user.tanggal_verifikasi_cara_pembuatan)',$year);
				$value->sarana_diverifikasi = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('status_pengajuan','2');
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product', 1);
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label', 1);
				$query->where('tb_user.status_verifikasi_pkp', 1);
				$query->where('tb_user.status_verifikasi_cara_pembuatan', 1);
				$query->where('YEAR(tb_pengajuan_sppirt.tanggal_pemenuhan_komitmen)',$year);
				$value->jumlah_pemenuhan_komitmen = $query->count_all_results();

				$datas[] = $value;	

				$report_verifikasi_data = array(
					'id_prov'=>$value->id_prov,
					'id_kota'=>$value->id_kota,
					'tahun'=>$year,
					'total_pelaku_usaha'=>$value->total_pelaku_usaha,
					'jumlah_sppirt_terbit'=>$value->jumlah_sppirt_terbit,
					'jumlah_halal'=>$value->jumlah_halal,
					'produk_diverifikasi'=>$value->produk_diverifikasi,
					'label_diverifikasi'=>$value->label_diverifikasi,
					'pkp_diverifikasi'=>$value->pkp_diverifikasi,
					'sarana_diverifikasi'=>$value->sarana_diverifikasi,
					'jumlah_pemenuhan_komitmen'=>$value->jumlah_pemenuhan_komitmen,
				);
				$this->report_verifikasi_model->insert($report_verifikasi_data);

			}

		}

		$result = array('status' => 'success', 'msg' => 'Succes');
		echo json_encode($result);

	}

}