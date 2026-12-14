<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class General extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getKabkota($id_prov)
    {
        if (!$this->check_ajax()) return;
        $id_prov = $this->safe_id($id_prov);
        if ($id_prov === false) {
            return $this->json_response([
                'status' => 400,
                'success' => false,
                'message' => 'ID provinsi tidak valid.'
            ], 400);
        }

        $data = $this->db
            ->select('*')
            ->from('tb_kota')
            ->where('id_prov', $id_prov)
            ->order_by('nama_kota', 'ASC')
            ->get()
            ->result_array();

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

    public function getKecamatan($id_kota)
    {
        if (!$this->check_ajax()) return;
        $id_kota = $this->safe_id($id_kota);
        if ($id_kota === false) {
            return $this->json_response([
                'status' => 400,
                'success' => false,
                'message' => 'ID kota tidak valid.'
            ], 400);
        }

        $data = $this->db
            ->select('*')
            ->from('tb_kecamatan')
            ->where('id_kota', $id_kota)
            ->order_by('nama_kecamatan', 'ASC')
            ->get()
            ->result_array();

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

    public function getDesa($id_kecamatan)
    {
        if (!$this->check_ajax()) return;
        $id_kecamatan = $this->safe_id($id_kecamatan);
        if ($id_kecamatan === false) {
            return $this->json_response([
                'status' => 400,
                'success' => false,
                'message' => 'ID kecamatan tidak valid.'
            ], 400);
        }

        $data = $this->db
            ->select('*')
            ->from('tb_desa')
            ->where('id_kecamatan', $id_kecamatan)
            ->order_by('nama_desa', 'ASC')
            ->get()
            ->result_array();

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

    public function getProvinsi($id_prov = null)
    {
        if (!$this->check_ajax()) return;
        if ($id_prov !== null && $id_prov !== '') {
            $id_prov = $this->safe_id($id_prov);
            if ($id_prov === false) {
                return $this->json_response([
                    'status' => 400,
                    'success' => false,
                    'message' => 'ID provinsi tidak valid.'
                ], 400);
            }
            $data = $this->db
                ->get_where('tb_provinsi', ['id_prov' => $id_prov])
                ->row_array();
        } else {
            $data = $this->db
                ->get('tb_provinsi')
                ->result_array();
        }

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

    public function getJenisPangan($id)
    {
        if (!$this->check_ajax()) return;
        $id = $this->safe_id($id);
        if ($id === false) {
            return $this->json_response([
                'status' => 400,
                'success' => false,
                'message' => 'ID kategori jenis pangan tidak valid.'
            ], 400);
        }

        $data = $this->db
            ->get_where('tb_jenis_pangan', [
                'id_kategori_jenis_pangan' => $id,
                'deleted_at' => null
            ])
            ->result_array();

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

    public function getBtp($id_kategori)
    {
        if (!$this->check_ajax()) return;
        $id_kategori = $this->safe_id($id_kategori);
        if ($id_kategori === false) {
            return $this->json_response([
                'status' => 400,
                'success' => false,
                'message' => 'ID kategori BTP tidak valid.'
            ], 400);
        }

        $data = $this->db
            ->get_where('tb_btp', [
                'id_kategori_btp' => $id_kategori,
                'deleted_at' => null
            ])
            ->result_array();

        return $this->json_response([
            'status' => 200,
            'success' => true,
            'data' => $data
        ]);
    }

	private function safe_id($value)
    {
        if (!is_scalar($value) || is_bool($value)) return false;
        $value = filter_var($value, FILTER_VALIDATE_INT);
        if ($value === false || $value <= 0) return false;
        return $value;
    }

    private function json_response($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE));
    }

    private function check_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            show_error('Access denied', 403);
            return false;
        }
        return true;
    }
	
}
