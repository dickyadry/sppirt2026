<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kbli_Model extends CI_Model
{

    var $table = 'tb_kbli';
    var $primary = 'id_kbli';

    function insert($data)
    {
        $this->db->insert($this->table, $data);
        add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
    }

    function update($id_kbli, $data)
    {
        $this->db->update($this->table, $data, [$this->primary => $id_kbli]);
        add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
        // var_dump($this->db->last_query($query));die;
    }

    function delete($id_kbli)
    {
        softDelete($this->table, [$this->primary => $id_kbli]);
    }

    function getDataById($id_kbli)
    {
        $query = $this->db->get_where($this->table, [$this->primary => $id_kbli]);
        return $query;
        // var_dump($this->db->last_query($query));die;
    }
}

/* End of file Kbli_Model.php */
/* Location: ./application/models/Kbli_Model.php */