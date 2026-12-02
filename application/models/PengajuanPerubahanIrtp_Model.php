<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PengajuanPerubahanIrtp_Model extends CI_Model
{

    var $table = 'tb_pengajuan_perubahan_irtp';
    var $primary = 'id_pengajuan_perubahan';

    function insert($data)
    {
        $this->db->insert($this->table, $data);
        $insert_id = $this->db->insert_id();

        add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
        return $insert_id;
    }

    function update($id_pengajuan_perubahan, $data)
    {
        $data["updated_at"] = date("Y-m-d H:i:s");
        
        $this->db->update($this->table, $data, [$this->primary => $id_pengajuan_perubahan]);
        add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
    }

    function delete($id_pengajuan_perubahan)
    {
        softDelete($this->table, [$this->primary => $id_pengajuan_perubahan]);
    }

    function getDataById($id_pengajuan_perubahan)
    {
        $query  = $this->db->get_where($this->table, [$this->table . "." . $this->primary => $id_pengajuan_perubahan]);
        if ($query->num_rows()) {
            $query  = $query->row_array();
            $query["user"]  = $this->db->get_where("tb_user", ["id_user" => $query["id_user"], "deleted_at" => null])->row_array();
            $query["label"] = $this->db->get_where("tb_input_perubahan_label_produk", ["id_pengajuan_perubahan" => $query["id_pengajuan_perubahan"], "deleted_at" => null])->row_array();

            return $query;
        }

        return null;
    }
}

/* End of file PengajuanPerubahanIrtp_Model.php */
/* Location: ./application/models/PengajuanPerubahanIrtp_Model.php */