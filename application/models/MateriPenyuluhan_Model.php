<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MateriPenyuluhan_Model extends CI_Model
{

	var $table = 'tb_materi_penyuluhan';
	var $primary = 'id_penyuluhan';

	function insert($data)
	{
		$this->db->insert($this->table, $data);
		add_log_activity('INSERT', $this->db->last_query(), [$this->table]);
	}

	function update($id_penyuluhan, $data)
	{
		$this->db->update($this->table, $data, [$this->primary => $id_penyuluhan]);
		add_log_activity('UPDATE', $this->db->last_query(), [$this->table]);
		// var_dump($this->db->last_query($query));die;
	}

	function delete($id_penyuluhan)
	{
		softDelete($this->table, [$this->primary => $id_penyuluhan]);
	}

	function getDataById($id_penyuluhan)
	{
		$query = $this->db->get_where($this->table, [$this->primary => $id_penyuluhan]);
		return $query;
		// var_dump($this->db->last_query($query));die;
	}
}

/* End of file MateriPenyuluhan_Model.php */
/* Location: ./application/models/MateriPenyuluhan_Model.php */