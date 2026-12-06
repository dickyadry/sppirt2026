<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PermohonanPembatalanController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		
		$this->load->library('image_lib');

		$this->alasan_pencabutan_model = new GeneralModel("tb_alasan_pencabutan");
		$this->user_model = new GeneralModel("tb_user");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");
		$this->pengajuan_sppirt_alasan_pencabutan_model = new GeneralModel("tb_pengajuan_sppirt_alasan_pencabutan");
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
			'title' => 'Permohonan Pembatalan',
			'breadcrumb' => breadcrumb('Permohonan Pembatalan', 'backend/pembatalan/permohonan-pembatalan')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_pengajuan_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		if(!empty($this->userlog['id_kota'])){
			$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		$query->where('jenis_pembatalan','pembatalan');
		$query->where('status_ptsp_product','0');
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, tb_pengajuan_sppirt.surat_rekomendasi_pembatalan, tb_pengajuan_sppirt.surat_resmi_pembatalan, tb_pengajuan_sppirt.status_ptsp_product, tb_pengajuan_sppirt.alasan_pembatalan, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		if(!empty($this->userlog['id_kota'])){
			$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		if(isset($_GET['export']) && $_GET['export']=true){

			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','0');
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {
	
				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
				$datas[] = $value;
			}
			$data['datas'] = $datas;
	
			$this->load->view('backend/permohonan_pembatalan/exportExcelPermohonan', $data);
		} else {

			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','0');
			$query->limit($limit,$start);
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {
	
				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
				$datas[] = $value;
			}
			$data['datas'] = $datas;

			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/pembatalan/permohonan-pembatalan',$limit,$total_data);
			
			$query = $this->provinsi_model->source();
			$data['provinsi'] = $query->get()->result();
	
			$this->template->load('template/backend', 'backend/permohonan_pembatalan/list', $data);
		}

	}

	public function pengajuan_pencabutan(){
		$data = [
			'title' => 'Pengajuan Pembatalan',
			'breadcrumb' => breadcrumb('Pengajuan Pembatalan', 'backend/permohonan-pencabutan')
		];

		$query = $this->alasan_pencabutan_model->source();
		$data['alasan_pencabutan'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/permohonan_pembatalan/pengajuan_pencabutan', $data);
	}

	public function pembatalan_disetujui()
	{

		$data = [
			'title' => 'Permohonan Pembatalan Disetujui',
			'breadcrumb' => breadcrumb('Permohonan Pembatalan Disetujui', 'backend/pembatalan/permohonan-pembatalan')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		if(!empty($this->userlog['id_kota'])){
			$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		$query->where('jenis_pembatalan','pembatalan');
		$query->where('status_ptsp_product','1');
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, tb_pengajuan_sppirt.surat_rekomendasi_pembatalan, tb_pengajuan_sppirt.surat_resmi_pembatalan, tb_pengajuan_sppirt.status_ptsp_product, tb_pengajuan_sppirt.alasan_pembatalan, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		if(!empty($this->userlog['id_kota'])){
			$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		if(isset($_GET['export']) && $_GET['export']=true){

			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','1');
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {
	
				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
				$datas[] = $value;
			}
			$data['datas'] = $datas;
	
			$this->load->view('backend/permohonan_pembatalan/exportExcelDisetujui', $data);

		} else {

			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','1');
			$query->limit($limit,$start);
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {
	
				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
				$datas[] = $value;
			}
			$data['datas'] = $datas;
	
			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/pembatalan/permohonan-pembatalan',$limit,$total_data);
			
			$query = $this->provinsi_model->source();
			$data['provinsi'] = $query->get()->result();
	
			$this->template->load('template/backend', 'backend/permohonan_pembatalan/list', $data);

		}

	}

	public function pembatalan_ditolak()
	{

		$data = [
			'title' => 'Permohonan Pembatalan Ditolak',
			'breadcrumb' => breadcrumb('Permohonan Pembatalan Ditolak', 'backend/pembatalan/permohonan-pembatalan')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		if(!empty($this->userlog['id_kota'])){
			$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		$query->where('jenis_pembatalan','pembatalan');
		$query->where('status_ptsp_product','2');
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.id_pengajuan, tb_pengajuan_sppirt.status_verifikasi_label, tb_pengajuan_sppirt.status_verifikasi_product, tb_pengajuan_sppirt.surat_rekomendasi_pembatalan, tb_pengajuan_sppirt.surat_resmi_pembatalan, tb_pengajuan_sppirt.status_ptsp_product, tb_pengajuan_sppirt.alasan_pembatalan, no_sppirt, nama_jenis_pangan, nama_produk_pangan,nama_kemasan, id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, status_pengajuan, tb_kategori_jenis_pangan.*, no_sppirt_lama, status_no_sppirt, status_sinkronisasi, tb_user.id_kota, tb_user.id_prov, tb_user.nib');
		$query->join('tb_input_data_produk','tb_input_data_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
		$query->join('tb_jenis_pangan','tb_jenis_pangan.id_jenis_pangan=tb_input_data_produk.id_jenis_pangan');
		$query->join('tb_kategori_jenis_pangan','tb_kategori_jenis_pangan.id_kategori_jenis_pangan=tb_jenis_pangan.id_kategori_jenis_pangan');
		$query->join('tb_jenis_kemasan','tb_jenis_kemasan.id_jenis_kemasan=tb_input_data_produk.id_jenis_kemasan');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if(!empty($this->userlog['id_prov'])){
			$query->where('tb_user.id_prov',$this->userlog['id_prov']);
		}
		// if(!empty($this->userlog['id_kota'])){
		// 	$query->where('tb_user.id_kota',$this->userlog['id_kota']);
		// }
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product',$status);
			}
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userlog['nib']);
		}
		if(isset($_GET['export']) && $_GET['export']=true){
			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','2');
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {

				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

				$datas[] = $value;
			}
			$data['datas'] = $datas;

			$this->load->view('backend/permohonan_pembatalan/exportExcelDitolak', $data);

		} else {
			$query->where('jenis_pembatalan','pembatalan');
			$query->where('status_ptsp_product','2');
			$query->limit($limit,$start);
			$query->order_by('created_at','DESC');
			$verifikasi_produk = $query->get()->result();
			$datas = array();
			foreach ($verifikasi_produk as $key => $value) {

				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

				$datas[] = $value;
			}
			$data['datas'] = $datas;

			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/pembatalan/permohonan-pembatalan',$limit,$total_data);
			
			$query = $this->provinsi_model->source();
			$data['provinsi'] = $query->get()->result();

			$this->template->load('template/backend', 'backend/permohonan_pembatalan/list', $data);
			}

	}

	public function approve($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$url_return = "backend/pembatalan/permohonan-pembatalan";

		if (isset($this->input_data['url_return']) && !empty($this->input_data['url_return'])) {
			$url_return = $this->input_data['url_return'];
		}

		$pembatalan_data = array(
			'status_ptsp_product'=>"1",
			'status_pengajuan'=>"3",
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
		);

		if (!empty($_FILES['resmi_pembatalan']['name'])) {
			$upload_permohonan = $this->cek_resmi_pembatalan($id);

			$pdf_content = file_get_contents($_FILES['resmi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF mengandung JavaScript dan tidak aman untuk diunggah.");
				redirect($url_return);
            }

			if ($upload_permohonan['status'] == 'true') {
				$pembatalan_data['surat_resmi_pembatalan'] = $upload_permohonan['text'];
			}
			else{
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect($url_return);
			}
		}

		$this->pengajuan_sppirt_model->update($pembatalan_data,$id,'id_pengajuan');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Produk',
			'status'=>'Pembatalan Disetujui',
			'msg'=>'Pembatalan Disetujui',
		);
		send_notification($data_notification);

		$this->session->set_flashdata("success", "Pembatalan berhasil");
		redirect($url_return);
	}

	public function cancel($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pambatalan_data = array(
			'status_ptsp_product'=>'2',
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
			'status_verifikasi_product'=>null,
		);
		$this->pengajuan_sppirt_model->update($pambatalan_data,$id,'id_pengajuan');
		
		$this->monitoring_product_model->delete($id,'id_pengajuan');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Produk',
			'status'=>'Permohonan Pembatalan Ditolak',
			'msg'=>'Permohonan Pembatalan Ditolak',
		);
		send_notification($data_notification);
	
		$this->session->set_flashdata("success", "Pembatalan berhasil ditolak");
		redirect("backend/pembatalan/permohonan-pembatalan");
	}


	public function pengajuan_pembatalan(){

		$id_pengajuan_org = strip_tags($this->input_data['id_pengajuan']);
		$id_pengajuan = encrypt_decrypt('decrypt', $id_pengajuan_org);

		$id_analisis_product = strip_tags($this->input_data['id_analisis_product']);
		$id_analisis_product = encrypt_decrypt('decrypt', $id_analisis_product);

		$pambatalan_data = array(
			'status_ptsp_product'=>"0",
			'tanggal_rekomendasi_pencabutan' => date("Y-m-d H:i:s"),
			'alasan_pembatalan'=>$this->input_data['alasan_pembatalan']
		);
		$this->pengajuan_sppirt_model->update($pambatalan_data,$id_pengajuan,'id_pengajuan');

		$query = $this->monitoring_product_model->source();
		$query->where('id_pengajuan',$id_pengajuan);
		$query->where('id_analisis_product',$id_analisis_product);
		$monitoring_product = $query->get()->row();
		if(isset($monitoring_product->id)){

			$monitoring_data = array(
				'hasil_verifikasi'=>0,
				'is_next'=>0,
			);
			$this->monitoring_product_model->update($monitoring_data,$monitoring_product->id);

		}else{

			$monitoring_data = array(
				'id_pengajuan'=>$id_pengajuan,
				'id_analisis_product'=>$id_analisis_product,
				'hasil_verifikasi'=>0,
				'is_next'=>0,
			);
			$this->monitoring_product_model->insert($monitoring_data);
		}

		$pengajuan_sppirt = $this->pengajuan_sppirt_model->find($id_pengajuan,'id_pengajuan');
		$user = $this->user_model->find($pengajuan_sppirt->id_user,'id_user');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id_pengajuan,
			'type'=>'Verifikasi Produk',
			'status'=>'Permohonan Pembatalan',
			'msg'=>'Permohonan Pembatalan',
		);
		send_notification($data_notification);

		$this->session->set_flashdata("success", "Permohonan Pembatalan berhasil dikirim");
		redirect("backend/verifikasi-produk/verifikasi/".$id_pengajuan_org);
	}

	public function pengajuan_pencabutan_mandiri()
	{
		$id_pengajuan_org = strip_tags($this->input_data['id_pengajuan']);
		$id_pengajuan = encrypt_decrypt('decrypt', $id_pengajuan_org);
		
		if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['rekomendasi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF mengandung JavaScript dan tidak aman untuk diunggah.");
				redirect("backend/irtp/list/diterima");
            }

			$upload_permohonan = $this->cek_permohonan_pembatalan($id_pengajuan);

			if ($upload_permohonan['status'] == 'true') {

				$pembatalan_data = array(
					'status_verifikasi_product' => "0",
					'status_ptsp_product' => "0",
					'tanggal_rekomendasi_pencabutan' => date('Y-m-d H:i:s'),
					'alasan_pembatalan' => $this->input_data['alasan_pembatalan']
				);

				$pembatalan_data['surat_rekomendasi_pembatalan'] = $upload_permohonan['text'];
			} else {
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect("backend/irtp/list/diterima");
			}

			$this->pengajuan_sppirt_model->update($pembatalan_data, $id_pengajuan, 'id_pengajuan');

			$this->session->set_flashdata("success", "Pengajuan pencabutan berhasil");
			redirect("backend/irtp/list/diterima");

		}else{

			$this->session->set_flashdata("error", "Surat rekomendasi pencabutan tidak boleh kosong");
			redirect("backend/irtp/list/diterima");

		}
	
	}

	public function search(){

		if ($this->input->is_ajax_request()) {

			$sppirt = $this->input_data['sppirt'];

			$query = $this->pengajuan_sppirt_model->source();
			$query->select('id_pengajuan');
			$query->join('tb_user','tb_user.id_user = tb_pengajuan_sppirt.id_user');
			$query->where('no_sppirt', $sppirt);
			if($this->userlog['id_role'] == 5){ //INI KALO LEVEL DINKES PROVINSI
				$query->where('tb_user.id_prov',$this->userlog['id_prov']);
			}
			if($this->userlog['id_role'] == 3){ //INI KALO LEVEL DINKES KABKOT
				$query->where('tb_user.id_prov',$this->userlog['id_prov']);
				$query->where('tb_user.id_kota',$this->userlog['id_kota']);
			}
			$query->where('status_pengajuan', '2');
			$pengajuan_sppirt = $query->get()->row();

			if (isset($pengajuan_sppirt->id_pengajuan) && !empty($pengajuan_sppirt->id_pengajuan)) {

				$this->db->select('
					tb_pengajuan_sppirt.no_sppirt, 
					tb_pengajuan_sppirt.no_sppirt_lama, 
					tb_pengajuan_sppirt.status_ptsp_product, 
					tb_pengajuan_sppirt.status_verifikasi_product, 
					nama_produk_pangan,nib,tb_input_label_produk.*, 
					tb_kategori_jenis_pangan.*,tb_jenis_pangan.*,
					tb_input_data_produk.*,
					tb_pengajuan_sppirt.id_pengajuan as id, 
					tb_jenis_kemasan.nama_kemasan, 
					upload_rancangan'
				)
				->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
				->join('tb_input_label_produk', 'tb_input_label_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan')
				->join('tb_jenis_pangan', 'tb_jenis_pangan.id_jenis_pangan = tb_input_data_produk.id_jenis_pangan')
				->join('tb_kategori_jenis_pangan', 'tb_jenis_pangan.id_kategori_jenis_pangan = tb_kategori_jenis_pangan.id_kategori_jenis_pangan')
				->join('tb_jenis_kemasan', 'tb_input_data_produk.id_jenis_kemasan = tb_jenis_kemasan.id_jenis_kemasan')
				->where('tb_pengajuan_sppirt.id_pengajuan', $pengajuan_sppirt->id_pengajuan);
				$verifikasi = $this->db->get('tb_pengajuan_sppirt')->row();

				$result['status'] = 200;
				$result['data'] = $verifikasi;
				$result['message'] = 'SPPIRT Found';
			}
			else{
				$result['status'] = 404;
				$result['message'] = "SPPIRT Tidak Ditemukan! Pastikan format SPPIRT: P-IRT 205327103XXXX-XX";
			}
			echo json_encode($result);

		}else{
			$result['status'] = false;
			$result['message'] = "Access Denied";
			echo json_encode($result);
		}

	}

	public function save_submission(){


		if ($this->input->is_ajax_request()) {

			$id_pengajuan = $this->input_data['id_pengajuan'];

			$pembatalan_data = array(
				'status_verifikasi_product' => "0",
				'status_ptsp_product' => "0",
				'tanggal_rekomendasi_pencabutan' => date('Y-m-d H:i:s'),
				'alasan_pembatalan' => $this->input_data['alasan_pembatalan']
			);

			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {

				$pdf_content = file_get_contents($_FILES['rekomendasi_pembatalan']['tmp_name']);
	            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
	            	$result['status'] = false;
					$result['message'] = "File PDF mengandung JavaScript dan tidak aman untuk diunggah.";
					echo json_encode($result);
					exit();
	            }

				$upload_permohonan = $this->cek_permohonan_pembatalan($id_pengajuan);

				if ($upload_permohonan['status'] == 'true') {
					$pembatalan_data['surat_rekomendasi_pembatalan'] = $upload_permohonan['text'];
				}
				else{
					$result['status'] = false;
					$result['message'] = $upload_permohonan['text'];
					echo json_encode($result);
					exit();
				}
			}
			$this->pengajuan_sppirt_model->update($pembatalan_data, $id_pengajuan, 'id_pengajuan');

			$this->pengajuan_sppirt_alasan_pencabutan_model->delete($id_pengajuan,'id_pengajuan');
			
			if(isset($this->input_data['id_alasan_pencabutan'])){
				foreach ($this->input_data['id_alasan_pencabutan'] as $key => $value) {
					$alasan_pencabutan = $this->alasan_pencabutan_model->find($value,'id_alasan');
					if(isset($alasan_pencabutan->id_alasan)){

						$data_alasan_pencabuatan = array(
							'id_pengajuan'=>$id_pengajuan,
							'id_alasan'=>$value,
							'alasan'=>$alasan_pencabutan->alasan,
						);
						$this->pengajuan_sppirt_alasan_pencabutan_model->insert($data_alasan_pencabuatan);


					}
				}

			}
			$result['status'] = 200;
			$result['message'] = 'Permohonan Pembatalan berhasil dikirim';
			echo json_encode($result);

		}else{

			$result['status'] = false;
			$result['message'] = "Access Denied";
			echo json_encode($result);

		}
	}

	private function cek_permohonan_pembatalan($id_pengajuan)
	{
		$this->load->helper('string');
		$random = random_string('alnum', 4);
		$config = [
			'file_name' => 'Surat-Rekomendasi-Pembatalan-' . date('d-m-Y') . '-' . $random,
			'upload_path' => './uploads/verifikasiproduk/surat_rekomendasi_pembatalan',
			'allowed_types' => 'pdf|doc|docx',
			'max_size' => '10000',
			'encrypt_name' => true,
		];

		$this->load->library('upload', $config);

		$response = array();
		$cek = $this->db->get_where('tb_pengajuan_sppirt', ['id_pengajuan' => $id_pengajuan])->row_array();

		if (isset($cek['surat_rekomendasi_pembatalan'])) {
			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('rekomendasi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat rekomendasi pembatalan. Silakan coba beberapa saat lagi.'
					);
				} else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
					unlink(FCPATH . './uploads/verifikasiproduk/surat_rekomendasi_pembatalan/' . $cek['surat_rekomendasi_pembatalan']);
				}
			}
		} else {
			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('rekomendasi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat rekomendasi pembatalan. Silakan coba beberapa saat lagi.'
					);
				} else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
				}
			}
		}

		return $response;
	}

	private function cek_resmi_pembatalan($id_pengajuan){
		$this->load->helper('string');
		$random = random_string('alnum', 4);
		$config = [
			'file_name' => 'Surat-Resmi-Pembatalan-' . date('d-m-Y') . '-' . $random,
			'upload_path' => './uploads/verifikasiproduk/surat_resmi_pembatalan',
			'allowed_types' => 'pdf|doc|docx',
			'max_size' => '10000',
			'encrypt_name' => true,
		];

		$this->load->library('upload', $config);

		$response = array();
		$cek = $this->db->get_where('tb_pengajuan_sppirt', ['id_pengajuan' => $id_pengajuan])->row_array();

		if (isset($cek['surat_resmi_pembatalan'])) {
			if (!empty($_FILES['resmi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('resmi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat resmi pembatalan. Silakan coba beberapa saat lagi.'
					);
				}
				else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
					unlink(FCPATH . './uploads/verifikasiproduk/surat_resmi_pembatalan/' . $cek['surat_resmi_pembatalan']);
				}
			}
		}
		else{
			if (!empty($_FILES['resmi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('resmi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat resmi pembatalan. Silakan coba beberapa saat lagi.'
					);
				}
				else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
				}
			}
		}

		return $response;
	}


	public function reset_permohonan($id_pengajuan)
	{
		$id_pengajuan = encrypt_decrypt('decrypt', $id_pengajuan);
		try {
			$this->pengajuan_sppirt_model->update(
				[
					"status_verifikasi_produk" => null,
					"alasan_pembatalan" => null,
					"status_ptsp_product" => "0",
				],
				$id_pengajuan,
				'id_pengajuan'
			);

			$this->session->set_flashdata("success", "Reset permohonan pembatalan berhasil");
			redirect("backend/pembatalan/permohonan-pembatalan");
		} catch (Exception $e) {
			$this->session->set_flashdata("error", "Gagal reset permohonan pembatalan");
			redirect("backend/pembatalan/permohonan-pembatalan");
		}
	}
	
}
