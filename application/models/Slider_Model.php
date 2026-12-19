<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Slider_Model extends CI_Model
{
    var $table = 'tb_slider';
    var $primary = 'id_slider';

    function insert($data)
    {
        $result = $this->db->insert($this->table, $data);

        if ($result) {
            add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
        }

        return $result;
    }

    function update($id_slider, $data)
    {
        $result = $this->db->update(
            $this->table,
            $data,
            [$this->primary => $id_slider]
        );

        if ($result) {
            add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
        }

        return $result;
    }

    function delete($id_slider)
    {
        return softDelete($this->table, [$this->primary => $id_slider]);
    }

    function getDataById($id_slider)
    {
        return $this->db->get_where(
            $this->table,
            [$this->primary => $id_slider]
        );
    }
}
