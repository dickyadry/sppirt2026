<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        cekLogin();
        $this->load->model('Log_models', 'logs');
    }

    public function index()
    {
        $data = [
            'title' => 'Log Aktifitas',
            'breadcrumb' => breadcrumb('Log Aktivitas', 'log-activity')
        ];
        $this->template->load('template/backend', 'backend/log/log_activity', $data);
    }

    function get_activity()
    {
        $input = $this->input->get();
        $data = $this->logs->get_activity([
            "limit" =>
            $this->input->get('length') ?? 0,
            "offset" => $this->input->get('start') ?? 0,
            "search" => $this->input->get('search[value]') ?? null,
            "orderBy" => $this->input->get('order[0][column]') ?? "id",
            "orderDirection" => $this->input->get('order[0][dir]') ?? 'desc',
            "useLimit" => $this->input->get('useLimit') ?? true,
            "customFilter" => function ($q) use ($input) {
                if (isset($input['date_from']) && $input['date_from'] != "") {
                    $q->where('DATE(log.created_at)>=', $input['date_from']);
                }
                if (isset($input['date_to']) && $input['date_to'] != "") {
                    $q->where('DATE(log.created_at)<=', $input['date_to']);
                }
                return $q;
            }
        ]);

        echo json_encode([
            'draw' => $this->input->get('draw'),
            'data' => $data->data,
            'recordsTotal' => $data->count,
            'recordsFiltered' => $data->count
        ]);
    }
}
