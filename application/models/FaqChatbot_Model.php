<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FaqChatbot_Model extends CI_Model
{

    var $table = 'tb_faq_chabot';
    var $primary = 'id_faq';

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

/* End of file faq_Model.php */
/* Location: ./application/models/faq_Model.php */