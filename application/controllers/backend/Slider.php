<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Slider extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Datatable_Model');
        $this->load->model('Slider_Model');
    }
    var $column_order = [null, 'judul_slider', 'gambar_slider'];
    var $column_search = ['judul_slider', 'gambar_slider'];
    var $order = ['created_at' => 'DESC'];
    public function index()
    {
        $data = [
            'title' => 'Manajemen Slider',
            'breadcrumb' => breadcrumb('Manajemen Slider', 'backend/slider')
        ];
        $this->template->load('template/backend', 'backend/slider', $data);
    }
    function getDataSlider()
    {
        if ($this->input->is_ajax_request()) {
            // $tipe = $this->input->post('tipe');
            $query = [
                'table' => 'tb_slider',
                'select' => '*',
                'where' => ['deleted_at' => null],
                'join' => []
            ];
            // var_dump($this->input->post('tipe'));
            $Slider = $this->Datatable_Model->getDataTables($query, $this->column_order, $this->column_search, $this->order);
            $data = [];
            $no = @$_POST['start'];
            foreach ($Slider as $slide) {
                $no++;
                $row = [];
                $row[] = $no . ".";
                $row[] = $slide->judul_slider;
                // $row[] = $slide->gambar_slider;
                $row[] = '
                <div class="header-right">
                
                <div class="header-profile">
                    <img src="' . base_url('uploads/slider/') . $slide->gambar_slider . '" width="20" alt=""/>
                </div>
                </div>';
                $row[] = date('d-m-Y', strtotime($slide->created_at));
                $row[] = '
			  	<div class="">
				  	<a href="#" type="button" id="btn-edit-' . $slide->id_slider . '" onclick="ButtonEdit(' . $slide->id_slider . ')" class="btn btn-warning shadow btn-xs sharp mr-1"><i class="fa fa-pencil"></i></a>
                 	<a href="#" type="button" id="btn-delete-' . $slide->id_slider . '" onclick="ButtonDelete(' . $slide->id_slider . ')" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>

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
    function getDataById($id_slider)
    {
        if ($this->input->is_ajax_request()) {
            $response = [
                'sukses' => true,
                'data' => $this->Slider_Model->getDataById($id_slider)->row_array()
            ];
            echo json_encode($response);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }
    private function _validation()
    {
        $this->form_validation->set_rules('judul_slider', 'Judul Slider', 'trim|required', ['required' => '%s Belum Diisi!!']);
        $this->form_validation->set_error_delimiters('', '');
        return $this->form_validation->run();
    }

    function tambahslider()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Proses Tidak Dapat Dilanjutkan');
        }

        if (!$this->_validation()) {
            echo json_encode([
                'error' => getErrorValidation(),
                'status' => false,
                'alert' => 'Ditambahkan'
            ]);
            return;
        }

        $judul_slider = $this->input->post('judul_slider', TRUE);
        $upload_slider = $this->upload($judul_slider);

        if (!$upload_slider['status']) {
            echo json_encode([
                'error' => [
                    'gambar_slider' => $upload_slider['gambar_slider_error']
                ],
                'status' => false,
                'alert' => 'Ditambahkan'
            ]);
            return;
        }

        $data = [
            'judul_slider' => $judul_slider,
            'gambar_slider' => $upload_slider['gambar_slider']
        ];

        if (!$this->Slider_Model->insert($data)) {
            $this->_remove_slider_file($upload_slider['gambar_slider']);

            echo json_encode([
                'status' => false,
                'alert' => 'Gagal menyimpan data slider.'
            ]);
            return;
        }

        echo json_encode([
            'status' => true,
            'alert' => 'Ditambahkan'
        ]);
    }

    function upload($judul_slider, $id_slider = null)
    {
        $has_file = !empty($_FILES['gambar_slider']['name']);

        // Jika edit tanpa mengganti gambar, gunakan gambar sebelumnya.
        if (!$has_file && $id_slider) {
            $old_slider = $this->db
                ->get_where('tb_slider', ['id_slider' => $id_slider])
                ->row_array();

            if (!$old_slider) {
                return [
                    'status' => false,
                    'gambar_slider_error' => 'Data slider tidak ditemukan.'
                ];
            }

            return [
                'status' => true,
                'gambar_slider' => $old_slider['gambar_slider'],
                'is_new_file' => false
            ];
        }

        $this->load->helper('string');

        $config = [
            'upload_path' => FCPATH . 'uploads/slider/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size' => 5000,
            'encrypt_name' => true,
            'remove_spaces' => true
        ];

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('gambar_slider')) {
            return [
                'status' => false,
                'gambar_slider_error' => $this->upload->display_errors('', '')
            ];
        }

        $uploaded = $this->upload->data();
        $source_path = $uploaded['full_path'];

        $webp_filename = pathinfo(
            $uploaded['file_name'],
            PATHINFO_FILENAME
        ) . '.webp';

        $webp_path = FCPATH . 'uploads/slider/' . $webp_filename;

        if (!$this->_convert_slider_to_webp($source_path, $webp_path)) {
            @unlink($source_path);

            return [
                'status' => false,
                'gambar_slider_error' => 'Gagal mengonversi gambar menjadi WebP.'
            ];
        }

        // File asli hanya file sementara setelah WebP berhasil dibuat.
        @unlink($source_path);

        return [
            'status' => true,
            'gambar_slider' => $webp_filename,
            'is_new_file' => true
        ];
    }

    function ubahslider()
    {
        if (!$this->input->is_ajax_request()) {
            exit('Proses Tidak Dapat Dilanjutkan');
        }

        if (!$this->_validation()) {
            echo json_encode([
                'error' => getErrorValidation(),
                'status' => false,
                'alert' => 'Diperbarui'
            ]);
            return;
        }

        $id_slider = $this->input->post('id_slider', TRUE);
        $judul_slider = $this->input->post('judul_slider', TRUE);

        $old_slider = $this->db
            ->get_where('tb_slider', ['id_slider' => $id_slider])
            ->row_array();

        if (!$old_slider) {
            echo json_encode([
                'status' => false,
                'alert' => 'Data slider tidak ditemukan.'
            ]);
            return;
        }

        $upload_slider = $this->upload($judul_slider, $id_slider);

        if (!$upload_slider['status']) {
            echo json_encode([
                'error' => [
                    'gambar_slider' => $upload_slider['gambar_slider_error']
                ],
                'status' => false,
                'alert' => 'Diperbarui'
            ]);
            return;
        }

        $data = [
            'judul_slider' => $judul_slider,
            'gambar_slider' => $upload_slider['gambar_slider']
        ];

        if (!$this->Slider_Model->update($id_slider, $data)) {
            if ($upload_slider['is_new_file']) {
                $this->_remove_slider_file($upload_slider['gambar_slider']);
            }

            echo json_encode([
                'status' => false,
                'alert' => 'Gagal memperbarui data slider.'
            ]);
            return;
        }

        // Hapus gambar lama hanya jika sudah tidak digunakan record lain.
        if ($old_slider['gambar_slider'] !== $upload_slider['gambar_slider']) {
            $this->_remove_slider_file_if_unused(
                $old_slider['gambar_slider'],
                $id_slider
            );
        }

        echo json_encode([
            'status' => true,
            'alert' => 'Diperbarui'
        ]);
    }

    function delete($id_judul)
    {
        if ($this->input->is_ajax_request()) {
            $this->Slider_Model->delete($id_judul);
            echo json_encode(['sukses' => true, 'alert' => 'Dihapus']);
        } else {
            exit('Proses Tidak Dapat Dilanjutkan');
        }
    }

    private function _convert_slider_to_webp($source_path, $destination_path)
    {
        if (!function_exists('imagewebp') || !function_exists('imagecreatefromstring')) {
            return false;
        }

        $image_data = @file_get_contents($source_path);

        if ($image_data === false) {
            return false;
        }

        $source_image = @imagecreatefromstring($image_data);

        if (!$source_image) {
            return false;
        }

        $original_width = imagesx($source_image);
        $original_height = imagesy($source_image);

        if ($original_width <= 0 || $original_height <= 0) {
            imagedestroy($source_image);
            return false;
        }

        $max_width = 1400;
        $max_height = 594;

        $scale = min(
            $max_width / $original_width,
            $max_height / $original_height,
            1
        );

        $new_width = max(1, (int) round($original_width * $scale));
        $new_height = max(1, (int) round($original_height * $scale));

        $webp_image = imagecreatetruecolor($new_width, $new_height);

        if (!$webp_image) {
            imagedestroy($source_image);
            return false;
        }

        imagealphablending($webp_image, false);
        imagesavealpha($webp_image, true);

        $transparent = imagecolorallocatealpha(
            $webp_image,
            0,
            0,
            0,
            127
        );

        imagefill($webp_image, 0, 0, $transparent);

        $resized = imagecopyresampled(
            $webp_image,
            $source_image,
            0,
            0,
            0,
            0,
            $new_width,
            $new_height,
            $original_width,
            $original_height
        );

        $saved = false;

        if ($resized) {
            $saved = imagewebp($webp_image, $destination_path, 82);
        }

        imagedestroy($source_image);
        imagedestroy($webp_image);

        if (!$saved || !is_file($destination_path) || filesize($destination_path) === 0) {
            @unlink($destination_path);
            return false;
        }

        return true;
    }


    private function _remove_slider_file_if_unused($filename, $current_id)
    {
        if (empty($filename)) {
            return;
        }

        $used = $this->db
            ->where('gambar_slider', $filename)
            ->where('id_slider !=', $current_id)
            ->count_all_results('tb_slider');

        if ((int) $used === 0) {
            $this->_remove_slider_file($filename);
        }
    }

    private function _remove_slider_file($filename)
    {
        if (empty($filename)) {
            return;
        }

        $filename = basename($filename);
        $file_path = FCPATH . 'uploads/slider/' . $filename;

        if (is_file($file_path)) {
            @unlink($file_path);
        }
    }
}
