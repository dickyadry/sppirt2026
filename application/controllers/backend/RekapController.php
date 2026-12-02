<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RekapController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->log_oss_model = new GeneralModel("tb_log_oss");
		$this->polling_model = new GeneralModel("tb_polling");
		$this->role_model = new GeneralModel("tb_role");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");


		$this->pelaku_usaha_model = new GeneralModel("tb_pelaku_usaha");
		$this->pengajuan_sppirt_model = new GeneralModel("tb_pengajuan_sppirt");
		$this->kecamatan_model = new GeneralModel("tb_kecamatan");
		$this->desa_model = new GeneralModel("tb_desa");
		$this->user_model = new GeneralModel("tb_user");
		$this->jenis_pangan_model = new GeneralModel("tb_jenis_pangan");
		$this->kategori_jenis_pangan_model = new GeneralModel("tb_kategori_jenis_pangan");
		$this->jenis_kemasan_model = new GeneralModel("tb_jenis_kemasan");
		$this->penyimpanan_model = new GeneralModel("tb_penyimpanan");

		$this->jumlah_pelaku_usaha_model = new GeneralModel("jumlah_pelaku_usaha");

		$this->userData = $this->session->userdata('userData');

	}

	public function pelaku_usaha()
	{

		$data = [
			'title' => 'Rekap Pelaku Usaha',
			'breadcrumb' => breadcrumb('Rekap | Pelaku Usaha', 'backend/rekap-pelaku-usaha')
		];

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		$data['userData'] = $this->userData;

		$limit = isset($this->input_data['limit'])?(int)$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$q = isset($this->input_data['q'])?$this->input_data['q']:"";


		if($this->userData['id_role']==3 || $this->userData['id_role']==4 || $this->userData['id_role']==5 || $this->userData['id_role']==8 || $this->userData['id_role']==11){
			$id_prov = $this->userData['id_prov'];
		}else{
			$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
		}

		if($this->userData['id_role']==3 || $this->userData['id_role']==4){
			$id_kota = $this->userData['id_kota'];
		}else{
			$id_kota = (isset($_GET['id_kota']) && $_GET['id_kota']!="")?$_GET['id_kota']:"";
		}

		if(((isset($_GET['search']) && $_GET['search']=true) || (isset($_GET['export']) && $_GET['export']=true))|| ($this->userData['id_role']==3 || $this->userData['id_role']==4)){

			if($id_prov=="" || $id_kota==""){
				$this->session->set_flashdata("error", "Untuk fitur export wajib memilih provinsi atau kab/kota terlebih dahulu");
				redirect("backend/rekap/pelaku-usaha");
			}

			$query = $this->user_model->source();
			$query->select('tb_user.*, tb_provinsi.nama_prov, tb_kota.nama_kota');
			$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
			$query->join('tb_provinsi','tb_user.id_prov=tb_provinsi.id_prov');
			$query->join('tb_kota','tb_user.id_kota=tb_kota.id_kota');
			if($q!=""){
				$query->where('tb_user.nib',$q);
			}
			if($id_prov!=""){
				$query->where('tb_user.id_prov',$id_prov);
			}
			if($id_kota!=""){
				$query->where('tb_user.id_kota',$id_kota);
			}
			$query->where('tb_user.id_role',2);
			$query->order_by('no_urut_pelaku_usaha','DESC');
			$total_data = $query->count_all_results();

			$query = $this->user_model->source();
			$query->select('tb_user.*, tb_provinsi.nama_prov, tb_kota.nama_kota');
			$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
			$query->join('tb_provinsi','tb_user.id_prov=tb_provinsi.id_prov');
			$query->join('tb_kota','tb_user.id_kota=tb_kota.id_kota');
			if($q!=""){
				$query->where('tb_user.nib',$q);
			}
			if($id_prov!=""){
				$query->where('tb_user.id_prov',$id_prov);
			}
			if($id_kota!=""){
				$query->where('tb_user.id_kota',$id_kota);
			}
			$query->where('tb_user.id_role',2);
			$query->order_by('no_urut_pelaku_usaha','DESC');
			$show = 1;

		}else{

			$show = 0;
			$data['datas'] = array();

		}
	

		if(isset($_GET['search']) && $_GET['search']=true){

			$query->limit($limit,$start);
			$data['datas'] = $query->get()->result();

			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/rekap/pelaku-usaha',$limit,$total_data);

			$this->template->load('template/backend', 'backend/rekap/pelaku-usaha', $data);
		}else if(isset($_GET['export']) && $_GET['export']=true){

			$data['datas'] = $query->get()->result();

			$this->load->view('backend/rekap/export-pelaku-usaha', $data);
			
		}else{
			if($show==1){
				$query->limit($limit,$start);
				$data['datas'] = $query->get()->result();
			}else{
				$total_data = 0;
			}
			
			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/rekap/pelaku-usaha',$limit,$total_data);

			$this->template->load('template/backend', 'backend/rekap/pelaku-usaha', $data);
		}

	}

	public function detailProduk($nib){

		$nib = encrypt_decrypt('decrypt', $nib);

		$data = [
			'title' => 'Detail Produk Pelaku Usaha',
			'breadcrumb' => breadcrumb('Detail Produk Pelaku Usaha', 'backend/rekap-pelaku-usaha')
		];
	
		// $explode = explode('%20',$nama);
		// $implode = implode(" ",$explode);

		$query = $this->pengajuan_sppirt_model->source();

		// $str = str_replace(' ','%20',$nama);
		// $query->select('tb_pengajuan_sppirt.*')->where('nama_pelaku_usaha="'.$implode.'"');
		$query->select('tb_pengajuan_sppirt.*')->where('nib="'.$nib.'"');
		$data['datas'] = $query->get()->result();

		//var_dump($data);
		//die;

		$this->template->load('template/backend', 'backend/rekap/produk-pelaku-usaha', $data);
		
	}

	public function dokumen_pemenuhan_komitmen($nib){

		$nib = encrypt_decrypt('decrypt', $nib);

		$query = $this->pelaku_usaha_model->source();
		$query->where('nib',$nib);
		$data = $query->get()->row();

		if(isset($data->nib)){
	        $path = FCPATH . './uploads/komitmen/' . $data->file_komitmen;
	        if (!file_exists($path)) {
	            show_404();
	            return;
	        }

	        $mime = mime_content_type($path);

	        header('Content-Type: ' . $mime);
	        header('Content-Length: ' . filesize($path));
	        header('Content-Disposition: inline; filename="' . basename($path) . '"');
	        header('Cache-Control: public, max-age=604800');

	        readfile($path);
	        exit;

	   	}
		
	}


	public function rekap_data_pirt()
	{

		$data = [
			'title' => 'Rekap Data PIRT',
			'breadcrumb' => breadcrumb('Rekap | Rekap Data PIRT', 'backend/rekap-data-pirt')
		];

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		$data['userData'] = $this->userData;

		$limit = isset($this->input_data['limit'])?(int)$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$limitExportAll = isset($this->input_data['limit'])?(int)$this->input_data['limit']:100;

		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";
		


		if($this->userData['id_role']==3 || $this->userData['id_role']==4 || $this->userData['id_role']==5 || $this->userData['id_role']==8 || $this->userData['id_role']==9 || $this->userData['id_role']==11){
			$id_prov = $this->userData['id_prov'];
		}else{
			$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
		}

		if($this->userData['id_role']==3 || $this->userData['id_role']==4){
			$id_kota = $this->userData['id_kota'];
		}else{
			$id_kota = (isset($_GET['id_kota']) && $_GET['id_kota']!="")?$_GET['id_kota']:"";
		}

		if(((isset($_GET['search']) && $_GET['search']=true) || (isset($_GET['export']) && $_GET['export']=true))|| ($this->userData['id_role']==3 || $this->userData['id_role']==4)){

			$query = $this->pengajuan_sppirt_model->source();
			$query->select('tb_pengajuan_sppirt.*, tb_user.id_prov, tb_user.id_kota');
			$query->select('
				tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
				tb_pengajuan_sppirt.nib, 
				tb_pengajuan_sppirt.status_pengajuan, 
				tb_pengajuan_sppirt.status_ptsp_product,
				tb_pengajuan_sppirt.id_pengajuan, 
				tb_pengajuan_sppirt.nama_produk_pangan, 
				tb_pengajuan_sppirt.file_izin, 
				tb_pengajuan_sppirt.no_sppirt, 
				tb_pengajuan_sppirt.no_sppirt_lama, 
				tb_pengajuan_sppirt.status_no_sppirt, 
				tb_pengajuan_sppirt.status_sinkronisasi, 
				tb_pengajuan_sppirt.id_izin, 
				tb_pengajuan_sppirt.path_fileds,
				tb_pengajuan_sppirt.nama_pelaku_usaha,
				tb_pengajuan_sppirt.nama_usaha,
				tb_input_data_produk.id_jenis_pangan, 
				tb_input_data_produk.id_penyimpanan, 
				tb_input_data_produk.id_jenis_kemasan, 
				tb_input_data_produk.id_kategori_jenis_pangan,
				tb_input_data_produk.komposisi,
				tb_input_data_produk.isi_bersih_produk,
				tb_input_data_produk.masa_simpan,
				tb_input_data_produk.jenis_simpan,
				tb_user.id_prov, 
				tb_user.id_kota,
				tb_user.id_kecamatan,
				tb_user.id_desa,',
			);
			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
			$query->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan');
			if($q!=""){
				$query->group_start();
					$query->like('tb_pengajuan_sppirt.no_sppirt', $q);
					$query-> or_like('tb_pengajuan_sppirt.nib', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_usaha', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_pelaku_usaha', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_produk_pangan', $q);
					$query-> or_like('tb_input_data_produk.komposisi', $q);
				$query->group_end();
			}
			if($id_prov!=""){
				$query->where('tb_user.id_prov',$id_prov);
			}
			if($id_kota!=""){
				$query->where('tb_user.id_kota',$id_kota);
			}
			if($status!="4"){
				$query->where('tb_pengajuan_sppirt.status_pengajuan',$status);
			}
			$query->where('tb_user.id_role',2);


			$query->order_by('tb_pengajuan_sppirt.created_at','DESC');
			$total_data = $query->count_all_results();

			$query = $this->pengajuan_sppirt_model->source();
			$query->select('
					tb_pengajuan_sppirt.created_at as tgl_pengajuan, 
					tb_pengajuan_sppirt.nib, 
					tb_pengajuan_sppirt.status_pengajuan,
					tb_pengajuan_sppirt.status_ptsp_product, 
					tb_pengajuan_sppirt.id_pengajuan, 
					tb_pengajuan_sppirt.nama_produk_pangan, 
					tb_pengajuan_sppirt.file_izin, 
					tb_pengajuan_sppirt.no_sppirt, 
					tb_pengajuan_sppirt.no_sppirt_lama, 
					tb_pengajuan_sppirt.status_no_sppirt, 
					tb_pengajuan_sppirt.status_sinkronisasi, 
					tb_pengajuan_sppirt.id_izin, 
					tb_pengajuan_sppirt.path_fileds,
					tb_pengajuan_sppirt.nama_pelaku_usaha,
					tb_pengajuan_sppirt.nama_usaha,
					tb_input_data_produk.id_jenis_pangan, 
					tb_input_data_produk.id_penyimpanan, 
					tb_input_data_produk.id_jenis_kemasan, 
					tb_input_data_produk.id_kategori_jenis_pangan,
					tb_input_data_produk.komposisi,
					tb_input_data_produk.isi_bersih_produk,
					tb_input_data_produk.masa_simpan,
					tb_input_data_produk.jenis_simpan,
					tb_user.id_prov, 
					tb_user.id_kota,
					tb_user.id_kecamatan,
					tb_user.id_desa,',
			);
			
			$query->join('tb_user', 'tb_user.id_user = tb_pengajuan_sppirt.id_user');
			$query->join('tb_input_data_produk', 'tb_input_data_produk.id_pengajuan = tb_pengajuan_sppirt.id_pengajuan');
			// $query->select('tb_pengajuan_sppirt.*, tb_provinsi.nama_prov, tb_kota.nama_kota');
			// $query->join('tb_user','tb_user.nib=tb_pengajuan_sppirt.nib');
			// $query->join('tb_provinsi','tb_user.id_prov=tb_provinsi.id_prov');
			// $query->join('tb_kota','tb_user.id_kota=tb_kota.id_kota');
			if($q!=""){
				$query->group_start();
					$query->like('tb_pengajuan_sppirt.no_sppirt', $q);
					$query-> or_like('tb_pengajuan_sppirt.nib', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_usaha', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_pelaku_usaha', $q);
					$query-> or_like('tb_pengajuan_sppirt.nama_produk_pangan', $q);
					$query-> or_like('tb_input_data_produk.komposisi', $q);
				$query->group_end();
			}
			if($id_prov!=""){
				$query->where('tb_user.id_prov',$id_prov);
			}
			if($id_kota!=""){
				$limitExportAll = null;
				$query->where('tb_user.id_kota',$id_kota);
			}
			if($status!="4"){
				$query->where('tb_pengajuan_sppirt.status_pengajuan',$status);
			}
			$query->where('tb_user.id_role',2);
			$query->order_by('tb_pengajuan_sppirt.created_at','DESC');
			
			$show = 1;

		}else{
			$show = 0;
			$data['datas'] = array();
		}
	

		if(isset($_GET['search']) && $_GET['search']=true){

			$query->limit($limit,$start);
			$pengajuan_sppirt= $query->get()->result();

			$datas = array();


			foreach ($pengajuan_sppirt as $key => $value) {

				$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
				$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';

				$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
				$value->nama_kota = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';

				$kecamatan = $this->kecamatan_model->find($value->id_kecamatan,'id_kecamatan');
				$value->nama_kecamatan = isset($kecamatan->nama_kecamatan)?$kecamatan->nama_kecamatan:'';

				$desa = $this->desa_model->find($value->id_desa,'id_desa');
				$value->nama_desa = isset($desa->nama_desa)?$desa->nama_desa:'';

				$value->tgl_berlaku_izin = date('d-m-Y', strtotime('+5 years', strtotime($value->tgl_pengajuan)));
				$value->tgl_prengajuan = date('d-m-Y', strtotime($value->tgl_pengajuan));

				$jenis_kemasan = $this->jenis_kemasan_model->find($value->id_jenis_kemasan,'id_jenis_kemasan');
				$value->nama_kemasan = isset($jenis_kemasan->nama_kemasan)?$jenis_kemasan->nama_kemasan:'';

				$kategori_jenis_pangan = $this->kategori_jenis_pangan_model->find($value->id_kategori_jenis_pangan,'id_kategori_jenis_pangan');
				$value->nama_kategori_jenis_pangan = isset($kategori_jenis_pangan->nama_kategori_jenis_pangan)?$kategori_jenis_pangan->nama_kategori_jenis_pangan:'';

				$penyimpanan = $this->penyimpanan_model->find($value->id_penyimpanan,'id_penyimpanan');
				$value->cara_penyimpanan = isset($penyimpanan->cara_penyimpanan)?$penyimpanan->cara_penyimpanan:'';

				$jenis_pangan = $this->jenis_pangan_model->find($value->id_jenis_pangan,'id_jenis_pangan');
				$value->nama_jenis_pangan = isset($jenis_pangan->nama_jenis_pangan)?$jenis_pangan->nama_jenis_pangan:'';

				$value->nama_pelaku_usaha = ($value->nama_pelaku_usaha === null) ? '' : $value->nama_pelaku_usaha;
				$value->nama_usaha = ($value->nama_usaha === null) ? '' : $value->nama_usaha;
				$value->komposisi = ($value->komposisi === null) ? '' : $value->komposisi;
				$value->isi_bersih_produk = ($value->isi_bersih_produk === null) ? '' : $value->isi_bersih_produk;
				$value->masa_simpan = ($value->masa_simpan === null) ? '' : $value->masa_simpan;
				$value->jenis_simpan = ($value->jenis_simpan === null) ? '' : $value->jenis_simpan;

				$value->status_oss = ($value->status_sinkronisasi==1)?'TERKIRIM OSS':'BELUM TERKIRIM OSS';

				$datas[] = $value;
			}

			$data['datas'] = $datas;

			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/rekap/data-pirt',$limit,$total_data);

			$this->template->load('template/backend', 'backend/rekap/data-pirt', $data);

		}else if(isset($_GET['export']) && $_GET['export']=true){
			if($status == "4"){
				if ($limitExportAll) $query->limit($limitExportAll,$start);
				$pengajuan_sppirt= $query->get()->result();
				$datas = array();
	
				foreach ($pengajuan_sppirt as $key => $value) {
	
					$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
					$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
					$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
					$value->nama_kota = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
					$kecamatan = $this->kecamatan_model->find($value->id_kecamatan,'id_kecamatan');
					$value->nama_kecamatan = isset($kecamatan->nama_kecamatan)?$kecamatan->nama_kecamatan:'';
	
					$desa = $this->desa_model->find($value->id_desa,'id_desa');
					$value->nama_desa = isset($desa->nama_desa)?$desa->nama_desa:'';
	
					$value->tgl_berlaku_izin = date('d-m-Y', strtotime('+5 years', strtotime($value->tgl_pengajuan)));
					$value->tgl_prengajuan = date('d-m-Y', strtotime($value->tgl_pengajuan));
	
					$jenis_kemasan = $this->jenis_kemasan_model->find($value->id_jenis_kemasan,'id_jenis_kemasan');
					$value->nama_kemasan = isset($jenis_kemasan->nama_kemasan)?$jenis_kemasan->nama_kemasan:'';
	
					$kategori_jenis_pangan = $this->kategori_jenis_pangan_model->find($value->id_kategori_jenis_pangan,'id_kategori_jenis_pangan');
					$value->nama_kategori_jenis_pangan = isset($kategori_jenis_pangan->nama_kategori_jenis_pangan)?$kategori_jenis_pangan->nama_kategori_jenis_pangan:'';
	
					$penyimpanan = $this->penyimpanan_model->find($value->id_penyimpanan,'id_penyimpanan');
					$value->cara_penyimpanan = isset($penyimpanan->cara_penyimpanan)?$penyimpanan->cara_penyimpanan:'';
	
					$jenis_pangan = $this->jenis_pangan_model->find($value->id_jenis_pangan,'id_jenis_pangan');
					$value->nama_jenis_pangan = isset($jenis_pangan->nama_jenis_pangan)?$jenis_pangan->nama_jenis_pangan:'';

					$value->nama_pelaku_usaha = ($value->nama_pelaku_usaha === null) ? '' : $value->nama_pelaku_usaha;
					$value->nama_usaha = ($value->nama_usaha === null) ? '' : $value->nama_usaha;
					$value->komposisi = ($value->komposisi === null) ? '' : $value->komposisi;
					$value->isi_bersih_produk = ($value->isi_bersih_produk === null) ? '' : $value->isi_bersih_produk;
					$value->masa_simpan = ($value->masa_simpan === null) ? '' : $value->masa_simpan;
					$value->jenis_simpan = ($value->jenis_simpan === null) ? '' : $value->jenis_simpan;

					$value->status_oss = ($value->status_sinkronisasi==1)?'TERKIRIM OSS':'BELUM TERKIRIM OSS';
	
					$datas[] = $value;
				}
	
				$data['datas'] = $datas;			 
				$this->load->view('backend/rekap/export-data-pirt', $data);
			} else {
				$pengajuan_sppirt= $query->get()->result();
				$datas = array();
	
				foreach ($pengajuan_sppirt as $key => $value) {
	
					$provinsi = $this->provinsi_model->find($value->id_prov,'id_prov');
					$value->nama_prov = isset($provinsi->nama_prov)?$provinsi->nama_prov:'';
	
					$kab_kota = $this->kab_kota_model->find($value->id_kota,'id_kota');
					$value->nama_kota = isset($kab_kota->nama_kota)?$kab_kota->nama_kota:'';
	
					$kecamatan = $this->kecamatan_model->find($value->id_kecamatan,'id_kecamatan');
					$value->nama_kecamatan = isset($kecamatan->nama_kecamatan)?$kecamatan->nama_kecamatan:'';
	
					$desa = $this->desa_model->find($value->id_desa,'id_desa');
					$value->nama_desa = isset($desa->nama_desa)?$desa->nama_desa:'';
	
					$value->tgl_berlaku_izin = date('d-m-Y', strtotime('+5 years', strtotime($value->tgl_pengajuan)));
					$value->tgl_prengajuan = date('d-m-Y', strtotime($value->tgl_pengajuan));
	
					$jenis_kemasan = $this->jenis_kemasan_model->find($value->id_jenis_kemasan,'id_jenis_kemasan');
					$value->nama_kemasan = isset($jenis_kemasan->nama_kemasan)?$jenis_kemasan->nama_kemasan:'';
	
					$kategori_jenis_pangan = $this->kategori_jenis_pangan_model->find($value->id_kategori_jenis_pangan,'id_kategori_jenis_pangan');
					$value->nama_kategori_jenis_pangan = isset($kategori_jenis_pangan->nama_kategori_jenis_pangan)?$kategori_jenis_pangan->nama_kategori_jenis_pangan:'';
	
					$penyimpanan = $this->penyimpanan_model->find($value->id_penyimpanan,'id_penyimpanan');
					$value->cara_penyimpanan = isset($penyimpanan->cara_penyimpanan)?$penyimpanan->cara_penyimpanan:'';
	
					$jenis_pangan = $this->jenis_pangan_model->find($value->id_jenis_pangan,'id_jenis_pangan');
					$value->nama_jenis_pangan = isset($jenis_pangan->nama_jenis_pangan)?$jenis_pangan->nama_jenis_pangan:'';
	
					$value->status_oss = ($value->status_sinkronisasi==1)?'TERKIRIM OSS':'BELUM TERKIRIM OSS';
	
					$datas[] = $value;
				}
	
				$data['datas'] = $datas;			 
				$this->load->view('backend/rekap/export-data-pirt', $data);
			}
		} else {

			if($show==1){
				$query->limit($limit,$start);
				$data['datas'] = $query->get()->result();
			}else{
				$total_data = 0;
			}
			
			$data['total_data'] = $total_data;
			$data['limit'] = $limit;
			$data['start'] = $start;
			$data['pagination'] = $this->paging_page('backend/rekap/data-pirt',$limit,$total_data);

			$this->template->load('template/backend', 'backend/rekap/data-pirt', $data);
		}

	}

	public function verifikasi()
	{

		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', '0');

		$this->report_verifikasi_model = new GeneralModel("tb_report_verifikasi");

		$data = [
			'title' => 'Rekap Verifikasi',
			'breadcrumb' => breadcrumb('Rekap | Verifikasi', 'backend/rekap/verifikasi')
		];

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		$data['userData'] = $this->userData;

		$limit = isset($this->input_data['limit'])?(int)$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$data['tahun'] = $tahun	= isset($this->input_data['tahun']) && !empty($this->input_data['tahun']) ? $this->input_data['tahun'] : "";
		$data['date_start'] = $start_date	= isset($this->input_data['date_start']) && !empty($this->input_data['date_start']) ? $this->input_data['date_start'] : "";
		$data['date_end'] = $end_date = isset($this->input_data['date_end']) && !empty($this->input_data['date_end']) ? $this->input_data['date_end'] : "";
		$id_prov	= isset($this->input_data['id_prov']) ? $this->input_data['id_prov'] : "";
		$id_kota	= isset($this->input_data['id_kota']) ? $this->input_data['id_kota'] : "";

		if($this->userData['id_role']==3 || $this->userData['id_role']==4 || $this->userData['id_role']==5 || $this->userData['id_role']==8 || $this->userData['id_role']==9 || $this->userData['id_role']==11){
			$id_prov = $this->userData['id_prov'];
		}else{
			$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
		}

		if($this->userData['id_role']==3 || $this->userData['id_role']==4){
			$id_kota = $this->userData['id_kota'];
		}else{
			$id_kota = (isset($_GET['id_kota']) && $_GET['id_kota']!="")?$_GET['id_kota']:"";
		}
		
		$datas = array();

		$query = $this->provinsi_model->source();
		$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
		if($id_prov!=""){
			$query->where('tb_provinsi.id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('tb_kota.id_kota',$id_kota);
		}
		$provinsi = $query->get()->result();
		foreach ($provinsi as $key => $value) {

			$total_pelaku_usaha = 0;
			$jumlah_sppirt_terbit = 0;
			$jumlah_halal = 0;
			$produk_diverifikasi = 0;
			$label_diverifikasi = 0;
			$pkp_diverifikasi = 0;
			$sarana_diverifikasi = 0;
			$jumlah_pemenuhan_komitmen = 0;

			$query = $this->report_verifikasi_model->source();
			$query->where('id_prov',$value->id_prov);
			$query->where('id_kota',$value->id_kota);
			if($id_prov!=""){
				$query->where('id_prov',$id_prov);
			}
			if($id_kota!=""){
				$query->where('id_kota',$id_kota);
			}
			if($tahun!=""){
				$query->where('tahun',$tahun);
			}

			$report_verifikasi = $query->get()->result();
			foreach ($report_verifikasi as $k => $v) {
				
				$v->total_pelaku_usaha = isset($v->total_pelaku_usaha)?$v->total_pelaku_usaha:0;
				$v->jumlah_sppirt_terbit = isset($v->jumlah_sppirt_terbit)?$v->jumlah_sppirt_terbit:0;
				$v->jumlah_halal = isset($v->jumlah_halal)?$v->jumlah_halal:0;
				$v->produk_diverifikasi = isset($v->produk_diverifikasi)?$v->produk_diverifikasi:0;
				$v->label_diverifikasi = isset($v->label_diverifikasi)?$v->label_diverifikasi:0;
				$v->pkp_diverifikasi = isset($v->pkp_diverifikasi)?$v->pkp_diverifikasi:0;
				$v->sarana_diverifikasi = isset($v->sarana_diverifikasi)?$v->sarana_diverifikasi:0;
				$v->jumlah_pemenuhan_komitmen = isset($v->jumlah_pemenuhan_komitmen)?$v->jumlah_pemenuhan_komitmen:0;

				$total_pelaku_usaha = $total_pelaku_usaha + $v->total_pelaku_usaha;
				$jumlah_sppirt_terbit = $jumlah_sppirt_terbit + $v->jumlah_sppirt_terbit;
				$jumlah_halal = $jumlah_halal + $v->jumlah_halal;
				$produk_diverifikasi = $produk_diverifikasi + $v->produk_diverifikasi;
				$label_diverifikasi = $label_diverifikasi + $v->label_diverifikasi;
				$pkp_diverifikasi = $pkp_diverifikasi + $v->pkp_diverifikasi;
				$sarana_diverifikasi = $sarana_diverifikasi + $v->sarana_diverifikasi;
				$jumlah_pemenuhan_komitmen = $jumlah_pemenuhan_komitmen + $v->jumlah_pemenuhan_komitmen;

			}

			$value->total_pelaku_usaha = $total_pelaku_usaha;
			$value->jumlah_sppirt_terbit = $jumlah_sppirt_terbit;
			$value->jumlah_halal = $jumlah_halal;
			$value->produk_diverifikasi = $produk_diverifikasi;
			$value->label_diverifikasi = $label_diverifikasi;
			$value->pkp_diverifikasi = $pkp_diverifikasi;
			$value->sarana_diverifikasi = $sarana_diverifikasi;
			$value->jumlah_pemenuhan_komitmen = $jumlah_pemenuhan_komitmen;

			$datas[] = $value;
		}

		$data['datas'] = $datas;

		if(isset($_GET['export']) && $_GET['export']=true){
			$this->load->view('backend/rekap/export-verifikasi', $data);
		}else{
			$this->template->load('template/backend', 'backend/rekap/verifikasi', $data);
		}



	}


	public function generate_verifikasi()
	{

	
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', '0');
		
		$this->report_verifikasi_model = new GeneralModel("tb_report_verifikasi");

		for ($tahun=2020; $tahun <=2024 ; $tahun++) { 
		
			$query = $this->provinsi_model->source();
			// $query->limit(5);
			$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
			$provinsi = $query->get()->result();
			foreach ($provinsi as $key => $value) {
				
				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->group_start();
					$query->where('YEAR(tb_user.created_at)',$tahun);
				$query->group_end();
				$value->total_pelaku_usaha = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('status_pengajuan','2');
				$query->group_start();
					$query->where('YEAR(tb_pengajuan_sppirt.created_at)',$tahun);
				$query->group_end();
				$value->jumlah_sppirt_terbit = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_input_label_produk','tb_input_label_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('halal','1');
				$query->group_start();
					$query->where('YEAR(tb_pengajuan_sppirt.created_at)',$tahun);
				$query->group_end();
				$value->jumlah_halal = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('tb_pengajuan_sppirt.status_verifikasi_product !=', '3');
				$query->group_start();
					$query->where('YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_product)',$tahun);
				$query->group_end();
				$value->produk_diverifikasi = $query->count_all_results();

				$query = $this->pengajuan_sppirt_model->source();
				$query->select('tb_pengajuan_sppirt.id_pengajuan');
				$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
				$query->where('tb_user.id_prov',$value->id_prov);
				$query->where('tb_user.id_kota',$value->id_kota);
				$query->where('tb_pengajuan_sppirt.status_verifikasi_label !=', '3');
				$query->group_start();
					$query->where('YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_label)',$tahun);
				$query->group_end();
				$value->label_diverifikasi = $query->count_all_results();

				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->where('status_verifikasi_pkp', 1);
				$query->group_start();
					$query->where('YEAR(tb_user.tanggal_verifikasi_pkp)',$tahun);
				$query->group_end();
				$value->pkp_diverifikasi = $query->count_all_results();

				$query = $this->user_model->source();
				$query->select('tb_user.id_user');
				$query->where('id_prov',$value->id_prov);
				$query->where('id_kota',$value->id_kota);
				$query->where('id_role', 2);
				$query->where('is_active', '1');
				$query->where('status_verifikasi_cara_pembuatan', 1);
				$query->group_start();
					$query->where('YEAR(tb_user.tanggal_verifikasi_cara_pembuatan)',$tahun);
				$query->group_end();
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
				$query->group_start();
					$query->where('YEAR(tb_pengajuan_sppirt.tanggal_pemenuhan_komitmen)',$tahun);
				$query->group_end();
				$value->jumlah_pemenuhan_komitmen = $query->count_all_results();

				$datas[] = $value;	

				$report_verifikasi_data = array(
					'id_prov'=>$value->id_prov,
					'id_kota'=>$value->id_kota,
					'tahun'=>$tahun,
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


	}

	// public function generate_verifikasi()
	// {

	// 	ini_set('memory_limit', '-1');
	// 	ini_set('max_execution_time', '0');
		
	// 	$this->report_verifikasi_model = new GeneralModel("tb_report_verifikasi");

	// 	$data = [
	// 		'title' => 'Rekap Verifikasi',
	// 		'breadcrumb' => breadcrumb('Rekap | Verifikasi', 'backend/rekap/verifikasi')
	// 	];

	// 	$query = $this->provinsi_model->source();
	// 	$data['provinsi'] = $query->get()->result();
	// 	$data['userData'] = $this->userData;

	// 	$limit = isset($this->input_data['limit'])?(int)$this->input_data['limit']:10;
	// 	$page = isset($this->input_data['page'])?(int)$this->input_data['page']:1;
	// 	$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

	// 	$data['date_start'] = $start_date	= isset($this->input_data['date_start']) && !empty($this->input_data['date_start']) ? $this->input_data['date_start'] : "";
	// 	$data['date_end'] = $end_date = isset($this->input_data['date_end']) && !empty($this->input_data['date_end']) ? $this->input_data['date_end'] : "";
	// 	$id_prov	= isset($this->input_data['id_prov']) ? $this->input_data['id_prov'] : "";
	// 	$id_kota	= isset($this->input_data['id_kota']) ? $this->input_data['id_kota'] : "";

	// 	if($this->userData['id_role']==3 || $this->userData['id_role']==4 || $this->userData['id_role']==5){
	// 		$id_prov = $this->userData['id_prov'];
	// 	}else{
	// 		$id_prov = (isset($_GET['id_prov']) && $_GET['id_prov']!="")?$_GET['id_prov']:"";
	// 	}

	// 	if($this->userData['id_role']==3 || $this->userData['id_role']==4){
	// 		$id_kota = $this->userData['id_kota'];
	// 	}else{
	// 		$id_kota = (isset($_GET['id_kota']) && $_GET['id_kota']!="")?$_GET['id_kota']:"";
	// 	}
		
	// 	$datas = array();

	// 	if((isset($_GET['search']) && $_GET['search']==true) || isset($_GET['export']) && $_GET['export']=true){

	// 		$query = $this->provinsi_model->source();
	// 		// $query->limit(5);
	// 		$query->join('tb_kota','tb_kota.id_prov=tb_provinsi.id_prov');
	// 		if($id_prov!=""){
	// 			$query->where('tb_provinsi.id_prov',$id_prov);
	// 		}
	// 		if($id_kota!=""){
	// 			$query->where('tb_kota.id_kota',$id_kota);
	// 		}
	// 		$provinsi = $query->get()->result();
	// 		foreach ($provinsi as $key => $value) {
				
	// 			$query = $this->user_model->source();
	// 			$query->select('tb_user.id_user');
	// 			$query->where('id_prov',$value->id_prov);
	// 			$query->where('id_kota',$value->id_kota);
	// 			$query->where('id_role', 2);
	// 			$query->where('is_active', '1');
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_user.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_user.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->total_pelaku_usaha = $query->count_all_results();

	// 			$query = $this->pengajuan_sppirt_model->source();
	// 			$query->select('tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
	// 			$query->where('tb_user.id_prov',$value->id_prov);
	// 			$query->where('tb_user.id_kota',$value->id_kota);
	// 			$query->where('status_pengajuan','2');
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->jumlah_sppirt_terbit = $query->count_all_results();

	// 			$query = $this->pengajuan_sppirt_model->source();
	// 			$query->select('tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_input_label_produk','tb_input_label_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
	// 			$query->where('tb_user.id_prov',$value->id_prov);
	// 			$query->where('tb_user.id_kota',$value->id_kota);
	// 			$query->where('halal','1');
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->jumlah_halal = $query->count_all_results();

	// 			$query = $this->pengajuan_sppirt_model->source();
	// 			$query->select('tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
	// 			$query->where('tb_user.id_prov',$value->id_prov);
	// 			$query->where('tb_user.id_kota',$value->id_kota);
	// 			$query->where('tb_pengajuan_sppirt.status_verifikasi_product !=', '3');
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->produk_diverifikasi = $query->count_all_results();

	// 			$query = $this->pengajuan_sppirt_model->source();
	// 			$query->select('tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
	// 			$query->where('tb_user.id_prov',$value->id_prov);
	// 			$query->where('tb_user.id_kota',$value->id_kota);
	// 			$query->where('tb_pengajuan_sppirt.status_verifikasi_label !=', '3');
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->label_diverifikasi = $query->count_all_results();

	// 			$query = $this->user_model->source();
	// 			$query->select('tb_user.id_user');
	// 			$query->where('id_prov',$value->id_prov);
	// 			$query->where('id_kota',$value->id_kota);
	// 			$query->where('id_role', 2);
	// 			$query->where('is_active', '1');
	// 			$query->where('status_verifikasi_pkp', 1);
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_user.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_user.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->pkp_diverifikasi = $query->count_all_results();

	// 			$query = $this->user_model->source();
	// 			$query->select('tb_user.id_user');
	// 			$query->where('id_prov',$value->id_prov);
	// 			$query->where('id_kota',$value->id_kota);
	// 			$query->where('id_role', 2);
	// 			$query->where('is_active', '1');
	// 			$query->where('status_verifikasi_cara_pembuatan', 1);
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_user.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_user.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->sarana_diverifikasi = $query->count_all_results();

	// 			$query = $this->pengajuan_sppirt_model->source();
	// 			$query->select('tb_pengajuan_sppirt.id_pengajuan');
	// 			$query->join('tb_user','tb_user.id_user=tb_pengajuan_sppirt.id_user');
	// 			$query->where('tb_user.id_prov',$value->id_prov);
	// 			$query->where('tb_user.id_kota',$value->id_kota);
	// 			$query->where('status_pengajuan','2');
	// 			$query->where('tb_pengajuan_sppirt.status_verifikasi_product', 1);
	// 			$query->where('tb_pengajuan_sppirt.status_verifikasi_label', 1);
	// 			$query->where('tb_user.status_verifikasi_pkp', 1);
	// 			$query->where('tb_user.status_verifikasi_cara_pembuatan', 1);
	// 			if($start_date!="" && $end_date!=""){
	// 				$query->group_start();
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) >=',$start_date);
	// 					$query->where('DATE(tb_pengajuan_sppirt.created_at) <=',$end_date);
	// 				$query->group_end();
	// 			}
	// 			$value->jumlah_pemenuhan_komitmen = $query->count_all_results();

	// 			$datas[] = $value;	

	// 			$report_verifikasi_data = array(
	// 				'id_prov'=>$value->id_prov,
	// 				'id_kota'=>$value->id_kota,
	// 				'tahun'=>2024,
	// 				'total_pelaku_usaha'=>$value->total_pelaku_usaha,
	// 				'jumlah_sppirt_terbit'=>$value->jumlah_sppirt_terbit,
	// 				'jumlah_halal'=>$value->jumlah_halal,
	// 				'produk_diverifikasi'=>$value->produk_diverifikasi,
	// 				'label_diverifikasi'=>$value->label_diverifikasi,
	// 				'pkp_diverifikasi'=>$value->pkp_diverifikasi,
	// 				'sarana_diverifikasi'=>$value->sarana_diverifikasi,
	// 				'jumlah_pemenuhan_komitmen'=>$value->jumlah_pemenuhan_komitmen,
	// 			);
	// 			$this->report_verifikasi_model->insert($report_verifikasi_data);

	// 		}

	// 		$data['datas'] = $datas;

	// 		if(isset($_GET['search']) && $_GET['search']=true){
	// 			$this->template->load('template/backend', 'backend/rekap/verifikasi', $data);
	// 		}else if(isset($_GET['export']) && $_GET['export']=true){
	// 			$this->load->view('backend/rekap/export-verifikasi', $data);
	// 		}

	// 	}else{

	// 		$data['datas'] = $datas;
	// 		$this->template->load('template/backend', 'backend/rekap/verifikasi', $data);

	// 	}

	// }

	public function report_logs_oss(){

		$data = [
			'title' => 'Log OSS',
			'breadcrumb' => breadcrumb('Log OSS ', 'backend/log-oss')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:50;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$data['start_date'] = $start_date = isset($_GET['start_date'])?$_GET['start_date']:date('Y-m-d');
		$data['end_date'] = $end_date = isset($_GET['end_date'])?$_GET['end_date']:date('Y-m-d');
		
		$query = $this->log_oss_model->source();
		if($start_date!="" && $end_date!=""){
			$query->group_start();
				$query->where('DATE(created_at) >=',$start_date);
				$query->where('DATE(created_at) <=',$end_date);
			$query->group_end();
		}
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->log_oss_model->source();
		if($start_date!="" && $end_date!=""){
			$query->group_start();
				$query->where('DATE(created_at) >=',$start_date);
				$query->where('DATE(created_at) <=',$end_date);
			$query->group_end();
		}
 		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$data['datas'] = $query->get()->result();	

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['number'] = (($page-1)*$limit);
		$data['pagination'] = $this->paging_page('backend/log-oss',$limit,$total_data);

		$this->template->load('template/backend', 'backend/rekap/log_oss', $data);


	}

	public function report_polling(){

		$data = [
			'title' => 'Report Polling',
			'breadcrumb' => breadcrumb('Report Polling', 'backend/report/polling')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:50;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$data['q'] = $q = isset($_GET['q'])?$_GET['q']:'';
		$data['rating'] = $rating = isset($_GET['rating'])?$_GET['rating']:'';
		$data['start_date'] = $start_date = isset($_GET['start_date'])?$_GET['start_date']:'';
		$data['end_date'] = $end_date = isset($_GET['end_date'])?$_GET['end_date']:'';
		
		$query = $this->polling_model->source();
		if($q!=""){
			$query->group_start();
				$query->like('email',$q);
				$query->or_like('catatan',$q);
			$query->group_end();
		}
		if($rating!=""){
			$query->where('polling',$rating);
		}
		if($start_date!="" && $end_date!=""){
			$query->group_start();
				$query->where('DATE(created_at) >=',$start_date);
				$query->where('DATE(created_at) <=',$end_date);
			$query->group_end();
		}
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->polling_model->source();
		if($start_date!="" && $end_date!=""){
			$query->group_start();
				$query->where('DATE(created_at) >=',$start_date);
				$query->where('DATE(created_at) <=',$end_date);
			$query->group_end();
		}
		if($q!=""){
			$query->group_start();
				$query->like('email',$q);
				$query->or_like('catatan',$q);
			$query->group_end();
		}
		if($rating!=""){
			$query->where('polling',$rating);
		}
 		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$data['datas'] = $query->get()->result();	

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['number'] = (($page-1)*$limit);
		$data['pagination'] = $this->paging_page('backend/report/polling',$limit,$total_data);

		$this->template->load('template/backend', 'backend/rekap/polling', $data);


	}


}
