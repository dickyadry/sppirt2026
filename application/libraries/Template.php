<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Template
{


	var $template_data = array();

	function set($name, $value)
	{
		$this->template_data[$name] = $value;
	}

	function load($template = '', $view = '', $view_data = array(), $return = FALSE)
	{

		$this->CI = &get_instance();
		if ($template === "template/frontend") {
			$ip = $_SERVER['REMOTE_ADDR'];
			$currentDate = date('Y-m-d');

			$this->CI->db->select('*');
			$this->CI->db->from('tb_pengunjung');
			$this->CI->db->where('id', 1);

			$pengunjung = $this->CI->db->get()->row();
			$totalPengunjung = $pengunjung->today;
			$totalPengunjungAll = $pengunjung->total + 251378;
			$totalPengunjungKemarin = $pengunjung->yesterday;

			$this->CI->db->where("id", 1)->update('tb_pengunjung', [
				"today" => $pengunjung->today + 1,
				"total" => $pengunjung->total + 1,
			]);

			if (!$pengunjung->last_update || date("Y-m-d") > date("Y-m-d", strtotime($pengunjung->last_update))) {
				$this->CI->db->set([
					"yesterday" => $pengunjung->today,
					"today" => 0,
					"last_update" => date("Y-m-d")
				])
				->update("tb_pengunjung");
			}

			$this->CI->db->select('*');
			$this->CI->db->from('tb_polling');
			$polling = $this->CI->db->get()->result_array();
			
			$pollingCount = array(
				'bintang1' => 0,
				'bintang2' => 0,
				'bintang3' => 0,
				'bintang4' => 0,
				'bintang5' => 0
			);

			foreach ($polling as $item) {
				$pollingValue = $item['polling'];

				$pollingCount['bintang' . $pollingValue]++;
			}

			$this->set("totalPengunjungAll", $totalPengunjungAll);
			$this->set("totalPengunjungToday", $totalPengunjung);
			$this->set("totalPengunjungKemarin", $totalPengunjungKemarin);
			$this->set("ip", $ip);
			$this->set("chartData", $pollingCount);
			$this->set("pollingCount", count($polling));
		}
		
		$this->set('contents', $this->CI->load->view($view, $view_data, TRUE));
		return $this->CI->load->view($template, $this->template_data, $return);
	}
}
