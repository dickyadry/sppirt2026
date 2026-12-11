<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PembatalanController extends MY_Controller {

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
	
			$this->load->view('backend/pembatalan/exportExcelPermohonan', $data);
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
	
			$this->template->load('template/backend', 'backend/pembatalan/list', $data);
		}

	}

	public function pengajuan_pencabutan(){
		$data = [
			'title' => 'Pengajuan Pembatalan',
			'breadcrumb' => breadcrumb('Pengajuan Pembatalan', 'backend/permohonan-pencabutan')
		];

		$query = $this->alasan_pencabutan_model->source();
		$data['alasan_pencabutan'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/pembatalan/pengajuan_pencabutan', $data);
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
	
			$this->load->view('backend/pembatalan/exportExcelDisetujui', $data);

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
	
			$this->template->load('template/backend', 'backend/pembatalan/list', $data);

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

			$this->load->view('backend/pembatalan/exportExcelDitolak', $data);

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

			$this->template->load('template/backend', 'backend/pembatalan/list', $data);
			}

	}

	
	public function approve($id)
	{
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$url_return = "backend/pembatalan/permohonan-pembatalan";

		if (isset($this->input_data['url_return']) && !empty($this->input_data['url_return'])) {
			$url_return = $this->input_data['url_return'];
		}

		if (
			!isset($_FILES['resmi_pembatalan']) ||
			empty($_FILES['resmi_pembatalan']['name'])
		) {
			$this->session->set_flashdata(
				"error",
				"Surat resmi pembatalan wajib diunggah."
			);
			redirect($url_return);
			return;
		}

		$upload_permohonan = $this->cek_resmi_pembatalan($id);

		if (
			!isset($upload_permohonan['status']) ||
			$upload_permohonan['status'] !== 'true'
		) {
			$this->session->set_flashdata(
				"error",
				isset($upload_permohonan['text'])
					? $upload_permohonan['text']
					: "Gagal mengunggah surat resmi pembatalan."
			);
			redirect($url_return);
			return;
		}

		// Pemeriksaan keamanan file
		$pdf_content = file_get_contents($_FILES['resmi_pembatalan']['tmp_name']);

		if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
			$this->session->set_flashdata(
				"error",
				"File mengandung JavaScript dan tidak aman untuk diunggah."
			);
			redirect($url_return);
			return;
		}else if (preg_match('/\bphp\b/i', $pdf_content)) {
            $this->session->set_flashdata(
                "error",
                "File tidak aman untuk diunggah."
            );
            redirect($url_return);
            return;
        }

		$pembatalan_data = array(
			'status_ptsp_product' => "1",
			'status_pengajuan' => "3",
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
			'surat_resmi_pembatalan' => $upload_permohonan['text']
		);

		$this->pengajuan_sppirt_model->update(
			$pembatalan_data,
			$id,
			'id_pengajuan'
		);

		// SEND NOTIFICATION
		$data_notification = array(
			'id' => $id,
			'type' => 'Verifikasi Produk',
			'status' => 'Pembatalan Disetujui',
			'msg' => 'Pembatalan Disetujui',
		);

		send_notification($data_notification);

		$this->session->set_flashdata("success", "Pembatalan berhasil");
		redirect($url_return);
	}


	
	public function cancel($id)
	{
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$alasan_penolakan = trim((string) $this->input->post('alasan_penolakan', TRUE));

		if ($alasan_penolakan === '') {
			$this->session->set_flashdata("error","Alasan penolakan wajib diisi.");
			redirect("backend/pembatalan/permohonan-pembatalan");
			return;
		}

		$pembatalan_data = array(
			'status_ptsp_product' => '2',
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
			'status_verifikasi_product' => null,
			'alasan_pembatalan' => $alasan_penolakan,
		);

		$this->pengajuan_sppirt_model->update(
			$pembatalan_data,
			$id,
			'id_pengajuan'
		);

		$this->monitoring_product_model->delete($id, 'id_pengajuan');

		// SEND NOTIFICATION
		$data_notification = array(
			'id' => $id,
			'type' => 'Verifikasi Produk',
			'status' => 'Permohonan Pembatalan Ditolak',
			'msg' => 'Permohonan Pembatalan Ditolak',
		);

		send_notification($data_notification);

		$this->session->set_flashdata(
			"success",
			"Pembatalan berhasil ditolak"
		);

		redirect("backend/pembatalan/permohonan-pembatalan");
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
					"alasan_pengembalian" => null,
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

	public function view_surat_rekomendasi_pembatalan($filename)
	{

		$filename = basename($filename);
		$file_path = FCPATH . 'uploads/verifikasiproduk/surat_rekomendasi_pembatalan/' . $filename;

		if (!is_file($file_path) || !is_readable($file_path)) {
			show_404();
			return;
		}

		$mime_type = mime_content_type($file_path);
		$disposition = ($mime_type === 'application/pdf') ? 'inline' : 'attachment';

		header('Content-Type: ' . $mime_type);
		header('Content-Length: ' . filesize($file_path));
		header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode($filename) . '"');
		header('X-Content-Type-Options: nosniff');
		header('Cache-Control: private, no-store, no-cache, must-revalidate');

		readfile($file_path);
		exit;
	}

	public function view_surat_resmi_pembatalan($filename)
	{

		$filename = basename($filename);
		$file_path = FCPATH . 'uploads/verifikasiproduk/surat_resmi_pembatalan/' . $filename;

		if (!is_file($file_path) || !is_readable($file_path)) {
			show_404();
			return;
		}

		$mime_type = mime_content_type($file_path);
		$disposition = ($mime_type === 'application/pdf') ? 'inline' : 'attachment';

		header('Content-Type: ' . $mime_type);
		header('Content-Length: ' . filesize($file_path));
		header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode($filename) . '"');
		header('X-Content-Type-Options: nosniff');
		header('Cache-Control: private, no-store, no-cache, must-revalidate');

		readfile($file_path);
		exit;
	}
	
}
