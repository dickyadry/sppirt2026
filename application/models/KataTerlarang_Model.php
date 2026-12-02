<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KataTerlarang_Model extends CI_Model
{

    var $table = 'tb_kata_terlarang';
    var $primary = 'id_kata_terlarang';

    function insert($data)
    {
        $this->db->insert($this->table, $data);
        add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
    }

    function update($id_kata_terlarang, $data)
    {
        $this->db->update($this->table, $data, [$this->primary => $id_kata_terlarang]);
        add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
        // var_dump($this->db->last_query($query));die;
    }

    function delete($id_kata_terlarang)
    {
        softDelete($this->table, [$this->primary => $id_kata_terlarang]);
    }

    function getDataById($id_kata_terlarang)
    {
        $query = $this->db->get_where($this->table, [$this->primary => $id_kata_terlarang]);
        return $query;
        // var_dump($this->db->last_query($query));die;
    }

    function getAllData()
    {
        return $this->db->where("deleted_at", null)->get($this->table);
    }
}

/* End of file KataTerlarang_Model.php */
/* Location: ./application/models/KataTerlarang_Model.php */