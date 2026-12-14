<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KataTerlarang_Model extends CI_Model
{
    protected $table = 'tb_kata_terlarang';
    protected $primary = 'id_kata_terlarang';

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id_kata_terlarang, $data)
    {
        return $this->db
            ->where($this->primary, (int) $id_kata_terlarang)
            ->update($this->table, $data);
    }

    public function delete($id_kata_terlarang)
    {
        return softDelete($this->table, [
            $this->primary => (int) $id_kata_terlarang
        ]);
    }

    public function getDataById($id_kata_terlarang)
    {
        return $this->db
            ->get_where($this->table, [
                $this->primary => (int) $id_kata_terlarang
            ]);
    }

    public function getAllData()
    {
        return $this->db
            ->where('deleted_at', null)
            ->get($this->table);
    }
}