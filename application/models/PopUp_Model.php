<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PopUp_Model extends CI_Model
{

    var $table = 'tb_popup';
    var $primary = 'id_popup';

    function insert($data)
    {
        $this->db->insert($this->table, $data);
        add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
    }

    function update($id_popup, $data)
    {
        $this->db->update($this->table, $data, [$this->primary => $id_popup]);
        add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
        // var_dump($this->db->last_query($query));die;
    }

    function delete($id_popup)
    {
        softDelete($this->table, [$this->primary => $id_popup]);
    }

    function getDataById($id_popup)
    {
        $query = $this->db->get_where($this->table, [$this->primary => $id_popup]);
        return $query;
        // var_dump($this->db->last_query($query));die;
    }
    public function updateStatus($id_popup)
    {
        // Set all status to 0
        $this->db->update($this->table, ['status' => 0]);
    
        // Set selected status to 1
        $this->db->update($this->table, ['status' => 1], [$this->primary => $id_popup]);
    }
    public function getActivePopup()
    {
        $query = $this->db->get_where($this->table, ['status' => 1])->row();
        return $query;
    }
        
    
}

/* End of file PopUp_Model.php */
/* Location: ./application/models/PopUp_Model.php */