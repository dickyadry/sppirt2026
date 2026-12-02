<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KomposisiController extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->userlog = $this->session->userdata('userData');
    }

    public function index()
    {
        $data = [
            'title' => 'Komposisi',
            'id_role' => $this->userlog['id_role'],
            'breadcrumb' => breadcrumb('Komposisi', 'backend/komposisi')
        ];

        $nama_komposisi = isset($this->input_data['nama_komposisi']) ? trim($this->input_data['nama_komposisi']) : '';
        $status = isset($this->input_data['status']) ? $this->input_data['status'] : '';
        $is_dilarang = isset($this->input_data['is_dilarang']) ? $this->input_data['is_dilarang'] : '';

        $limit = isset($this->input_data['limit']) ? max(1, (int) $this->input_data['limit']) : 10;
        $page = isset($this->input_data['page']) ? max(1, (int) $this->input_data['page']) : 1;
        $start = ($page - 1) * $limit;

        // Query total data
        $this->db->from('tb_komposisi');
        $this->db->where('deleted_at IS NULL', null, false);

        if ($nama_komposisi !== '') $this->db->like('nama_komposisi', $nama_komposisi);
        if ($status !== '') $this->db->where('status', $status);
        if ($is_dilarang !== '') $this->db->where('is_dilarang', $is_dilarang);

        $total_data = $this->db->count_all_results();

        // Query data
        $this->db->from('tb_komposisi');
        $this->db->where('deleted_at IS NULL', null, false);

        if ($nama_komposisi !== '') $this->db->like('nama_komposisi', $nama_komposisi);
        if ($status !== '') $this->db->where('status', $status);
        if ($is_dilarang !== '') $this->db->where('is_dilarang', $is_dilarang);

        $this->db->order_by('nama_komposisi', 'ASC');
        $this->db->limit($limit, $start);

        $data['datas'] = $this->db->get()->result();

        $data['nama_komposisi'] = $nama_komposisi;
        $data['status'] = $status;
        $data['is_dilarang'] = $is_dilarang;
        $data['total_data'] = $total_data;
        $data['limit'] = $limit;
        $data['start'] = $start;
        $data['pagination'] = $this->paging_page('backend/komposisi', $limit, $total_data);

        $this->template->load('template/backend', 'backend/komposisi/list', $data);
    }

    public function add()
    {
        $data = [
            'title' => 'Tambah Komposisi',
            'breadcrumb' => breadcrumb('Form Komposisi', 'backend/komposisi')
        ];

        $this->template->load('template/backend', 'backend/komposisi/form', $data);
    }

    private function komposisiPayload()
    {
        return [
            'nama_komposisi' => isset($this->input_data['nama_komposisi']) ? trim($this->input_data['nama_komposisi']) : '',
            'status' => isset($this->input_data['status']) ? $this->input_data['status'] : '1',
            'is_dilarang' => isset($this->input_data['is_dilarang']) ? $this->input_data['is_dilarang'] : '0',
            'keterangan' => isset($this->input_data['keterangan']) ? $this->input_data['keterangan'] : null
        ];
    }

    private function validateKomposisi($payload)
    {
        if ($payload['nama_komposisi'] === '') return 'Nama komposisi wajib diisi.';
        if (strlen($payload['nama_komposisi']) > 255) return 'Nama komposisi maksimal 255 karakter.';
        if (!in_array((string) $payload['status'], ['0', '1'], true)) return 'Status tidak valid.';
        if (!in_array((string) $payload['is_dilarang'], ['0', '1'], true)) return 'Komposisi dilarang tidak valid.';

        return true;
    }

    public function save()
    {
        $param_data = $this->komposisiPayload();
        $validation = $this->validateKomposisi($param_data);

        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect('backend/komposisi/add');
            return;
        }

        $param_data['created_at'] = date('Y-m-d H:i:s');

        $this->db->insert('tb_komposisi', $param_data);

        if ($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('success', 'Data komposisi berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Data komposisi gagal disimpan.');
        }

        redirect('backend/komposisi');
    }

    public function get($id)
    {
        $id = encrypt_decrypt('decrypt', strip_tags($id));

        if (!is_numeric($id)) show_404();

        $data = [
            'title' => 'Edit Komposisi',
            'breadcrumb' => breadcrumb('Form Komposisi', 'backend/komposisi')
        ];

        $data['data'] = $this->db->where('id_komposisi', $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('tb_komposisi')
            ->row();

        if (!$data['data']) show_404();

        $this->template->load('template/backend', 'backend/komposisi/form', $data);
    }

    public function update($id)
    {
        $id = encrypt_decrypt('decrypt', strip_tags($id));

        if (!is_numeric($id)) show_404();

        $exists = $this->db->where('id_komposisi', $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('tb_komposisi')
            ->row();

        if (!$exists) show_404();

        $param_data = $this->komposisiPayload();
        $validation = $this->validateKomposisi($param_data);

        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect('backend/komposisi/edit/' . encrypt_decrypt('encrypt', $id));
            return;
        }

        $this->db->where('id_komposisi', $id)
            ->where('deleted_at IS NULL', null, false)
            ->update('tb_komposisi', $param_data);

        if ($this->db->error()['code'] == 0) {
            $this->session->set_flashdata('success', 'Data komposisi berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Data komposisi gagal diperbarui.');
        }

        redirect('backend/komposisi');
    }

    public function detail($id)
    {
        $id = encrypt_decrypt('decrypt', strip_tags($id));

        if (!is_numeric($id)) show_404();

        $data = [
            'title' => 'Detail Komposisi',
            'breadcrumb' => breadcrumb('Detail Komposisi', 'backend/komposisi')
        ];

        $data['data'] = $this->db->where('id_komposisi', $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('tb_komposisi')
            ->row();

        if (!$data['data']) show_404();

        $this->template->load('template/backend', 'backend/komposisi/detail', $data);
    }

    public function delete($id)
    {
        $id = encrypt_decrypt('decrypt', strip_tags($id));

        if (!is_numeric($id)) show_404();

        $exists = $this->db->where('id_komposisi', $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('tb_komposisi')
            ->row();

        if (!$exists) show_404();

        $this->db->where('id_komposisi', $id)
            ->update('tb_komposisi', ['deleted_at' => date('Y-m-d H:i:s')]);

        if ($this->db->error()['code'] == 0) {
            $this->session->set_flashdata('success', 'Data komposisi berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Data komposisi gagal dihapus.');
        }

        redirect('backend/komposisi');
    }


	public function updateToggle()
	{
		$id = encrypt_decrypt('decrypt', $this->input->post('id'));
		$field = $this->input->post('field');
		$value = $this->input->post('value');

		$response = ['status' => false, 'message' => 'Permintaan tidak valid.'];

		if (!is_numeric($id) || !in_array($field, ['status', 'is_dilarang'], true) || !in_array((string) $value, ['0', '1'], true)) {
			return $this->jsonResponse($response, 400);
		}

		$exists = $this->db->where('id_komposisi', $id)
			->where('deleted_at IS NULL', null, false)
			->get('tb_komposisi')
			->row();

		if (!$exists) {
			$response['message'] = 'Data komposisi tidak ditemukan.';
			return $this->jsonResponse($response, 404);
		}

		$this->db->where('id_komposisi', $id)
			->where('deleted_at IS NULL', null, false)
			->update('tb_komposisi', [$field => (int) $value]);

		if ($this->db->error()['code'] !== 0) {
			$response['message'] = 'Gagal memperbarui data komposisi.';
			return $this->jsonResponse($response, 500);
		}

		$response = [
			'status' => true,
			'message' => 'Data berhasil diperbarui.',
			'field' => $field,
			'value' => (int) $value
		];

		return $this->jsonResponse($response);
	}

	private function jsonResponse($response, $httpCode = 200)
	{
		$response['csrfHash'] = $this->security->get_csrf_hash();

		return $this->output
			->set_status_header($httpCode)
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}

}
