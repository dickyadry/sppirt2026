<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Chat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        cekLogin();

        $this->load->model('Chat_Model');        
        $this->user = $this->session->userdata("userData");
    }

    function index()
    {
        $data["title"] = "Chat";
        $data["breadcrumb"] = breadcrumb('Chat', 'backend/chat');

        $this->template->load('template/backend.php', 'backend/chat', $data);
    }

    function load_chat_history()
    {
        if ($this->input->is_ajax_request()) {
            $search = $this->input->get("q", true) ?? null;
            $page = $this->input->get("page", true) ?? 1;

            $query = $this->db->select([
                                "tb_chat.*",
                                "tb_sender.id_user as id_pengirim",
                                "tb_sender.nama as nama_pengirim",
                                "tb_sender.picture as picture_pengirim",
                                "tb_receiver.id_user as id_penerima",
                                "tb_receiver.nama as nama_penerima",
                                "tb_receiver.picture as picture_penerima"
                            ])
                            ->join("tb_user tb_sender", "tb_sender.id_user = tb_chat.id_user_pengirim")
                            ->join("tb_user tb_receiver", "tb_receiver.id_user = tb_chat.id_user_penerima")
                            ->group_start()
                            ->where(["tb_chat.id_user_pengirim" => $this->user["id"]])
                            ->or_where(["tb_chat.id_user_penerima" => $this->user["id"]])
                            ->group_end()
                            ->where(["tb_chat.deleted_at" => null])
                            ->order_by("tanggal_chat_terakhir", "DESC");

            $query->limit(10, ($page - 1) * 10);

            if ($search) {
                $query->group_start()
                    ->like(["tb_sender.nama" => $search])
                    ->or_like(["tb_receiver.nama" => $search])
                    ->or_like(["tb_sender.nib" => $search])
                    ->or_like(["tb_receiver.nib" => $search])
                    ->group_end();
            }

            $users = [];
            foreach ($query->get("tb_chat")->result_array() as $key => $user) {
                $users[$key] = $user;
                $users[$key]["id_chat"] = encrypt_decrypt("encrypt", $user["id_chat"]);
            }

            $response["status"] = true;
            $response["data"]   = $users;
    
            echo json_encode($response);
        } else {
            exit;
        }
    }

    function new_chat()
    {
        if ($this->input->is_ajax_request()) {
            $user = $this->session->userdata('userData');
            $search = $this->input->get("q", true) ?? null;
            $page = $this->input->get("page", true) ?? 1;

            $query = $this->db->select(["id_user", "nama", "picture", "is_active", "id_role"]);
            $query->where(["is_active" => "1"]);
            $query->order_by("nama", "ASC");
            $query->limit(10, ($page - 1) * 10);

            if ($search)
                $query->group_start()->like("nama", $search)->or_like("nib", $search)->group_end();

            switch ($this->user['id_role']) {
                case 1:
                case 2:
                    $query->where_in("id_role", [3, 4, 5, 8]);
                    break;
                case 3:
                    $query->where_in("id_role", [2, 4, 8]);
                    break;
                case 4:
                    $query->where_in("id_role", [2, 3, 5]);
                    break;
                case 5:
                    $query->where_in("id_role", [3, 4, 8]);
                    break;
                case 8:
                    $query->where_in("id_role", [3, 4, 5]);
                    break;
                default:
                    # code...
                    break;
            }

            $where = [];
            if ($user['id_role'] == 5 || $user['id_role'] == 8) {
                $where["id_prov"] = $user['id_prov'];
            } else if ($user['id_kota']) {
                $where["id_kota"] = $user['id_kota'];
            }

            $query->where($where);
            
            $users = [];
            foreach ($query->get("tb_user")->result_array() as $key => $user) {
                $users[$key] = $user;
                $users[$key]["id_user"] = encrypt_decrypt("encrypt", $user["id_user"]);
            }

            $response["status"] = true;
            $response["data"]   = $users;
    
            echo json_encode($response);
        } else {
            exit;
        }
    }

    function create_new_chat()
    {
        if ($this->input->is_ajax_request()) {
            $id_user_pengirim = $this->user["id"];
            $id_user_penerima = encrypt_decrypt("decrypt", $this->input->post("receiver", true));

            $payload = [
                "id_user_pengirim" => $id_user_pengirim,
                "id_user_penerima" => $id_user_penerima,
            ];
    
            $response["status"] = true;
            $response["data"]["room"]   = $this->Chat_Model->createChatRoom($payload);
            $response["data"]["room"]["id_chat"]    = encrypt_decrypt("encrypt", $response["data"]["room"]["id_chat"]);
    
            echo json_encode($response);
        } else {
            exit;
        }
    }

    function load($id)
    {
        if ($this->input->is_ajax_request()) {
            $id_chat = encrypt_decrypt("decrypt", $id);
    
            $response["status"] = true;
            $response["data"]["room"]   = $this->Chat_Model->getDataById($id_chat)->row();
            $response["data"]["chats"]  = $this->Chat_Model->getChatDetailById($id_chat)->result();
    
            echo json_encode($response);
        } else {
            exit;
        }
    }

    function send()
    {
        if ($this->input->is_ajax_request()) {
            try {
                $id_user    = $this->user["id"];
                $id_chat    = encrypt_decrypt("decrypt", $this->input->post("id_chat", true));
                $message    = $this->input->post("message", true);
                
                $data = [
                    "id_chat"   => $id_chat,
                    "id_user"   => $id_user,
                    "pesan"     => $message,
                ];
                
                $send_message = $this->Chat_Model->sendMessage($data);
                echo json_encode($send_message);
            } catch (Exception $e) {
                $response["status"] = false; 
                $response["message"] = $e->getMessage(); 
                echo json_encode($response);
            }
        } else {
            exit;
        }
    }

    function delete_chat($id)
    {
        if ($this->input->is_ajax_request()) {
            $id_chat = encrypt_decrypt("decrypt", $id);
            
            $this->Chat_Model->deleteChatRoom($id_chat);

            $response["status"] = true;    
            echo json_encode($response);
        } else {
            exit;
        }
    }
}
