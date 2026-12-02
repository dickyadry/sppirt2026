<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_Model extends CI_Model {

	var $table = 'tb_chat';
	var $primary = 'id_chat';

    function sendMessage($data)
    {
        $this->db->trans_start();
        $this->db->insert("tb_chat_detail", $data);
        $insert_id = $this->db->insert_id();

        $chat = $this->getDataById($data["id_chat"])->row();
        $this->db->where([$this->primary => $data[$this->primary]])
                ->set(["chat_terakhir" => $data['pesan'], "tanggal_chat_terakhir" => date("Y-m-d H:i:s"), "is_read" => $data["id_user"] == $chat->id_user_pengirim ? $chat->id_user_penerima : $chat->id_user_pengirim])
                ->update($this->table);

        $this->db->trans_complete();
        return ["status" => $this->db->trans_status(), "id_chat_detail" => $insert_id];
    }

    function getChatRoomByUserId($id_user)
    {
        return $this->db->where(["{$this->table}.id_user_pengirim" => $id_user])
                        ->or_where(["{$this->table}.id_user_penerima" => $id_user])
                        ->order_by("tanggal_chat_terakhir", "DESC")
                        ->get($this->table);
    }

	function getDataById($id_chat)
	{
		$query = $this->db->select([
                "tb_chat.*",
                "tb_sender.id_user as id_pengirim",
                "tb_sender.nama as nama_pengirim",
                "tb_sender.picture as picture_pengirim",
                "tb_sender.nib as nib_pengirim",
                "tb_receiver.id_user as id_penerima",
                "tb_receiver.nama as nama_penerima",
                "tb_receiver.picture as picture_penerima",
                "tb_receiver.nib as nib_penerima"
            ])
            ->join("tb_user tb_sender", "tb_sender.id_user = tb_chat.id_user_pengirim")
            ->join("tb_user tb_receiver", "tb_receiver.id_user = tb_chat.id_user_penerima")
            ->get_where($this->table, [$this->primary => $id_chat]);
		return $query;
	}

    function getChatDetailById($id_chat)
    {
        $this->db->set(["is_read" => 0])->where([$this->primary => $id_chat, "is_read" => $this->session->userdata("userData")["id"]])->update($this->table);
        $query = $this->db->order_by("tanggal_pesan", "ASC")->get_where("tb_chat_detail", [$this->primary => $id_chat]);
        return $query;
    }

    function createChatRoom($payload)
    {
        $is_already_created = $this->db->where(["id_user_penerima" => $payload["id_user_penerima"]])->get($this->table);
        if ($is_already_created->num_rows() < 1) {
            $this->db->insert($this->table, $payload);
            $id_chat = $this->db->insert_id();
            return $this->getDataById($id_chat)->row_array();
        } else if ($is_already_created->row()->deleted_at != null) {
            $this->db->set(["deleted_at" => null])->where([$this->primary => $is_already_created->row()->id_chat])->update($this->table);
        }

        return $is_already_created->row_array();
    }

    function deleteChatRoom($id_chat)
    {
        return $this->db->set(["deleted_at" => date("Y-m-d H:i:s")])->where([$this->primary => $id_chat])->update($this->table);
    }
}

/* End of file Chat_Model.php */
/* Location: ./application/models/Chat_Model.php */