<?php
defined('BASEPATH') or exit('No direct script access allowed');

class OcrKategoriLabel extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('OcrKategoriLabel_Model');
    }
    var $column_order = [null, 'nama_kategori', 'created_at'];
    var $column_search = ['nama_kategori','created_at'];
    var $order = ['id_ocr_kategori_label' => 'ASC'];
    public function index()
    {
        $data = [
            'title' => 'OCR Kategori Label',
            'breadcrumb' => breadcrumb('OCR Kategori Label', 'backend/OCR Kategori Label')
        ];
        $this->template->load('template/backend', 'backend/ocr-kategori-label', $data);
    }
    function getDataOcrKategoriLabel()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_ocr_kategori_label',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $list_ocr = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_ocr as $label) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $label->nama_kategori;
                $row[] = date('d-m-Y H:i:s', strtotime($label->created_at));
                $row[] = $label->updated_at ? date('d-m-Y H:i:s', strtotime($label->updated_at)) : "-";
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $label->id_ocr_kategori_label . '" onclick="ButtonEdit(' . $label->id_ocr_kategori_label . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $label->id_ocr_kategori_label . '" onclick="ButtonDelete(' . $label->id_ocr_kategori_label . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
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
    function getDataById($id_ocr_kategori_label)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->OcrKategoriLabel_Model->getDataById($id_ocr_kategori_label)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('nama_kategori', 'Teks Label', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahocrkategorilabel()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $nama_kategori = $this->input->post('nama_kategori', TRUE);

                $data = compact("nama_kategori");
                $this->OcrKategoriLabel_Model->insert($data);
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
    function ubahocrkategorilabel()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_ocr_kategori_label = $this->input->post('id_ocr_kategori_label', TRUE);
                $nama_kategori = $this->input->post('nama_kategori', TRUE);
                $updated_at = date("Y-m-d H:i:s");

                $data = compact("nama_kategori", "updated_at");
                $this->OcrKategoriLabel_Model->update($id_ocr_kategori_label, $data);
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

    function delete($id_ocr_kategori_label)
    {
        if ($this->input->is_ajax_request()) {
            $this->OcrKategoriLabel_Model->delete($id_ocr_kategori_label);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
