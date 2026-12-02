<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Polling_Model extends CI_Model
{

    function insertPolling($tampilan) {
      $data = array(
        'tampilan' => $tampilan
      );

      return $this->db->insert('tb_polling', $data);
    }
}