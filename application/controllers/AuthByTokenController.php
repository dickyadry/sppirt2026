<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AuthByTokenController extends CI_Controller
{
    protected $input_data;
    protected $user_model;
    protected $user_role_model;

    public function __construct()
    {
        parent::__construct();

        $this->load->helper('jwt');

        if ($this->input->method(TRUE) === 'POST') {
            $this->input_data = $this->input->post();
        } elseif ($this->input->method(TRUE) === 'GET') {
            $this->input_data = $this->input->get();
        } else {
            $this->input_data = json_decode(file_get_contents('php://input'), true);
        }

        if (!is_array($this->input_data)) {
            $this->input_data = [];
        }

        $this->user_model = new GeneralModel('tb_user');
        $this->user_role_model = new GeneralModel('tb_role');
    }

    public function check_token($legacyAuthCode = '')
    {
        $legacyAuthCode = $this->safe_legacy_auth_code($legacyAuthCode);

        if ($legacyAuthCode === false) {
            return $this->redirect_login();
        }

        $query = $this->user_model->source();
        $query->where('legacy_auth_code', $legacyAuthCode);
        $query->where('is_active', '1');

        $user = $query->get()->row();

        if (
            !$user ||
            empty($user->id_user) ||
            empty($user->legacy_auth_code_expiry) ||
            strtotime($user->legacy_auth_code_expiry) === false ||
            strtotime($user->legacy_auth_code_expiry) < time()
        ) {
            return $this->redirect_login();
        }

        $change_password = true;

        if (
            isset($user->needs_password_change) &&
            !$user->needs_password_change &&
            !$this->check_password_change_due($user->last_password_change ?? null)
        ) {
            $change_password = false;
        }

        $user_role = $this->user_role_model->find($user->id_role, 'id_role');

        $user_agent = $this->input->user_agent() ?: 'unknown';

        $userData = [
            'id' => $user->id_user,
            'nib' => $user->nib,
            'nama' => $user->nama,
            'email' => $user->email,
            'phone' => $user->no_telp,
            'id_prov' => $user->id_prov,
            'id_kota' => $user->id_kota,
            'id_kecamatan' => $user->id_kecamatan,
            'id_desa' => $user->id_desa,
            'id_role' => $user->id_role,
            'picture' => $user->picture ?? '',
            'id_penyelenggara_pkp' => $user->id_penyelenggara_pkp ?? '',
            'role' => $user_role->role ?? '',
            'token' => encrypt_decrypt(
                'encrypt',
                $user_agent . $this->input->ip_address()
            )
        ];

        $updated = $this->user_model->update(
            [
                'legacy_auth_code' => null,
                'legacy_auth_code_expiry' => null,
                'last_login' => date('Y-m-d H:i:s')
            ],
            $user->id_user,
            'id_user'
        );

        if ($updated === false) {
            log_message(
                'error',
                'Failed to update legacy auth code for user ID: ' . $user->id_user
            );

            $this->session->set_flashdata(
                'error',
                'Terjadi kesalahan. Silakan coba kembali.'
            );

            redirect(base_url('login'));
            return;
        }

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

    private function safe_legacy_auth_code($token)
    {
        if (!is_string($token)) {
            return false;
        }

        $token = trim($token);

        if ($token === '' || strlen($token) > 512) {
            return false;
        }

        if (!preg_match('/\A[A-Za-z0-9._~-]+\z/', $token)) {
            return false;
        }

        return $token;
    }

    private function redirect_login()
    {
        $this->session->set_flashdata(
            'error',
            'Legacy Auth Code tidak valid atau telah kedaluwarsa.'
        );

        redirect(base_url('login'));
        return;
    }

    private function check_password_change_due($last_change_date)
    {
        if (empty($last_change_date)) {
            return true;
        }

        try {
            $last_change = new DateTime($last_change_date);
            $current_date = new DateTime();

            return $last_change->modify('+3 months') <= $current_date;
        } catch (Exception $e) {
            return true;
        }
    }
}
