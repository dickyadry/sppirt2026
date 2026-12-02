<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MonitoringController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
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

		$this->userData = $this->session->userdata('userData');

	}

	public function pemenuhan_komitmen()
	{

		$data = [
			'title' => 'Monitoring Pemenuhan Komitmen',
			'userData'=>$this->userData,
			'breadcrumb' => breadcrumb('Monitoring Pemenuhan Komitmen', 'backend/monitoring/penuhan-komitmen')
		];

		$today = date('Y-m-d');

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$interval = isset($this->input_data['interval'])?$this->input_data['interval']:"";
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";

		if($this->userData['id_role'] == 5 || $this->userData['id_role'] == 8 || $this->userData['id_role'] == 9 || $this->userData['id_role'] == 11 ){ //INI KALO LEVEL DINKES PROVINSI
			$id_prov = $this->userData['id_prov'];
		}

		if($this->userData['id_role'] == 3 || $this->userData['id_role'] == 4){ //INI KALO LEVEL DINKES KABKOT
			$id_prov = $this->userData['id_prov'];
			$id_kota = $this->userData['id_kota'];
		}

		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		if($this->userData['id_role']==2){
			$q = $this->userData['nib'];
		}

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('tb_pengajuan_sppirt.*, DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR) AS masa_berlaku');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
		$query->where('is_active', '1');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if(isset($this->userData['id_balai']) && !empty($this->userData['id_balai'])){
			$query->where_in('tb_user.id_kota',$this->userData['id_balai_detail']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_label',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_label',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label',$status);
			}
		}

		$query->group_start();
			$query->or_group_start();
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product !=','1');	
				$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label !=','1');	
				$query->or_where('tb_pengajuan_sppirt.status_verifikasi_label',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_user.status_verifikasi_pkp !=','1');	
				$query->or_where('tb_user.status_verifikasi_pkp',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_user.status_verifikasi_cara_pembuatan !=','1');	
				$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
			$query->group_end();
		$query->group_end();

		$query->group_start();
			$query->where('tb_user.status_dikembalikan !=','1');	
			$query->or_where('tb_user.status_dikembalikan',NULL);
		$query->group_end();
		$query->group_start();
			$query->where('tb_pengajuan_sppirt.status_ptsp_product !=',"1");
			$query->or_where('tb_pengajuan_sppirt.status_ptsp_product ',NULL);
		$query->group_end();
		if($interval!=""){
			if($interval>=6){
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.$interval.' MONTH)) <',$today);
			}else{
				$query->group_start();
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.$interval.' MONTH)) <',$today);
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.($interval+1).' MONTH)) >=',$today);
			$query->group_end();
			}
		}
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('
			tb_pengajuan_sppirt.*, 
			tb_user.id_prov, 
			tb_user.id_kota, 
			tb_user.status_verifikasi_pkp, 
			tb_user.status_verifikasi_cara_pembuatan, 
			tb_user.status_dikembalikan as status_dikembalikan_user, 
			tb_user.surat_rekomendasi_pembatalan as surat_rekomendasi_pembekuan_akun, 
			tb_user.surat_resmi_pembatalan as surat_resmi_pembekuan_akun, 
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR) AS masa_berlaku,
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 6 MONTH) AS batas_pemenuhan_komitmen
		');
		$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
		$query->where('tb_pengajuan_sppirt.status_pengajuan', '2');
		$query->where('is_active', '1');
		if($q!=""){
			$query->group_start();
				$query->like('tb_pengajuan_sppirt.nib',$q);
				$query->or_like('tb_pengajuan_sppirt.no_sppirt',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('tb_user.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_user.id_kota',$id_kota);
		}
		if(isset($this->userData['id_balai']) && !empty($this->userData['id_balai'])){
			$query->where_in('tb_user.id_kota',$this->userData['id_balai_detail']);
		}
		if($status!=""){
			if($status==3){
				$query->group_start();
					$query->where('tb_pengajuan_sppirt.status_verifikasi_label',$status);	
					$query->or_where('tb_pengajuan_sppirt.status_verifikasi_label',NULL);
				$query->group_end();
			}else{
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label',$status);
			}
		}

		$query->group_start();
			$query->or_group_start();
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product !=','1');	
				$query->or_where('tb_pengajuan_sppirt.status_verifikasi_product',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label !=','1');	
				$query->or_where('tb_pengajuan_sppirt.status_verifikasi_label',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_user.status_verifikasi_pkp !=','1');	
				$query->or_where('tb_user.status_verifikasi_pkp',NULL);
			$query->group_end();
			$query->or_group_start();
				$query->where('tb_user.status_verifikasi_cara_pembuatan !=','1');	
				$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
			$query->group_end();
		$query->group_end();

		$query->group_start();
			$query->where('tb_user.status_dikembalikan !=',1);	
			$query->or_where('tb_user.status_dikembalikan',NULL);
		$query->group_end();
		$query->group_start();
			$query->where('tb_pengajuan_sppirt.status_ptsp_product !=',"1");
			$query->or_where('tb_pengajuan_sppirt.status_ptsp_product ',NULL);
		$query->group_end();
		if($interval!=""){
			if($interval>=6){
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.$interval.' MONTH)) <',$today);
			}else{
				$query->group_start();
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.$interval.' MONTH)) <',$today);
				$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL '.($interval+1).' MONTH)) >=',$today);
			$query->group_end();
			}
		}
		// $query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 6 MONTH)) <',$today);
		$query->limit($limit,$start);
		$query->order_by('batas_pemenuhan_komitmen','ASC');
		$verifikasi_produk = $query->get()->result();
		$datas = array();
		foreach ($verifikasi_produk as $key => $value) {

			$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
			$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

			$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
			$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

			$selisih  = date_diff(date_create($today),date_create($value->batas_pemenuhan_komitmen));
			$value->coundown = $selisih->days;
			$value->coundown_day = $selisih->d;
			$value->coundown_month = $selisih->m;
			$value->coundown_year = $selisih->y;

			$value->coundown_status = ($value->coundown_year<1 && $value->coundown_month<=6)?1:0;

			$value->status_verifikasi_pemenuhan_komitmen = ($value->status_verifikasi_product==1 && $value->status_verifikasi_label==1 && $value->status_verifikasi_pkp==1 && $value->status_verifikasi_cara_pembuatan==1)?'1':'0';

			$datas[] = $value;
		}
		$data['datas'] = $datas;

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/monitoring/pemenuhan-komitmen',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/monitoring/pemenuhan_komitmen', $data);

	}

	public function masa_berlaku_sppirt()
	{

		$today = date('Y-m-d');
		$last_mont = date('Y-m-d', strtotime('+1 month', strtotime($today)));

		$data = [
			'title' => 'Monitoring Masa Berlaku SPPIRT',
			'userData'=>$this->userData,
			'breadcrumb' => breadcrumb('Monitoring Masa Berlaku SPPIRT', 'backend/monitoring/masa-berlaku-sppirt')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_pengajuan_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('
			tb_pengajuan_sppirt.id_pengajuan, 
			tb_pengajuan_sppirt.status_verifikasi_label, 
			tb_pengajuan_sppirt.status_verifikasi_product, 
			no_sppirt, 
			nama_jenis_pangan, 
			nama_produk_pangan,
			nama_kemasan, 
			id_izin,
			tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
			status_pengajuan, 
			tb_kategori_jenis_pangan.*, 
			no_sppirt_lama, status_no_sppirt, 
			status_sinkronisasi, 
			tb_user.id_kota, 
			tb_user.id_prov, 
			tb_user.nib,
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR) AS masa_berlaku,
		');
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
		if(!empty($this->userData['id_prov'])){
			$query->where('tb_user.id_prov',$this->userData['id_prov']);
		}
		if(!empty($this->userData['id_kota'])){
			$query->where('tb_user.id_kota',$this->userData['id_kota']);
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userData['nib']);
		}
		$query->where('status_pengajuan','2');
		$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR)) <=',$last_mont);
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('
			tb_pengajuan_sppirt.id_pengajuan, 
			tb_pengajuan_sppirt.status_verifikasi_label, 
			tb_pengajuan_sppirt.status_verifikasi_product, 
			tb_pengajuan_sppirt.surat_rekomendasi_pembatalan, 
			tb_pengajuan_sppirt.surat_resmi_pembatalan, 
			tb_pengajuan_sppirt.status_ptsp_product, 
			tb_pengajuan_sppirt.alasan_pembatalan, 
			no_sppirt, nama_jenis_pangan, 
			nama_produk_pangan,nama_kemasan, 
			id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
			status_pengajuan, 
			tb_kategori_jenis_pangan.*, 
			no_sppirt_lama, status_no_sppirt, 
			status_sinkronisasi, 
			tb_user.id_kota, 
			tb_user.id_prov, 
			tb_user.nib,
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR) AS masa_berlaku,
		');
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
		if(!empty($this->userData['id_prov'])){
			$query->where('tb_user.id_prov',$this->userData['id_prov']);
		}
		if(!empty($this->userData['id_kota'])){
			$query->where('tb_user.id_kota',$this->userData['id_kota']);
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userData['nib']);
		}
		$query->where('status_pengajuan','2');
		$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 5 YEAR)) <=',$last_mont);
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$verifikasi_produk = $query->get()->result();
		$datas = array();
		foreach ($verifikasi_produk as $key => $value) {

			$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
			$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

			$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
			$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

			$selisih  = date_diff(date_create($today),date_create($value->masa_berlaku));
			$value->coundown = $selisih->days;

			$datas[] = $value;
		}
		$data['datas'] = $datas;

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/monitoring/masa-berlaku-sppirt',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/monitoring/masa_berlaku_sppirt', $data);


	}

	public function singkronisasi_oss()
	{

		$today = date('Y-m-d');
		$last_mont = date('Y-m-d', strtotime('+3 month', strtotime($today)));

		$data = [
			'title' => 'Monitoring Sinkronisasi OSS',
			'userData'=>$this->userData,
			'breadcrumb' => breadcrumb('Monitoring Sinkronisasi OSS', 'backend/monitoring/masa-berlaku-sppirt')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_pengajuan_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('
			tb_pengajuan_sppirt.id_pengajuan, 
			tb_pengajuan_sppirt.status_verifikasi_label, 
			tb_pengajuan_sppirt.status_verifikasi_product, 
			no_sppirt, 
			nama_jenis_pangan, 
			nama_produk_pangan,
			nama_kemasan, 
			id_izin,
			tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
			status_pengajuan, 
			tb_kategori_jenis_pangan.*, 
			no_sppirt_lama, status_no_sppirt, 
			status_sinkronisasi, 
			tb_user.id_kota, 
			tb_user.id_prov, 
			tb_user.nib,
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 3 MONTH) AS batas_singkronisasi,
		');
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
		if(!empty($this->userData['id_prov'])){
			$query->where('tb_user.id_prov',$this->userData['id_prov']);
		}
		if(!empty($this->userData['id_kota'])){
			$query->where('tb_user.id_kota',$this->userData['id_kota']);
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userData['nib']);
		}
		$query->where('status_pengajuan','2');
		$query->where('status_sinkronisasi',NULL);
		$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 3 MONTH)) >=',$today);
		$total_data = $query->count_all_results();

		$query = $this->pengajuan_sppirt_model->source();
		$query->select('
			tb_pengajuan_sppirt.id_pengajuan, 
			tb_pengajuan_sppirt.status_verifikasi_label, 
			tb_pengajuan_sppirt.status_verifikasi_product, 
			tb_pengajuan_sppirt.surat_rekomendasi_pembatalan, 
			tb_pengajuan_sppirt.surat_resmi_pembatalan, 
			tb_pengajuan_sppirt.status_ptsp_product, 
			tb_pengajuan_sppirt.alasan_pembatalan, 
			no_sppirt, nama_jenis_pangan, 
			nama_produk_pangan,nama_kemasan, 
			id_izin,tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
			status_pengajuan, 
			tb_kategori_jenis_pangan.*, 
			no_sppirt_lama, status_no_sppirt, 
			status_sinkronisasi, 
			tb_user.id_kota, 
			tb_user.id_prov, 
			tb_user.nib,
			DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 3 MONTH) AS batas_singkronisasi,
		');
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
		if(!empty($this->userData['id_prov'])){
			$query->where('tb_user.id_prov',$this->userData['id_prov']);
		}
		if(!empty($this->userData['id_kota'])){
			$query->where('tb_user.id_kota',$this->userData['id_kota']);
		}
		if($this->userData['id_role']==2){
			$query->where('tb_user.nib',$this->userData['nib']);
		}
		$query->where('status_pengajuan','2');
		$query->where('status_sinkronisasi',NULL);
		$query->where('DATE(DATE_ADD(tb_pengajuan_sppirt.created_at, INTERVAL 3 MONTH)) >=',$today);
		$query->limit($limit,$start);
		$query->order_by('created_at','ASC');
		$verifikasi_produk = $query->get()->result();
		$datas = array();
		foreach ($verifikasi_produk as $key => $value) {

			$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
			$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

			$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
			$value->nama_kabkot = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

			$selisih  = date_diff(date_create($today),date_create($value->batas_singkronisasi));
			$value->coundown = $selisih->days;

			$datas[] = $value;
		}
		$data['datas'] = $datas;

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('backend/monitoring/singkronisasi-oss',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/monitoring/singkronisasi_oss', $data);


	}

	public function upload_rekomendasi_pembatalan()
	{
		$id_pengajuan_org = strip_tags($this->input_data['id_pengajuan']);
		$id_pengajuan = encrypt_decrypt('decrypt', $id_pengajuan_org);

		if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['rekomendasi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF tidak aman untuk diunggah.");
				redirect("backend/monitoring/pemenuhan-komitmen");
            }

			$upload_permohonan = $this->cek_permohonan_pembatalan($id_pengajuan);

			if ($upload_permohonan['status'] == 'true') {

				$pembatalan_data = array(
					'status_verifikasi_product' => "0",
					'status_ptsp_product' => "0",
					'tanggal_rekomendasi_pencabutan' => date('Y-m-d H:i:s'),
					'alasan_pembatalan' => 'Melebihi batas Pemenuhan komitmen'
				);

				$pembatalan_data['surat_rekomendasi_pembatalan'] = $upload_permohonan['text'];
			} else {
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect("backend/monitoring/pemenuhan-komitmen");
			}

			$this->pengajuan_sppirt_model->update($pembatalan_data, $id_pengajuan, 'id_pengajuan');

			$this->session->set_flashdata("success", "Surat rekomendasi pencabutan berhasil disimpan");
			redirect("backend/monitoring/pemenuhan-komitmen");

		}else{

			$this->session->set_flashdata("error", "Surat rekomendasi pencabutan tidak boleh kosong");
			redirect("backend/monitoring/pemenuhan-komitmen");

		}
	
	}

	public function approve_pembatalan($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pembatalan_data = array(
			'status_ptsp_product'=>"1",
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
		);

		if (!empty($_FILES['resmi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['resmi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF tidak aman untuk diunggah.");
				redirect("backend/monitoring/pemenuhan-komitmen");
            }
            
			$upload_permohonan = $this->cek_resmi_pembatalan($id);

			if ($upload_permohonan['status'] == 'true') {
				$pembatalan_data['surat_resmi_pembatalan'] = $upload_permohonan['text'];
			}
			else{
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect("backend/monitoring/pemenuhan-komitmen");
			}
		}

		$this->pengajuan_sppirt_model->update($pembatalan_data,$id,'id_pengajuan');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Produk',
			'status'=>'Pencabutan Disetujui',
			'msg'=>'Pencabutan Disetujui',
		);
		send_notification($data_notification);

		$this->session->set_flashdata("success", "Pencabutan berhasil");
		redirect("backend/monitoring/pemenuhan-komitmen");

	}

	public function cancel_pembatalan($id){

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$pambatalan_data = array(
			'status_ptsp_product'=>'2',
			'status_verifikasi_product'=>null,
			'tanggal_approval_pencabutan_ptsp' => date('Y-m-d H:i:s'),
		);
		$this->pengajuan_sppirt_model->update($pambatalan_data,$id,'id_pengajuan');
		
		$this->monitoring_product_model->delete($id,'id_pengajuan');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Produk',
			'status'=>'Permohonan Pencabutan Ditolak',
			'msg'=>'Permohonan Pencabutan Ditolak',
		);
		send_notification($data_notification);
	
		$this->session->set_flashdata("success", "Pencabutan berhasil ditolak");
		redirect("backend/monitoring/pemenuhan-komitmen");
	}

	public function upload_rekomendasi_pembekuan_akun(){

		$nib_org = strip_tags($this->input_data['nib_rekomendasi']);
		$nib = encrypt_decrypt('decrypt', $nib_org);

		if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['rekomendasi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF mengandung JavaScript dan tidak aman untuk diunggah.");
				redirect("backend/monitoring/pemenuhan-komitmen");
            }
            
			$upload_permohonan = $this->cek_permohonan_pembekuan_akun($nib);

			if ($upload_permohonan['status'] == 'true') {
				$pembatalan_data['surat_rekomendasi_pembatalan'] = $upload_permohonan['text'];
				$pembatalan_data['status_dikembalikan'] = 2;
			}
			else{
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect("backend/monitoring/pemenuhan-komitmen");
			}

			$this->user_model->update($pembatalan_data,$nib,'nib');

			$this->session->set_flashdata("success", "Surat rekomendasi pembekuan akun berhasil disimpan");
			redirect("backend/monitoring/pemenuhan-komitmen");
		}else{

			$this->session->set_flashdata("error", "Surat rekomendasi pembekuan akun tidak boleh kosong");
			redirect("backend/monitoring/pemenuhan-komitmen");

		}

		
	}

	public function approve_pembekuan($nib){

		$id = strip_tags($nib);
		$id = encrypt_decrypt('decrypt', $id);

		$pembatalan_data = array(
			'status_dikembalikan'=>"1",
		);

		if (!empty($_FILES['resmi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['resmi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
                $this->session->set_flashdata("error", "File PDF tidak aman untuk diunggah.");
				redirect("backend/monitoring/pemenuhan-komitmen");
            }

			$upload_permohonan = $this->cek_resmi_pembatalan($id);

			if ($upload_permohonan['status'] == 'true') {
				$pembatalan_data['surat_resmi_pembatalan'] = $upload_permohonan['text'];
			}
			else{
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect("backend/monitoring/pemenuhan-komitmen");
			}
		}

		$this->user_model->update($pembatalan_data,$id,'nib');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Cara Pembuatan',
			'status'=>'Pembekuan Akun Disetujui',
			'msg'=>'Pembekuan Akun Disetujui',
		);
		send_notification($data_notification);

		$this->session->set_flashdata("success", "Pembatalan berhasil");
		redirect("backend/monitoring/pemenuhan-komitmen");
	}

	public function cancel_pembekuan($nib){

		$id = strip_tags($nib);
		$id = encrypt_decrypt('decrypt', $id);

		$pambatalan_data = array(
			'status_dikembalikan'=>'0',
			'alasan_penolakan_penangguhan_akun'=>$this->input_data['alasan_penolakan_penangguhan_akun']
		);
		$this->user_model->update($pambatalan_data,$id,'nib');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Cara Pembuatan',
			'status'=>'Pembekuan Akun Ditolak',
			'msg'=>'Pembekuan Akun Ditolak',
		);
		send_notification($data_notification);
		
		$this->session->set_flashdata("success", "Pembatalan berhasil ditolak");
		redirect("backend/monitoring/pemenuhan-komitmen");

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

					/// SCRIPT TRANSFER FILE ///
					// $path_file = 'uploads/verifikasiproduk/surat_rekomendasi_pembatalan/'.$this->upload->data('file_name');
					// $destination_path = PATH_ASSET.'/'.$path_file;
					// $command = 'scp -i ~/.ssh/id_rsa '.$path_file.' '.USER_ASSET.'@'.HOST_ASSET.':'.$destination_path.' 2>&1';
					// $output = shell_exec($command);
					// unlink(FCPATH . './'.$path_file);
					/// SCRIPT TRANSFER FILE ///
			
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

					/// SCRIPT TRANSFER FILE ///
					// $path_file = 'uploads/verifikasiproduk/surat_rekomendasi_pembatalan/'.$this->upload->data('file_name');
					// $destination_path = PATH_ASSET.'/'.$path_file;
					// $command = 'scp -i ~/.ssh/id_rsa '.$path_file.' '.USER_ASSET.'@'.HOST_ASSET.':'.$destination_path.' 2>&1';
					// $output = shell_exec($command);
					// unlink(FCPATH . './'.$path_file);
					/// SCRIPT TRANSFER FILE ///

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
						'text'		=>	'Gagal Upload surat resmi pencabutan. Silakan coba beberapa saat lagi.'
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
						'text'		=>	'Gagal Upload surat resmi pencabutan. Silakan coba beberapa saat lagi.'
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

	private function cek_permohonan_pembekuan_akun($nib){
		$this->load->helper('string');
		$random = random_string('alnum', 4);
		$config = [
			'file_name' => 'Surat-Rekomendasi-Pembatalan-' . date('d-m-Y') . '-' . $random,
			'upload_path' => './uploads/pengawasan/surat_rekomendasi_pembatalan',
			'allowed_types' => 'pdf|doc|docx',
			'max_size' => '10000',
			'encrypt_name' => true,
		];

		$this->load->library('upload', $config);

		$response = array();
		$cek = $this->db->get_where('tb_user', ['nib' => $nib])->row_array();

		if (isset($cek['surat_rekomendasi_pembatalan'])) {
			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('rekomendasi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat rekomendasi pembekuan akun. Silakan coba beberapa saat lagi.'
					);
				}
				else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
					unlink(FCPATH . './uploads/pengawasan/surat_rekomendasi_pembatalan/' . $cek['surat_rekomendasi_pembatalan']);
				}
			}
		}
		else{
			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('rekomendasi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat rekomendasi pembekuan akun. Silakan coba beberapa saat lagi.'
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

}
