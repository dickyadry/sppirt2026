<?php
defined('BASEPATH') or exit('No direct script access allowed');


class AuthByTokenController extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('jwt');

		if($_POST){
            $this->input_data = $this->input->post();
        }   
        else if($_GET){
            $this->input_data = $this->input->get();
        } else {
            $this->input_data = json_decode(file_get_contents("php://input"), true);
        }

        $this->user_model = new GeneralModel("tb_user");
		$this->user_role_model = new GeneralModel("tb_role");


	}

	public function check_token($legacyAuthCode = '')
	{
		$legacyAuthCode = trim((string) $legacyAuthCode);

		if ($legacyAuthCode === '') {
			$this->session->set_flashdata('error', 'Legacy Auth Code tidak valid atau telah kedaluwarsa.');
			redirect(base_url('login'));
			return;
		}

		$query = $this->user_model->source();
		$query->where('legacy_auth_code', $legacyAuthCode);
		$query->where('is_active', '1');
		$user = $query->get()->row();

		if (!isset($user->id_user) || empty($user->legacy_auth_code_expiry) || strtotime($user->legacy_auth_code_expiry) < time()) {
			$this->session->set_flashdata('error','Legacy Auth Code tidak valid atau telah kedaluwarsa.');
			redirect(base_url('login'));
			return;
		}

		if (!isset($user->needs_password_change) || $user->needs_password_change ) {
			$change_password = true;
		} elseif ($this->check_password_change_due($user->last_password_change)) {
			$change_password = true;
		} else {
			$change_password = false;
		}

		$user_role = $this->user_role_model->find($user->id_role, 'id_role');

		$userData = array(
			'id'                    => $user->id_user,
			'nib'                   => $user->nib,
			'nama'                  => $user->nama,
			'email'                 => $user->email,
			'phone'                 => $user->no_telp,
			'id_prov'               => $user->id_prov,
			'id_kota'               => $user->id_kota,
			'id_kecamatan'          => $user->id_kecamatan,
			'id_desa'               => $user->id_desa,
			'id_role'               => $user->id_role,
			'picture'               => isset($user->picture) ? $user->picture : '',
			'id_penyelenggara_pkp'  => isset($user->id_penyelenggara_pkp) ? $user->id_penyelenggara_pkp : '',
			'role'                  => isset($user_role->role) ? $user_role->role : '',
			'token'                 => encrypt_decrypt('encrypt',$_SERVER['HTTP_USER_AGENT'] . $this->input->ip_address()),
		);

		$this->user_model->update(
			array(
				'legacy_auth_code'        => null,
				'legacy_auth_code_expiry' => null,
				'last_login' => date('Y-m-d H:i:s'),
			),
			$user->id_user,
			'id_user'
		);

		$this->session->set_userdata('userData', $userData);

		if ($user->id_role == 3 || $user->id_role == 5) {
			redirect('backend/penyelenggara-pkp-all');
			return;
		}

		if ($change_password) {
			$this->session->set_flashdata(
				'warning',
				'Anda belum melakukan penggantian password 3 bulan terakhir ini. Demi keamanan, mohon segera mengganti password lama anda!'
			);

			redirect('account?tab=ubah-password');
			return;
		}

		redirect('dashboard_landing');
	}

	private function check_password_change_due($last_change_date)
	{
		$last_change = new DateTime($last_change_date);
		$current_date = new DateTime();
		$interval = $last_change->diff($current_date);
		return $interval->m >= 3; // Ganti rentang sesuai dengan jumlah bulan yang diinginkan
	}

}