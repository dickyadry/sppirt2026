<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FaqChatbot extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('FaqChatbot_Model');
    }
    var $column_order = [null, 'jawaban_faq', 'created_at'];
    var $column_search = ['jawaban_faq', 'created_at'];
    var $order = ['id_faq' => 'DESC'];
    public function index()
    {
        $data = [
            'title' => 'Manajemen FAQ Chatbot',
            'breadcrumb' => breadcrumb('Manajemen FAQ Chatbot', 'backend/faq-chatbot')
        ];
        $this->template->load('template/backend', 'backend/faq-chatbot', $data);
    }
    function getDataFaqChatbot()
    {
        if ($this->input->is_ajax_request()) {
            $query = [
                'table' => 'tb_faq_chabot',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $list_faq = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($list_faq as $faq) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $faq->pertanyaan_faq;
                $row[] = $faq->jawaban_faq;
                $row[] = date('d-m-Y H-i-s', strtotime($faq->created_at));
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $faq->id_faq . '" onclick="ButtonEdit(' . $faq->id_faq . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $faq->id_faq . '" onclick="ButtonDelete(' . $faq->id_faq . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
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
    function getAllFaqChatbot()
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->FaqChatbot_Model->getAllData()->result_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    function getDataById($id_faq)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->FaqChatbot_Model->getDataById($id_faq)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('pertanyaan_faq', 'Pertanyaan FAQ', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('jawaban_faq', 'Jawaban FAQ', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahFaqChatbot()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $pertanyaan_faq = $this->input->post('pertanyaan_faq', TRUE);
                $jawaban_faq = $this->input->post('jawaban_faq', TRUE);
                $data = compact("pertanyaan_faq", "jawaban_faq");

                $this->FaqChatbot_Model->insert($data);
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
    function ubahFaqChatbot()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_faq = $this->input->post('id_faq', TRUE);
                $pertanyaan_faq = $this->input->post('pertanyaan_faq', TRUE);
                $jawaban_faq = $this->input->post('jawaban_faq', TRUE);
                $data = compact("pertanyaan_faq", "jawaban_faq");

                $this->FaqChatbot_Model->update($id_faq, $data);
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

    function delete($id_faq)
    {
        if ($this->input->is_ajax_request()) {
            $this->FaqChatbot_Model->delete($id_faq);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}
