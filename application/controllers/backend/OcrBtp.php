<?php
defined('BASEPATH') or exit('No direct script access allowed');

class OcrBtp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('OcrBtp_Model');
    }
    var $column_order = [null, 'kata', 'created_at'];
    var $column_search = ['kata','created_at'];
    var $order = ['id_ocr_btp' => 'ASC'];
    public function index()
    {
        $data = [
            'title' => 'OCR BTP',
            'breadcrumb' => breadcrumb('OCR BTP', 'backend/OCR BTP')
        ];
        $this->template->load('template/backend', 'backend/ocr-btp', $data);
    }
    function getDataOcrBtp()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_ocr_btp',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $list_ocr = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_ocr as $btp) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $btp->kata;
                $row[] = date('d-m-Y H-i-s', strtotime($btp->created_at));
                $row[] = $btp->updated_at ? date('d-m-Y H-i-s', strtotime($btp->updated_at)) : "-";
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $btp->id_ocr_btp . '" onclick="ButtonEdit(' . $btp->id_ocr_btp . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $btp->id_ocr_btp . '" onclick="ButtonDelete(' . $btp->id_ocr_btp . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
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
    function getDataById($id_ocr_btp)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->OcrBtp_Model->getDataById($id_ocr_btp)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('kata', 'Teks BTP', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahocrbtp()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $kata = $this->input->post('kata', TRUE);

                $data = compact("kata");
                $this->OcrBtp_Model->insert($data);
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
    function ubahocrbtp()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_ocr_btp = $this->input->post('id_ocr_btp', TRUE);
                $kata = $this->input->post('kata', TRUE);

                $data = compact("kata");
                $this->OcrBtp_Model->update($id_ocr_btp, $data);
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

    function delete($id_ocr_btp)
    {
        if ($this->input->is_ajax_request()) {
            $this->OcrBtp_Model->delete($id_ocr_btp);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
