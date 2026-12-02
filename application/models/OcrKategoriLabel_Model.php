<?php
defined('BASEPATH') or exit('No direct script access allowed');

class OcrKategoriLabel_Model extends CI_Model
{

    var $table = 'tb_ocr_kategori_label';
    var $primary = 'id_ocr_kategori_label';

    function insert($data)
    {
        $this->db->insert($this->table, $data);
        add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
    }

    function update($id_ocr_kategori_label, $data)
    {
        $this->db->update($this->table, $data, [$this->primary => $id_ocr_kategori_label]);
        add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
        // var_dump($this->db->last_query($query));die;
    }

    function delete($id_ocr_kategori_label)
    {
        softDelete($this->table, [$this->primary => $id_ocr_kategori_label]);
    }

    function getDataById($id_ocr_kategori_label)
    {
        $query = $this->db->get_where($this->table, [$this->primary => $id_ocr_kategori_label]);
        return $query;
        // var_dump($this->db->last_query($query));die;
    }
}

/* End of file OcrLabel_Model.php */
/* Location: ./application/models/OcrLabel_Model.php */