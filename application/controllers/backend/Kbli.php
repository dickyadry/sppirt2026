<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kbli extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('Kbli_Model');
    }
    var $column_order = [null, 'kode','jenis', 'created_at'];
    var $column_search = ['kode', 'jenis', 'created_at'];
    var $order = ['id_kbli' => 'ASC'];
    public function index()
    {
        $data = [
            'title' => 'Klasifikasi Baku Lapangan Usaha Indonesia',
            'breadcrumb' => breadcrumb('Klasifikasi Baku Lapangan Usaha Indonesia', 'backend/kbli')
        ];
        $this->template->load('template/backend', 'backend/kbli', $data);
    }
    function getDataKbli()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_kbli',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $list_kbli = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_kbli as $kbli) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $kbli->kode;
                $row[] = $kbli->jenis;
                $row[] = date('d-m-Y H-i-s', strtotime($kbli->created_at));
                $row[] = $kbli->updated_at ? date('d-m-Y H-i-s', strtotime($kbli->updated_at)) : "-";
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $kbli->id_kbli . '" onclick="ButtonEdit(' . $kbli->id_kbli . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $kbli->id_kbli . '" onclick="ButtonDelete(' . $kbli->id_kbli . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
                </div>	
                ';
                $data[] = $row;
            }
            $output = [
                'draw' => @$_POST['draw'],
                'recordsTotal' => $this->Datatable_Model->countAll($query),
                'recordsFiltered' => $this->Datatable_Model->countFilters($query, $this->column_order, $this->column_search, $this->order),
                'data' => $data,
            ];
            echo json_encode($output);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function getDataById($id_kbli)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->Kbli_Model->getDataById($id_kbli)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('kode', 'Kode KBLI', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('jenis', 'Jenis KBLI', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('deskripsi', 'Deskripsi KBLI', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('nama_jenis_pangan', 'Nama Jenis Pangan', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('status', 'Status', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahkbli()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $kode = $this->input->post('kode', TRUE);
                $jenis = $this->input->post('jenis', TRUE);
                $deskripsi = $this->input->post('deskripsi', TRUE);
                $nama_jenis_pangan = $this->input->post('nama_jenis_pangan', TRUE);
                $keterangan = $this->input->post('keterangan', TRUE);
                $status = $this->input->post('status', TRUE);

                $data = compact("kode", "jenis", "deskripsi", "nama_jenis_pangan", "keterangan", "status");
                $this->Kbli_Model->insert($data);
                $response = [
                    'status' => true,
                    'alert' => "Ditambahkan"
                ];
            } else {
                $response['error'] = getErrorValidation();
                $response['status'] = false;
                $response['alert'] = 'Ditambahkan';
            }
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function ubahkbli()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_kbli = $this->input->post('id_kbli', TRUE);
                $kode = $this->input->post('kode', TRUE);
                $jenis = $this->input->post('jenis', TRUE);
                $deskripsi = $this->input->post('deskripsi', TRUE);
                $nama_jenis_pangan = $this->input->post('nama_jenis_pangan', TRUE);
                $keterangan = $this->input->post('keterangan', TRUE);
                $status = $this->input->post('status', TRUE);

                $data = compact("kode", "jenis", "deskripsi", "nama_jenis_pangan", "keterangan", "status");
                $this->Kbli_Model->update($id_kbli, $data);
                $response = [
                    'status' => true,
                    'alert' => "Diperbarui"
                ];
            } else {
                $response['error'] = getErrorValidation();
                $response['status'] = false;
                $response['alert'] = 'Diperbarui';
            }
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    function delete($id_kbli)
    {
        if ($this->input->is_ajax_request()) {
            $this->Kbli_Model->delete($id_kbli);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
