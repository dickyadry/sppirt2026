<?php

defined('BASEPATH') or exit('No direct script access allowed');

class PopUp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('PopUp_Model');
    }
    var $column_order = [null, 'judul_popup','deskripsi_popup','gambar_popup'];
    var $column_search = ['judul_popup','deskripsi_popup','gambar_popup'];
    var $order = ['created_at' => 'DESC'];
    public function index()
    {
        $data = [
            'title' => 'Manajemen Pop-up',
            'breadcrumb' => breadcrumb('Manajemen Pop-up', 'backend/PopUp')
        ];
        $this->template->load('template/backend', 'backend/popup', $data);
    }
    function getDataPopUp()
    {
        if ($this->input->is_ajax_request()) {
            // $tipe = $this->input->post('tipe');
            $query = [
                'table' => 'tb_popup',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $popup = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($popup as $popy) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $popy->judul_popup;
                $row[] = $popy->deskripsi_popup;
                $row[] = '
                     <div class="header-right">
                
                <div class="header-profile">
                    <img src="' . base_url('uploads/popup/') . $popy->gambar_popup . '" width="20" alt=""/>
                </div>
                </div>
                ';
                $row[] = date('d-m-Y', strtotime($popy->created_at));
               // Menampilkan status dengan label warna
               $statusLabel = $popy->status ? '<span class="label-active">Active</span>' : '<span class="label-inactive">Inactive</span>';
               $row[] = $statusLabel;
               
               // Menampilkan radio button untuk semua status
               $row[] = '
                   <div style="display: flex; justify-content: center; align-items: center;">
                       <input type="radio" name="status" class="status-radio" data-id="' . $popy->id_popup . '" ' . ($popy->status ? 'checked' : '') . '>
                   </div>
               ';
                $row[] = '
                <div class="">
                    <a href="#" type="button" id="btn-edit-' . $popy->id_popup . '" onclick="ButtonEdit(' . $popy->id_popup . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                   <a href="#" type="button" id="btn-delete-' . $popy->id_popup . '" onclick="ButtonDelete(' . $popy->id_popup . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>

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
    public function getActivePopup()
    {
        if ($this->input->is_ajax_request()) {
            $popup = $this->PopUp_Model->getActivePopup();
            if ($popup) {
                $response['status'] = true;
                $response['data'] = $popup;
            } else {
                $response['status'] = false;
            }
            echo json_encode($response);
        }
    }
    
    function getDataById($id_popup)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->PopUp_Model->getDataById($id_popup)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('judul_popup', 'Judul PopUp', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_rules('deskripsi_popup', ' Deskripsi PopUp', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

  
    function tambahpopup()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $judul_popup = $this->input->post('judul_popup', TRUE);
                $deskripsi_popup = $this->input->post('deskripsi_popup', TRUE);
                $status_popup = $this->input->post('status',TRUE);
                $upload_popup = $this->upload($judul_popup);
                // var_dump($upload_popup);die;
                if ($upload_popup['status']) {
                    createThumbnail('popup', $upload_popup['gambar_popup']);

                    $data = [
                        'judul_popup' => $judul_popup,
                        'deskripsi_popup' => $deskripsi_popup,
                        'gambar_popup' => $upload_popup['gambar_popup'],
                        'status' => 0
                    ];

                    $this->PopUp_Model->insert($data);
                    $response = [
                        'status' => true,
                        'alert' => "Ditambahkan"
                    ];
                } else {
                    $response['error'] = ['gambar_popup' => $upload_popup['gambar_popup_error']];
                    $response['status'] = false;
                    $response['alert'] = 'Ditambahkan';
                }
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
    function upload($judul_popup)
    {
        $this->load->helper('string');
        $random = random_string('alnum', 4);
        $config = [
            'upload_path' => './uploads/popup/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size' => '5000',
            'encrypt_name' => true,
            'file_name' => 'popup-' . url_title($judul_popup, 'dash', true) . '-' . date('d-m-Y') . '-' . $random,
        ];
        $this->load->library('upload', $config);
        if ($this->input->post('id_popup')) {
            $cek = $this->db->get_where('tb_popup', ['id_popup' => $this->input->post('id_popup')])->row_array();
            if ($_FILES['gambar_popup']['name']) {
                if (!$this->upload->do_upload('gambar_popup')) {
                    $response = ['gambar_popup_error' => $this->upload->display_errors(), 'status' => false];
                } else {
                    $response = ['gambar_popup' => $this->upload->data('file_name'), 'status' => true];
                    unlink(FCPATH . './uploads/popup/' . $cek['gambar_popup']);
                    unlink(FCPATH . './uploads/popup/thumbnail/' . $cek['gambar_popup']);
                }
            } else {
                $response = ['gambar_popup' => $cek['gambar_popup'], 'status' => true];
            }
        } else {
            if (!$this->upload->do_upload('gambar_popup')) {
                $response = ['gambar_popup_error' => $this->upload->display_errors(), 'status' => false];
            } else {
                $response = ['gambar_popup' => $this->upload->data('file_name'), 'status' => true];
            }
        }
        return $response;
    }
    function ubahpopup()
    {
        if ($this->input->is_ajax_request()) {
            if ($this->_validation()) {
                $id_popup = $this->input->post('id_popup', TRUE);
                $judul_popup = $this->input->post('judul_popup', TRUE);
                $deskripsi_popup = $this->input->post('deskripsi_popup', TRUE);
                $upload_popup = $this->upload($judul_popup);
                createThumbnail('popup', $upload_popup['gambar_popup']);
                if ($upload_popup['status']) {
                    $data = [
                        'judul_popup' => $judul_popup,
                        'deskripsi_popup' => $deskripsi_popup,
                        'gambar_popup' => $upload_popup['gambar_popup'],
                    ];

                    $this->PopUp_Model->update($id_popup, $data);
                    $response = [
                        'status' => true,
                        'alert' => "Diperbarui"
                    ];
                } else {
                    $response['error'] = ['gambar_popup' => $upload_popup['gambar_popup_error']];
                    $response['status'] = false;
                    $response['alert'] = 'Diperbarui';
                }
                // var_dump($data);die;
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

    public function updateStatus()
{
    if ($this->input->is_ajax_request()) {
        $id_popup = $this->input->post('id_popup');
        $this->PopUp_Model->updateStatus($id_popup);
        echo json_encode(['status' => true]);
    } else {
        exit('Proses Tidak Dapat Dilanjutkan');
    }
}

    function delete($id_popup)
    {
        if ($this->input->is_ajax_request()) {
            $this->PopUp_Model->delete($id_popup);
            echo json_encode(['sukses' => true, 'alert' => 'Data berhasil dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
}

