<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log extends CI_Controller
{
    private $allowed_order_columns = [
        0 => 'log.created_at',
        3 => 'log.action_type',
    ];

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
        $this->template->load('template/backend','backend/log/log_activity',$data);
    }

    private function safe_integer($value, $default = 0, $min = 0, $max = null)
    {
        if (!is_scalar($value) || is_bool($value)) {
            return $default;
        }

        $value = filter_var($value, FILTER_VALIDATE_INT);
        if ($value === false || $value < $min) {
            return $default;
        }

        if ($max !== null && $value > $max) {
            return $max;
        }
        return $value;
    }

    private function safe_string($value, $max_length = 200)
    {
        if (!is_string($value)) {
            return null;
        }
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        return substr($value, 0, $max_length);
    }

    private function safe_date($value)
    {
        if (!is_string($value) || $value === '') {
            return null;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            return null;
        }
        return $value;
    }

    private function json_response($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(
                $data,
                JSON_INVALID_UTF8_SUBSTITUTE
            ));
    }
    
    public function get_activity()
    {
        $input = $this->input->get();
        if (!is_array($input)) $input = [];

        $draw = $this->safe_integer($input['draw'] ?? null, 0, 0, 2147483647);
        $limit = $this->safe_integer($input['length'] ?? null, 10, 1, 100);
        $offset = $this->safe_integer($input['start'] ?? null, 0, 0, 2147483647);

        $search = null;
        if (isset($input['search']) && is_array($input['search'])) {
            $search = $this->safe_string($input['search']['value'] ?? null, 200);
        }

        $order_by = 'log.created_at';
        $order_direction = 'DESC';

        if (isset($input['order'][0]) && is_array($input['order'][0])) {
            $order = $input['order'][0];
            $column_index = $this->safe_integer($order['column'] ?? null, -1, 0, 100);

            if (array_key_exists($column_index, $this->allowed_order_columns)) {
                $order_by = $this->allowed_order_columns[$column_index];
            }

            $direction = strtoupper(is_string($order['dir'] ?? null) ? $order['dir'] : '');
            if (in_array($direction, ['ASC', 'DESC'], true)) $order_direction = $direction;
        }

        $date_from = $this->safe_date($input['date_from'] ?? null);
        $date_to = $this->safe_date($input['date_to'] ?? null);

        if (isset($input['date_from']) && $input['date_from'] !== '' && $date_from === null) {
            return $this->json_response(['success' => false, 'message' => 'Format date_from tidak valid.'], 400);
        }

        if (isset($input['date_to']) && $input['date_to'] !== '' && $date_to === null) {
            return $this->json_response(['success' => false, 'message' => 'Format date_to tidak valid.'], 400);
        }

        if ($date_from !== null && $date_to !== null && $date_from > $date_to) {
            return $this->json_response(['success' => false, 'message' => 'Rentang tanggal tidak valid.'], 400);
        }

        $data = $this->logs->get_activity([
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search,
            'orderBy' => $order_by,
            'orderDirection' => $order_direction,
            'useLimit' => true,
            'dateFrom' => $date_from,
            'dateTo' => $date_to
        ]);

        return $this->json_response([
            'draw' => $draw,
            'data' => $data->data,
            'recordsTotal' => $data->count,
            'recordsFiltered' => $data->count
        ]);
    }

}
