<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PembatalanCPPOBController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');
		$this->load->model('Datatable_Model');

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

		$this->userlog = $this->session->userdata('userData');

		// print_r($this->userlog);
		// die();


	}

	public function index(){

		$data = [
			'title' => 'Permohonan Pelarangan 3 Tahun',
			'breadcrumb' => breadcrumb('Permohonan Pelarangan 3 Tahun', 'backend/pelarangan/permohonan-pelarangan')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','2');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','2');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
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
		$data['pagination'] = $this->paging_page('backend/pelarangan/permohonan-pelarangan',$limit,$total_data);
		$data['export_url'] = base_url('backend/pelarangan/permohonan-pelarangan/export-excel');

		$this->template->load('template/backend', 'backend/pembatalan_cppob/list', $data);
	}

	public function pembatalan_disetujui(){
		$data = [
			'title' => 'Pelarangan 3 Tahun Disetujui',
			'breadcrumb' => breadcrumb('Pelarangan 3 Tahun Disetujui', 'backend/pelarangan/permohonan-pelarangan')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','1');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','1');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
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
		$data['pagination'] = $this->paging_page('backend/pelarangan/pelarangan-disetujui',$limit,$total_data);
		$data['export_url'] = base_url('backend/pelarangan/pelarangan-disetujui/export-excel');

		$this->template->load('template/backend', 'backend/pembatalan_cppob/list', $data);
	}

	public function pembatalan_ditolak(){
		$data = [
			'title' => 'Pelarangan 3 Tahun Ditolak',
			'breadcrumb' => breadcrumb('Pelarangan 3 Tahun Ditolak', 'backend/pelarangan/pelarangan-ditolak')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','0');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		$query->where('tb_user.status_dikembalikan','0');
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->where('jenis_pengajuan','larangan_3_tahun');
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
		$data['pagination'] = $this->paging_page('backend/pembatalan-akun/pembatalan-ditolak',$limit,$total_data);
		$data['export_url'] = base_url('backend/pembatalan-akun/pembatalan-ditolak/export-excel');

		$this->template->load('template/backend', 'backend/pembatalan_cppob/list', $data);
	}

	public function pengajuan_pembatalan(){
		$data = [
			'title' => 'Pengajuan Pelarangan 3 Tahun',
			'breadcrumb' => breadcrumb('Pengajuan Pelarangan 3 Tahun', 'backend/pembatalan-akun/pengajuan-pembatalan')
		];

		$this->template->load('template/backend', 'backend/pembatalan_cppob/pengajuan_pembatalan', $data);

	}

	public function search_nib(){
		if ($this->input->is_ajax_request()) {
			// $nib = encrypt_decrypt('decrypt',$this->input_data['nib']);
			$nib = $this->input_data['nib'];

			// $user = $this->user_model->find($nib, 'nib');
			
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

	public function save_submission(){
		if ($this->input->is_ajax_request()) {
			$pembatalan_data = array(
				'alasan_pembatalan_cara_pembuatan'=>$this->input_data['alasan_pembatalan'],
				'status_dikembalikan'=> "2"
			);

			if (!empty($_FILES['rekomendasi_pembatalan']['name'])) {

				$pdf_content = file_get_contents($_FILES['rekomendasi_pembatalan']['tmp_name']);
	            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {

	            	$result['status'] = false;
					$result['message'] = "File PDF tidak aman untuk diunggah.";
					echo json_encode($result);
					exit();

	            }

				$upload_permohonan = $this->cek_permohonan_pembatalan($this->input_data['nib_modal']);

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


			$this->user_model->update($pembatalan_data,$this->input_data['nib_modal'],'nib');
			
			$result['status'] = 200;
			$result['message'] = 'Permohonan Pembatalan berhasil dikirim';
			echo json_encode($result);
		}
		else{
			$result['status'] = false;
			$result['message'] = "Access Denied";
			echo json_encode($result);
		}
	}

	public function approve($nib){

		$id = strip_tags($nib);
		$id = encrypt_decrypt('decrypt', $id);

		$url_return = "backend/pelarangan/permohonan-pelarangan";

		if (isset($this->input_data['url_return']) && !empty($this->input_data['url_return'])) {
			$url_return = $this->input_data['url_return'];
		}

		$pembatalan_data = array(
			'status_dikembalikan'=>"1",
			'tanggal_approval_pembekuan_ptsp' => date('Y-m-d H:i:s'),
		);

		if (!empty($_FILES['resmi_pembatalan']['name'])) {

			$pdf_content = file_get_contents($_FILES['resmi_pembatalan']['tmp_name']);
            if (preg_match('/\/JavaScript|\/JS/', $pdf_content)) {
            	$this->session->set_flashdata("error", "File PDF tidak aman untuk diunggah.");
				redirect($url_return);
            }

			$upload_permohonan = $this->cek_resmi_pembatalan($id);

			if ($upload_permohonan['status'] == 'true') {
				$pembatalan_data['surat_resmi_pembatalan'] = $upload_permohonan['text'];
			}
			else{
				$this->session->set_flashdata("error", $upload_permohonan['text']);
				redirect($url_return);
			}
		}

		$this->user_model->update($pembatalan_data,$id,'nib');

		//// SEND NOTIFICATION ///
		$data_notification = array(
			'id'=>$id,
			'type'=>'Verifikasi Cara Pembuatan',
			'status'=>'Pelarangan 3 Tahun Disetujui',
			'msg'=>'Pelarangan 3 Tahun Disetujui',
		);
		send_notification($data_notification);

		$user = $this->user_model->find($id,'nib');
		$this->_sendEmail($user);

		$this->session->set_flashdata("success", "Pelarangan 3 tahun berhasil");
		redirect($url_return);
	}

	public function cancel($nib){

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
			'status'=>'Pelarangan 3 Tahun Ditolak',
			'msg'=>'Pelarangan 3 Tahun Ditolak',
		);
		send_notification($data_notification);
		
		$this->session->set_flashdata("success", "Pelarangan 3 tahun berhasil ditolak");
		redirect("backend/pelarangan/permohonan-pelarangan");
	}

	public function reactivate_akun(){
		$data = [
			'title' => 'Reactivate Akun',
			'breadcrumb' => breadcrumb('Reactivate Akun', 'backend/pembatalan-akun/reactivate-akun')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$status = isset($this->input_data['status'])?$this->input_data['status']:"";
		$status_dikembalikan = isset($this->input_data['status_dikembalikan'])?$this->input_data['status_dikembalikan']:"";
		$q = isset($this->input_data['q'])?$this->input_data['q']:"";

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		if ($status_dikembalikan != "") {
			$query->where('tb_user.status_dikembalikan',$status_dikembalikan);
		} else {
			$query->where('tb_user.status_dikembalikan !=','0');
		}
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->order_by('created_at','DESC');
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('tb_user.*');
		$query->join('tb_pelaku_usaha','tb_user.nib=tb_pelaku_usaha.nib');
		$query->where('tb_user.id_role',2);
		if ($status_dikembalikan != "") {
			$query->where('tb_user.status_dikembalikan',$status_dikembalikan);
		} else {
			$query->where('tb_user.status_dikembalikan !=','0');
		}
		
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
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
					$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);	
					$query->or_where('tb_user.status_verifikasi_cara_pembuatan',NULL);
				$query->group_end();
			}else{
				$query->where('tb_user.status_verifikasi_cara_pembuatan',$status);
			}
		}
		$query->limit($limit,$start);
		if (in_array((int)$this->userlog["id_role"], [3, 4])) {
			$query->order_by('recommend_time','DESC');
		} else {
			$query->order_by('created_at','DESC');
		}

		$verifikasi_produk = $query->get()->result();
		// print_r($this->db->last_query());exit;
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
		$data['pagination'] = $this->paging_page('backend/pembatalan-akun/reactivate-akun',$limit,$total_data);

		$this->template->load('template/backend', 'backend/reactivate_akun/list', $data);
	}

	public function process_reactivate($nib){
		$id = strip_tags($nib);
		$id = encrypt_decrypt('decrypt', $id);



		$reactivate_data = array(
			'status_dikembalikan'	=>	'0',
			'reactivate_time'		=>	gmdate("Y-m-d H:i:s",time()+60*60*7),
			'reactivate_by'			=>	$this->userlog['id']
		);
		$this->user_model->update($reactivate_data,$id,'nib');

		$this->session->set_flashdata("success", "Akun berhasil diaktifkan kemabali");
		redirect("backend/pembatalan-akun/reactivate-akun");
	}
	public function rekomendasi_reactivate($nib){
		$id = strip_tags($nib);
		$id = encrypt_decrypt('decrypt', $id);



		$reactivate_data = array(
			'status_dikembalikan'	=>	'2',
			'recommend_time'		=>	gmdate("Y-m-d H:i:s",time()+60*60*7),
			'recommend_by'			=>	$this->userlog['id']
		);
		$this->user_model->update($reactivate_data,$id,'nib');

		$this->session->set_flashdata("success", "Akun direkomendasikan diaktifkan kembali");
		redirect("backend/pembatalan-akun/reactivate-akun");
	}

	private function cek_permohonan_pembatalan($nib){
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
						'text'		=>	'Gagal Upload surat rekomendasi pembatalan. Silakan coba beberapa saat lagi.'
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
						'text'		=>	'Gagal Upload surat rekomendasi pembatalan. Silakan coba beberapa saat lagi.'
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

	private function cek_resmi_pembatalan($nib){
		$this->load->helper('string');
		$random = random_string('alnum', 4);
		$config = [
			'file_name' => 'Surat-Resmi-Pelarangan-3-Tahun-' . date('d-m-Y') . '-' . $random,
			'upload_path' => './uploads/pengawasan/surat_resmi_pembatalan',
			'allowed_types' => 'pdf|doc|docx',
			'max_size' => '10000',
			'encrypt_name' => true,
		];

		$this->load->library('upload', $config);

		$response = array();
		$cek = $this->db->get_where('tb_user', ['nib' => $nib])->row_array();

		if (isset($cek['surat_resmi_pembatalan'])) {
			if (!empty($_FILES['resmi_pembatalan']['name'])) {
				if (!$this->upload->do_upload('resmi_pembatalan')) {
					$response = array(
						'status'	=>	'false',
						'text'		=>	'Gagal Upload surat resmi pelarangan 3 tahun. Silakan coba beberapa saat lagi.'
					);
				}
				else {
					$response = array(
						'status'	=>	'true',
						'text'		=>	$this->upload->data('file_name')
					);
					unlink(FCPATH . './uploads/pengawasan/surat_resmi_pembatalan/' . $cek['surat_resmi_pembatalan']);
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

	function permohonan_pembatalan_export_excel()
	{
		$user = $this->session->userdata('userData');
		$column_order = [null, 'tb_provinsi.nama_provinsi', 'tb_kota.nama_kota', 'tb_user.nib', 'tb_user.nama_pelaku_usaha', 'tb_user.alamat_usaha', 'tb_user.alasan_pembatalan_cara_pembuatan', 'tb_user.created_at'];
		$column_search = [];
		$order = ['tb_user.created_at' => 'DESC'];

		$where["tb_user.id_role"] = 2;
		$where["tb_user.status_dikembalikan"] = "2";
		$where["tb_user.jenis_pengajuan"] = "larangan_3_tahun";
		$where['tb_user.deleted_at'] = null;

		if(!empty($user['id_prov'])){
			$where["tb_user.id_prov"] = $user['id_prov'];
		}
		if(!empty($user['id_kota'])){
			$where["tb_user.id_kota"] = $user['id_kota'];
		}


		$query = [
			'table' => 'tb_user',
			'select' => 'tb_user.*, tb_pelaku_usaha.*, tb_provinsi.nama_prov as nama_provinsi, tb_kota.nama_kota as nama_kota',
			'where' => $where,
			'join' => [
				['tb_pelaku_usaha', 'tb_pelaku_usaha.nib = tb_user.nib', 'inner'],
				['tb_provinsi', 'tb_provinsi.id_prov = tb_user.id_prov', 'inner'],
				['tb_kota', 'tb_kota.id_kota = tb_user.id_kota', 'inner']
			]
		];

		require(APPPATH . 'third_party/PHPExcel/PHPExcel.php');
		require(APPPATH . 'third_party/PHPExcel/PHPExcel/Writer/Excel2007.php');

		$excel = new PHPExcel();
		$excel->getProperties()->setCreator('SPPIRT')
			->setLastModifiedBy('SPPIRT')
			->setTitle('Export Data Permohonan Penangguhan Akun')
			->setKeywords('Penangguhan Akun');

		$style_col = array(
			'font' => array('bold' => true),
			'alignment' => [
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
			],
		);

		$excel->setActiveSheetIndex(0)->setCellValue('A1', "EXPORT DATA PERMOHONAN PENANGGUHAN AKUN");
		$excel->getActiveSheet()->mergeCells('A1:G1');
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
		$excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$excel->setActiveSheetIndex(0)->setCellValue('A2', 'NO');
		$excel->setActiveSheetIndex(0)->setCellValue('B2', 'PROVINSI');
		$excel->setActiveSheetIndex(0)->setCellValue('C2', 'KABUPATEN/KOTA');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NIB');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NAMA PELAKU USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('E2', 'ALAMAT USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('F2', 'ALASAN PEMBATALAN');
		$excel->setActiveSheetIndex(0)->setCellValue('G2', 'TERDAFTAR');

		$excel->getActiveSheet()->getStyle('A2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('B2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('C2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('D2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('E2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('F2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('G2')->applyFromArray($style_col);

		$accounts = $this->Datatable_Model->getDataTables($query, $column_order, $column_search, $order);
		$data = $this->db->get('tb_user')->row();
		$numrow = 3;
		$no = 1;

		foreach ($accounts as $account) {
			$tgl_terdaftar = date('d-m-Y', strtotime($account->created_at));

			$excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no++);
			$excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, $account->nama_provinsi);
			$excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $account->nama_kota);
			$excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $account->nama_pelaku_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('E' . $numrow, $account->alamat_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('F' . $numrow, $account->alasan_pembatalan_cara_pembuatan);
			$excel->setActiveSheetIndex(0)->setCellValue('G' . $numrow, $tgl_terdaftar);

			$numrow++;
		}
		
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);

		$excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
		$excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$excel->getActiveSheet(0)->setTitle("PERMOHONAN PENANGGUHAN AKUN");
		$excel->setActiveSheetIndex(0);
		$filename = 'Export Data Permohonan Penangguhan Akun' . '.xlsx';
		$excel->getActiveSheet()->setTitle("PERMOHONAN PENANGGUHAN AKUN");
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$writer->save('php://output');

		exit;
	}

	function pembatalan_disetujui_export_excel()
	{
		$user = $this->session->userdata('userData');
		$column_order = [null, 'tb_provinsi.nama_provinsi', 'tb_kota.nama_kota', 'tb_user.nib', 'tb_user.nama_pelaku_usaha', 'tb_user.alamat_usaha', 'tb_user.alasan_pembatalan_cara_pembuatan', 'tb_user.created_at'];
		$column_search = [];
		$order = ['tb_user.created_at' => 'DESC'];

		$where["tb_user.id_role"] = 2;
		$where["tb_user.status_dikembalikan"] = "1";
		$where["tb_user.jenis_pengajuan"] = "larangan_3_tahun";
		$where['tb_user.deleted_at'] = null;

		if(!empty($user['id_prov'])){
			$where["tb_user.id_prov"] = $user['id_prov'];
		}
		if(!empty($user['id_kota'])){
			$where["tb_user.id_kota"] = $user['id_kota'];
		}


		$query = [
			'table' => 'tb_user',
			'select' => 'tb_user.*, tb_pelaku_usaha.*, tb_provinsi.nama_prov as nama_provinsi, tb_kota.nama_kota as nama_kota',
			'where' => $where,
			'join' => [
				['tb_pelaku_usaha', 'tb_pelaku_usaha.nib = tb_user.nib', 'inner'],
				['tb_provinsi', 'tb_provinsi.id_prov = tb_user.id_prov', 'inner'],
				['tb_kota', 'tb_kota.id_kota = tb_user.id_kota', 'inner']
			]
		];

		require(APPPATH . 'third_party/PHPExcel/PHPExcel.php');
		require(APPPATH . 'third_party/PHPExcel/PHPExcel/Writer/Excel2007.php');

		$excel = new PHPExcel();
		$excel->getProperties()->setCreator('SPPIRT')
			->setLastModifiedBy('SPPIRT')
			->setTitle('Export Data Penangguhan Akun Disetujui')
			->setKeywords('Penangguhan Akun');

		$style_col = array(
			'font' => array('bold' => true),
			'alignment' => [
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
			],
		);

		$excel->setActiveSheetIndex(0)->setCellValue('A1', "EXPORT DATA PENANGGUHAN AKUN DISETUJUI");
		$excel->getActiveSheet()->mergeCells('A1:G1');
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
		$excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$excel->setActiveSheetIndex(0)->setCellValue('A2', 'NO');
		$excel->setActiveSheetIndex(0)->setCellValue('B2', 'PROVINSI');
		$excel->setActiveSheetIndex(0)->setCellValue('C2', 'KABUPATEN/KOTA');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NIB');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NAMA PELAKU USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('E2', 'ALAMAT USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('F2', 'ALASAN PEMBATALAN');
		$excel->setActiveSheetIndex(0)->setCellValue('G2', 'TERDAFTAR');

		$excel->getActiveSheet()->getStyle('A2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('B2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('C2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('D2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('E2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('F2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('G2')->applyFromArray($style_col);

		$accounts = $this->Datatable_Model->getDataTables($query, $column_order, $column_search, $order);
		$data = $this->db->get('tb_user')->row();
		$numrow = 3;
		$no = 1;

		foreach ($accounts as $account) {
			$tgl_terdaftar = date('d-m-Y', strtotime($account->created_at));

			$excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no++);
			$excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, $account->nama_provinsi);
			$excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $account->nama_kota);
			$excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $account->nama_pelaku_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('E' . $numrow, $account->alamat_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('F' . $numrow, $account->alasan_pembatalan_cara_pembuatan);
			$excel->setActiveSheetIndex(0)->setCellValue('G' . $numrow, $tgl_terdaftar);

			$numrow++;
		}
		
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);

		$excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
		$excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$excel->getActiveSheet(0)->setTitle("PENANGGUHAN AKUN DISETUJUI");
		$excel->setActiveSheetIndex(0);
		$filename = 'Export Data Penangguhan Akun Disetujui' . '.xlsx';
		$excel->getActiveSheet()->setTitle("PENANGGUHAN AKUN DISETUJUI");
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$writer->save('php://output');
		// $writer->download('php://output');
		exit;
	}

	function pembatalan_ditolak_export_excel()
	{
		$user = $this->session->userdata('userData');
		$column_order = [null, 'tb_provinsi.nama_provinsi', 'tb_kota.nama_kota', 'tb_user.nib', 'tb_user.nama_pelaku_usaha', 'tb_user.alamat_usaha', 'tb_user.alasan_pembatalan_cara_pembuatan', 'tb_user.created_at'];
		$column_search = [];
		$order = ['tb_user.created_at' => 'DESC'];
		
		$where["tb_user.id_role"] = 2;
		$where["tb_user.status_dikembalikan"] = "0";
		$where["tb_user.jenis_pengajuan"] = "larangan_3_tahun";
		$where['tb_user.deleted_at'] = null;

		if(!empty($user['id_prov'])){
			$where["tb_user.id_prov"] = $user['id_prov'];
		}
		if(!empty($user['id_kota'])){
			$where["tb_user.id_kota"] = $user['id_kota'];
		}


		$query = [
			'table' => 'tb_user',
			'select' => 'tb_user.*, tb_pelaku_usaha.*, tb_provinsi.nama_prov as nama_provinsi, tb_kota.nama_kota as nama_kota',
			'where' => $where,
			'join' => [
				['tb_pelaku_usaha', 'tb_pelaku_usaha.nib = tb_user.nib', 'inner'],
				['tb_provinsi', 'tb_provinsi.id_prov = tb_user.id_prov', 'inner'],
				['tb_kota', 'tb_kota.id_kota = tb_user.id_kota', 'inner']
			]
		];

		require(APPPATH . 'third_party/PHPExcel/PHPExcel.php');
		require(APPPATH . 'third_party/PHPExcel/PHPExcel/Writer/Excel2007.php');

		$excel = new PHPExcel();
		$excel->getProperties()->setCreator('SPPIRT')
			->setLastModifiedBy('SPPIRT')
			->setTitle('Export Data Penangguhan Akun Ditolak')
			->setKeywords('Penangguhan Akun');

		$style_col = array(
			'font' => array('bold' => true),
			'alignment' => [
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
			],
		);

		$excel->setActiveSheetIndex(0)->setCellValue('A1', "EXPORT DATA PENANGGUHAN AKUN DITOLAK");
		$excel->getActiveSheet()->mergeCells('A1:G1');
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
		$excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$excel->setActiveSheetIndex(0)->setCellValue('A2', 'NO');
		$excel->setActiveSheetIndex(0)->setCellValue('B2', 'PROVINSI');
		$excel->setActiveSheetIndex(0)->setCellValue('C2', 'KABUPATEN/KOTA');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NIB');
		$excel->setActiveSheetIndex(0)->setCellValue('D2', 'NAMA PELAKU USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('E2', 'ALAMAT USAHA');
		$excel->setActiveSheetIndex(0)->setCellValue('F2', 'ALASAN PEMBATALAN');
		$excel->setActiveSheetIndex(0)->setCellValue('G2', 'TERDAFTAR');

		$excel->getActiveSheet()->getStyle('A2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('B2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('C2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('D2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('E2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('F2')->applyFromArray($style_col);
		$excel->getActiveSheet()->getStyle('G2')->applyFromArray($style_col);

		$accounts = $this->Datatable_Model->getDataTables($query, $column_order, $column_search, $order);
		$data = $this->db->get('tb_user')->row();
		$numrow = 3;
		$no = 1;

		foreach ($accounts as $account) {
			$tgl_terdaftar = date('d-m-Y', strtotime($account->created_at));

			$excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no++);
			$excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, $account->nama_provinsi);
			$excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $account->nama_kota);
			$excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $account->nama_pelaku_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('E' . $numrow, $account->alamat_usaha);
			$excel->setActiveSheetIndex(0)->setCellValue('F' . $numrow, $account->alasan_pembatalan_cara_pembuatan);
			$excel->setActiveSheetIndex(0)->setCellValue('G' . $numrow, $tgl_terdaftar);

			$numrow++;
		}
		
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);

		$excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
		$excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
		$excel->getActiveSheet(0)->setTitle("PENANGGUHAN AKUN DITOLAK");
		$excel->setActiveSheetIndex(0);
		$filename = 'Export Data Penangguhan Akun Ditolak' . '.xlsx';
		$excel->getActiveSheet()->setTitle("PENANGGUHAN AKUN DITOLAK");
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$writer->save('php://output');
		// $writer->download('php://output');
		exit;
	}

	
	private function _sendEmail($user)
	{
		$this->load->library('email');

		$tanggal_penangguhan = date('Y-m-d');
		$tanggal_berakhir = date(
			'Y-m-d',
			strtotime('+3 years', strtotime($tanggal_penangguhan))
		);

		$data = array(
			'user' => $user,
			'tanggal_penangguhan' => date('d-m-Y', strtotime($tanggal_penangguhan)),
			'tanggal_berakhir' => date('d-m-Y', strtotime($tanggal_berakhir)),
		);

		$subject = "Pemberitahuan Pelarangan Selama 3 Tahun";

		$this->email->clear();

		$this->email->set_newline("\r\n");
		// $this->email->to('adryanzyahdicky@gmail.com');
		$this->email->to($user->email);

		$this->email->from('sppirt@pom.go.id', 'SPPIRT BPOM');

		$message = $this->load->view(
			"backend/pembatalan_cppob/email_pelarangan_3_tahun",
			$data,
			true
		);

		$this->email->subject($subject);
		$this->email->message($message);

		if (!$this->email->send()) {

			$debug = $this->email->print_debugger();

			// log_message('error', 'Gagal mengirim email pelarangan 3 tahun: ' . $debug);

			// show_error(
			// 	'<h3>Gagal Mengirim Email</h3>
			// 	<p>Email pemberitahuan pelarangan 3 tahun gagal dikirim.</p>
			// 	<pre>' . htmlspecialchars($debug, ENT_QUOTES, 'UTF-8') . '</pre>',
			// 	500,
			// 	'Email Sending Error'
			// );

			return false;
		}

		return true;
	}

}