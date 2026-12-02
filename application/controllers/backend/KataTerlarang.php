<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KataTerlarang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('KataTerlarang_Model');
    }
    var $column_order = [null, 'kata', 'created_at'];
    var $column_search = ['kata', 'created_at'];
    var $order = ['id_kata_terlarang' => 'ASC'];
    public function index()
    {
        $data = [
            'title' => 'Kata Terlarang',
            'breadcrumb' => breadcrumb('Kata Terlarang', 'backend/kata-terlarang')
        ];
        $this->template->load('template/backend', 'backend/kata-terlarang', $data);
    }
    function getDataKataTerlarang()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_kata_terlarang',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $list_kata_terlarang = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_kata_terlarang as $kata_terlarang) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $kata_terlarang->posisi === "ALL" ? "Nama Produk Pangan & Komposisi" : ($kata_terlarang->posisi === "komposisi" ? "Komposisi" : "Nama Produk Pangan");
                $row[] = $kata_terlarang->kata;
                $row[] = date('d-m-Y H-i-s', strtotime($kata_terlarang->created_at));
                $row[] = $kata_terlarang->updated_at ? date('d-m-Y H-i-s', strtotime($kata_terlarang->updated_at)) : "-";
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $kata_terlarang->id_kata_terlarang . '" onclick="ButtonEdit(' . $kata_terlarang->id_kata_terlarang . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $kata_terlarang->id_kata_terlarang . '" onclick="ButtonDelete(' . $kata_terlarang->id_kata_terlarang . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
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
    function getAllKataTerlarang()
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->KataTerlarang_Model->getAllData()->result_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function getDataById($id_kata_terlarang)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->KataTerlarang_Model->getDataById($id_kata_terlarang)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('kata', 'Kata', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahkataterlarang()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $posisi = $this->input->post('posisi', TRUE);
                $kata = $this->input->post('kata', TRUE);
                $data = compact("posisi", "kata");

                $this->KataTerlarang_Model->insert($data);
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
    function ubahkataterlarang()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_kata_terlarang = $this->input->post('id_kata_terlarang', TRUE);
                $posisi = $this->input->post('posisi', TRUE);
                $kata = $this->input->post('kata', TRUE);
                $data = compact("posisi", "kata");

                $this->KataTerlarang_Model->update($id_kata_terlarang, $data);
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

    function delete($id_kata_terlarang)
    {
        if ($this->input->is_ajax_request()) {
            $this->KataTerlarang_Model->delete($id_kata_terlarang);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
