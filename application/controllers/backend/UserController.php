<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends MY_Controller {

	public function __construct(){
		parent::__construct();

		$this->load->library('image_lib');

		$this->user_model = new GeneralModel("tb_user");
		$this->pelaku_usaha_model = new GeneralModel("tb_pelaku_usaha");
		$this->role_model = new GeneralModel("tb_role");
		$this->balai_model = new GeneralModel("tb_balai");
		$this->balai_detail_model = new GeneralModel("tb_balai_detail");
		$this->provinsi_model = new GeneralModel("tb_provinsi");
		$this->kab_kota_model = new GeneralModel("tb_kota");

		$this->userlog = $this->session->userdata('userData');
		$this->load->library('email');
	}

	public function index()
	{

		$data = [
			'title' => 'User',
			'breadcrumb' => breadcrumb('User', 'backend/user')
		];

		$limit = isset($this->input_data['limit'])?$this->input_data['limit']:10;
		$page = isset($this->input_data['page'])?$this->input_data['page']:1;
		$start = isset($this->input_data['page'])?(($page-1)*$limit):0;

		$q = isset($this->input_data['q'])?$this->input_data['q']:"";
		$status = $data['status'] = isset($this->input_data['status'])?$this->input_data['status']:"";
		$id_prov = isset($this->input_data['id_prov'])?$this->input_data['id_prov']:"";
		$id_kota = isset($this->input_data['id_kota'])?$this->input_data['id_kota']:"";
		$id_role = isset($this->input_data['id_role'])?$this->input_data['id_role']:"";

		$query = $this->user_model->source();
		$query->select('tb_user.*, tb_role.role as role');
		$query->join('tb_role','tb_role.id_role=tb_user.id_role');
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
				$query->or_like('tb_user.email',$q);
				$query->or_like('tb_user.no_telp',$q);
				$query->or_like('tb_user.nama',$q);
				$query->or_like('tb_user.username',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if($id_role!=""){
			$query->where('tb_user.id_role',$id_role);
		}
		if($status!=""){
			if($status=='Active'){
				$status = '1';
			}else if($status=='Inactive'){
				$status = '0';
			}
			$query->where('tb_user.is_active',$status);
		}
		$total_data = $query->count_all_results();

		$query = $this->user_model->source();
		$query->select('tb_user.*, tb_role.role as role');
		$query->join('tb_role','tb_role.id_role=tb_user.id_role');
		if($q!=""){
			$query->group_start();
				$query->like('tb_user.nib',$q);
				$query->or_like('tb_user.email',$q);
				$query->or_like('tb_user.no_telp',$q);
				$query->or_like('tb_user.nama',$q);
				$query->or_like('tb_user.username',$q);
			$query->group_end();
		}
		if($id_prov!=""){
			$query->where('id_prov',$id_prov);
		}
		if($id_kota!=""){
			$query->where('id_kota',$id_kota);
		}
		if($id_role!=""){
			$query->where('tb_user.id_role',$id_role);
		}
		if($status!=""){
			if($status=='Active'){
				$status = '1';
			}else if($status=='Inactive'){
				$status = '0';
			}
			$query->where('tb_user.is_active',$status);
		}
		$query->limit($limit,$start);
		$query->order_by('created_at','DESC');
		$data['datas'] = $query->get()->result();

		$data['total_data'] = $total_data;
		$data['limit'] = $limit;
		$data['start'] = $start;
		$data['pagination'] = $this->paging_page('user',$limit,$total_data);
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$query = $this->role_model->source();
		// $query->where_in('id_role',array(1,3,4,5,8,10));
		$data['role'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/user/list', $data);

	}

	public function add()
	{
		$data = array();

		$data = [
			'title' => 'Form edit user',
			'breadcrumb' => breadcrumb('Form User', 'backend/user'),
		];

		$query = $this->role_model->source();
		// $query->where_in('id_role',array(1,2,3,4,5,8));
		$data['user_role'] = $query->get()->result();

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();
		
		$this->template->load('template/backend', 'backend/user/form', $data);

	}

	public function save()
	{

		$param_data = $this->input_data;

		$query = $this->user_model->source();
		$query->where('email',$param_data['email']);
		$query->or_where('username',$param_data['username']);
		$user = $query->get()->row();
		if(isset($user->id)){

			$this->session->set_flashdata("error", "Email sudah digunakan, silahakan gunakan email lain");
			redirect("user/add");

		}else{

			if($param_data['password']==""){

				$this->session->set_flashdata('error', 'Password tidak boleh kosong');
				redirect('user/add');

			}else if(strlen($param_data['password'])<8){
		   
		    	$this->session->set_flashdata('error', 'Password minimal 8 karakter');
				redirect('user/add');

	    	}else if($param_data['password']!=$param_data['re_password']){

		    	$this->session->set_flashdata('error', 'Password & ulangi password tidak sama');
				redirect('user/add');

	    	}else if(!preg_match('@[A-Z]@', $param_data['password'])){
	 
		    	$this->session->set_flashdata('error', 'Password minimal mengandung satu huruf besar');
				redirect('user/add');

	    	}else if(!preg_match('@[0-9]@', $param_data['password'])){

		    	$this->session->set_flashdata('error', 'Password minimal mengandung satu angka');
				redirect('user/add');

	    	}else if (!preg_match('/[\'\/~`\!@#\$%\^&\*\(\)_\-\+=\{\}\[\]\|;:"\<\>,\.\?\\\]/', $param_data['password'])){

		    	$this->session->set_flashdata('error', 'Password minimal mengandung satu spesial karakter');
				redirect('user/add');

			}else if (!preg_match('/[\'\/~`\!@#\$%\^&\*\(\)_\-\+=\{\}\[\]\|;:"\<\>,\.\?\\\]/', $param_data['password'])){
		    	$this->session->set_flashdata('error', 'Password minimal mengandung satu spesial karakter');
				redirect('user/add');
			}

			if(!empty($param_data['id_balai'])){

				$balai = $this->balai_model->find($param_data['id_balai']);
				$param_data['id_prov'] = isset($balai->id_prov)?$balai->id_prov:NULL;
				
				$param_data['id_kota'] = NULL;

			}else{

				$param_data['id_balai'] = NULL;

			}


			$param_data['password'] = md5($param_data['password']);
			$param_data['status'] = 'ACTIVE';
			$this->user_model->insert($param_data);

			$this->session->set_flashdata("success", "Data berhasil disimpan");
			redirect("user");

		}

	}

	public function get($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'Form edit user',
			'breadcrumb' => breadcrumb('Form Edit Password', 'backend/user'),
		];

		$query = $this->role_model->source();
		// $query->where_in('id_role',array(1,2,3,4,5,8));
		$data['user_role'] = $query->get()->result();
		
		$query = $this->provinsi_model->source();
		$data['provinsi'] = $query->get()->result();

		$data['data'] = $this->user_model->find($id,'id_user');

		$query = $this->balai_model->source();
		$data['balai'] = $query->get()->result();

		$this->template->load('template/backend', 'backend/user/form-edit', $data);

	}

	public function detail($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'View user',
			'breadcrumb' => breadcrumb('View user', 'backend/user'),
		];

		$user = $this->user_model->find($id,'id_user');

		$role = $this->role_model->find($user->id_role,'id_role');
		$user->role_name = isset($role->role)?$role->role:'';

		$kota = $this->kab_kota_model->find($user->id_kota,'id_kota');
		$user->nama_kota = isset($kota->nama_kota)?$kota->nama_kota:'';

		$prov = $this->provinsi_model->find($user->id_prov,'id_prov');
		$user->nama_provinsi = isset($prov->nama_prov)?$prov->nama_prov:'';

		$balai = $this->balai_model->find($user->id_balai);
		$user->nama_balai = isset($balai->name)?$balai->name:'';

		$query = $this->balai_detail_model->source();
		$query->where('id_balai',$user->id_balai);
		$user->balai_detail = $query->get()->result();
		
		$data['data'] = $user;

		$this->template->load('template/backend', 'backend/user/detail', $data);

	}

	public function update($id)
	{

		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$param_data = $this->input_data;

		if(!empty($param_data['id_balai'])){

			$balai = $this->balai_model->find($param_data['id_balai']);
			$param_data['id_prov'] = isset($balai->id_prov)?$balai->id_prov:NULL;
			$param_data['id_kota'] = NULL;

		}else{

			$param_data['id_balai'] = NULL;

		}

		$this->user_model->update($param_data,$id,'id_user');

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect('user');

	}

	public function get_data($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$data = [
			'title' => 'User',
			'breadcrumb' => breadcrumb('Form Ubah Password', 'backend/user'),
		];

		$data['data'] = $this->user_model->find($id,'id_user');
		
		$this->template->load('template/backend', 'backend/user/form-change-password', $data);


	}

	public function change_password($id_encrypt)
	{

		$id_encrypt = strip_tags($id_encrypt);
		$id = encrypt_decrypt('decrypt', $id_encrypt);
		$param_data = $this->input_data;
		
		if($param_data['password']==""){

			$this->session->set_flashdata('error', 'Password tidak boleh kosong');
			redirect('user/ubah-password/'.$id_encrypt);

		}else if(strlen($param_data['password'])<8){
	   
	    	$this->session->set_flashdata('error', 'Password minimal 8 karakter');
			redirect('user/ubah-password/'.$id_encrypt);

    	}else if($param_data['password']!=$param_data['re_password']){

	    	$this->session->set_flashdata('error', 'Password & ulangi password tidak sama');
			redirect('user/ubah-password/'.$id_encrypt);

    	}else if(!preg_match('@[A-Z]@', $param_data['password'])){
 
	    	$this->session->set_flashdata('error', 'Password minimal mengandung satu huruf besar');
			redirect('user/ubah-password/'.$id_encrypt);

    	}else if(!preg_match('@[0-9]@', $param_data['password'])){

	    	$this->session->set_flashdata('error', 'Password minimal mengandung satu angka');
			redirect('user/ubah-password/'.$id_encrypt);

    	}else if (!preg_match('/[\'\/~`\!@#\$%\^&\*\(\)_\-\+=\{\}\[\]\|;:"\<\>,\.\?\\\]/', $param_data['password'])){

	    	$this->session->set_flashdata('error', 'Password minimal mengandung satu spesial karakter');
			redirect('user/ubah-password/'.$id_encrypt);

		}else if (!preg_match('/[\'\/~`\!@#\$%\^&\*\(\)_\-\+=\{\}\[\]\|;:"\<\>,\.\?\\\]/', $param_data['password'])){
	    	$this->session->set_flashdata('error', 'Password minimal mengandung satu spesial karakter');
			redirect('user/ubah-password/'.$id_encrypt);
		}

		$param_data['password'] = md5($param_data['password']);
		$this->user_model->update($param_data,$id,'id_user');

		$this->session->set_flashdata("success", "Password di berhasil Update");
		redirect('user');

	}

	public function delete($id){
		
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$this->user_model->delete($id,'id_user');

		$this->session->set_flashdata("success", "Data berhasil dihapus");
		redirect("user");

	}

	public function toggle_status($id)
	{
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$user = $this->user_model->find($id,'id_user');
		if ($user == null) {
			$this->session->set_flashdata("error", "Data pengguna tidak ditemukan");
			redirect("backend/user");
		}

		$payload["is_active"] = $user->is_active == '1' ? '0' : '1';
		$this->user_model->update($payload,$id,'id_user');

		$this->session->set_flashdata("success", "Data berhasil Update");
		redirect("backend/user");
	}

	public function resend_verif_email($id)
	{
		if ($this->input->is_ajax_request()) {
            $id = strip_tags($id);
			$id = encrypt_decrypt('decrypt', $id);

			$user = $this->user_model->find($id,'id_user');

			$activation_url = base_url('aktivasi/'.encrypt_decrypt("encrypt", $id));
			$this->email->from('sppirtbpom2022@gmail.com', 'SPPIRT');
			$this->email->to($user->email);

			$this->email->subject('Verifikasi Akun SPPIRT');
			$this->email->message($this->load->view('backend/auth/email/verifikasi.tpl.php', ["nama_pelaku_usaha" => $user->nama_pelaku_usaha, "activation_url" => $activation_url], true));

			$response["success"] = true;
			$response["message"] = "Email verifikasi terkirim";
			
			if (!$this->email->send(FALSE)) {
				$payload["is_verif_sent"] = 0;

				$response["success"] = false;
				$response["message"] = "Email verifikasi gagal terkirim";
			} else {
				$payload["is_verif_sent"] = 1;
			}

			$this->user_model->update($payload,$id,'id_user');

			echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
	}
	

	public function action_ubah_password(){

		if($this->input_data['password']=="" || $this->input_data['password']==" " || $this->input_data['re_password']=="" || $this->input_data['re_password']==" "){

			$this->session->set_flashdata("error", "Password dan ketik ulang password tidak boleh kosong");
			redirect("ubah-password");

		}else if(strlen($this->input_data['password'])<6){

			$this->session->set_flashdata("error", "Password harus lebih dari 6 karakter");
			redirect("ubah-password");

		}else if($this->input_data['password']!=$this->input_data['re_password']){

			$this->session->set_flashdata("error", "Password dan ketik ulang password tidak sama");
			redirect("ubah-password");

		}else{

			$data_user = array('password'=>md5($this->input_data['password']));
			$this->user_model->update($data_user,$this->userlog['id']);

			$this->session->set_flashdata("success", "Password berhasil diubah");
			redirect("ubah-password");

		} 

		
	}

	public function upload_picture(){

		$crop_data = json_decode(stripslashes($this->input_data['avatar-data']));

		$file = $_FILES['file'];
		$name = 'users_'.$this->userlog['id'].'_'.date('YmdHis').'.jpg';

		$uploadPath = APPPATH . '../assets/images/users/original/'.$name;
		$result = move_uploaded_file($file['tmp_name'], $uploadPath);

		$result_crop = $this->crop($uploadPath,$name,$crop_data);
		if($result_crop['status']=='success'){

			$path = APPPATH . '../assets/images/users/standar/'.$name;
			$result_resize = $this->resize($path,$name,600);
			if($result_resize['status']=='success'){
	
	   			$response['status'] = "success";
	            $response['msg'] = 'SUCCESS: to upload';

		    }

		    $path = APPPATH . '../assets/images/users/thumbs/'.$name;
			$result_resize = $this->resize($path,$name,300);
			if($result_resize['status']=='success'){
	
	   			$response['status'] = "success";
	            $response['msg'] = 'SUCCESS: to upload';
	            $response['thumbPath'] = base_url().'assets/images/users/thumbs/'.$name;

		    }

		    unlink($result_crop['thumbPath']);
		        
		}else{

			$response['status'] = "error";
	        $response['msg'] = 'FAILED: to upload ';

		}

		echo json_encode($response);


	}


	private function crop($source,$name,$crop_data){

		$config['image_library'] = 'gd2';
        $config['source_image'] = $source;
        $config['new_image'] = APPPATH . '../assets/images/users/'.$name;
        $config['x_axis'] = round($crop_data->x,0);
        $config['y_axis'] = round($crop_data->y,0);
        $config['maintain_ratio'] = FALSE;
        $config['width'] = round($crop_data->width,0);
        $config['height'] = round($crop_data->height,0);

        $this->image_lib->initialize($config);
		if (!$this->image_lib->crop()){

		    $response['status'] = "error";
            $response['msg'] = 'FAILED: to crop ' . $this->image_lib->display_errors();

		}else{

			$response['status'] = "success";
            $response['msg'] = 'SUCCESS: to crop';
            $response['thumbPath'] = $config['new_image'];

		}

		return $response;

	}

	private function resize($path,$name,$width){

		$config['image_library'] = 'gd2';
		$config['source_image'] = APPPATH . '../assets/images/users/'.$name;
		$config['new_image'] = $path;
		$config['maintain_ratio'] = TRUE;
		$config['width']         = round($width,0);

		$this->image_lib->clear();
		$this->image_lib->initialize($config);

		if (!$this->image_lib->resize()){
            $response['status'] = "error";
            $response['msg'] = 'FAILED: to resize ';
        }else{
			$response['status'] = "success";
            $response['msg'] = 'SUCCESS: to resize';
            $response['thumbPath'] = $config['new_image'];
		}

		return $response;

	}

	public function load_jenis_perseroan($id)
	{
		$id = strip_tags($id);
		$id = encrypt_decrypt('decrypt', $id);

		$user = $this->user_model->find($id,'id_user');
		$param = array(
			"INQUERYNIB" => array(
				"nib" => $user->nib
			)
		);
		$result = curl_api_oss($param);
		if (isset($result['data']) && $result['data']->respon->kode == 200) {
			$data_nib = $result['data']->respon->dataNIB;
			$param_data = [
				"jenis_perseroan" => $data_nib->jenis_perseroan
			];

			$this->pelaku_usaha_model->update($param_data,$user->nib,'nib');
			$this->session->set_flashdata("success", "Data berhasil Update");
			redirect('user');

			exit;
		}
		
		$this->session->set_flashdata("error", "Data gagal Update");
		redirect('user');
	}

}
