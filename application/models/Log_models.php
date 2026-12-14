
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log_models extends CI_Model
{
    public function get_activity($options = [])
    {
        $defaults = [
            'limit' => 10,
            'offset' => 0,
            'search' => null,
            'orderBy' => 'log.created_at',
            'orderDirection' => 'DESC',
            'useLimit' => true,
            'dateFrom' => null,
            'dateTo' => null
        ];

        $options = array_merge($defaults, $options);
        $allowedOrderColumns = [
            'log.created_at' => 'log.created_at',
            'log.id' => 'log.id',
            'log.action_type' => 'log.action_type'
        ];

        $orderBy = $options['orderBy'];

        if (!is_string($orderBy) || !array_key_exists($orderBy, $allowedOrderColumns)) {
            $orderBy = 'log.created_at';
        } else {
            $orderBy = $allowedOrderColumns[$orderBy];
        }

        $orderDirection = strtoupper(is_string($options['orderDirection'])? $options['orderDirection']: '');
        if (!in_array($orderDirection, ['ASC', 'DESC'], true)) {
            $orderDirection = 'DESC';
        }

        $limit = filter_var($options['limit'],FILTER_VALIDATE_INT);
        $offset = filter_var($options['offset'],FILTER_VALIDATE_INT);
        $limit = ($limit !== false)? max(1, min($limit, 100)): 10;
        $offset = ($offset !== false)? max(0, $offset): 0;
        $search = is_string($options['search'])? substr(trim($options['search']), 0, 200): '';

        $query = $this->db
            ->select('
                log.*,
                user.username AS user_username,
                user.email AS user_email,
                user.no_telp AS user_phone,
                user.is_active AS user_status,
                user.deleted_at AS user_is_delete
            ')
            ->from('tb_log_activity log')
            ->join(
                'tb_user user',
                'user.id_user = log.user_id',
                'inner'
            );

        if ($search !== '') {
            $searchFields = [
                'log.id',
                'log.url',
                'log.action_type',
                'log.user_agent',
                'log.query',
                'log.table_affected',
                'user.username',
                'user.email',
                'user.no_telp'
            ];

            $query->group_start();

            foreach ($searchFields as $field) {
                $query->or_like($field, $search, 'both');
            }

            $query->group_end();
        }

        if (is_string($options['dateFrom']) && $options['dateFrom'] !== '') {
            $query->where('log.created_at >=',$options['dateFrom'] . ' 00:00:00');
        }

        if (is_string($options['dateTo']) && $options['dateTo'] !== '') {
            $dateToExclusive = DateTime::createFromFormat('!Y-m-d',$options['dateTo']);
            if ($dateToExclusive !== false) {
                $dateToExclusive->modify('+1 day');
                $query->where('log.created_at <',$dateToExclusive->format('Y-m-d') . ' 00:00:00');
            }
        }

        $count = $query->count_all_results('', false);
        $query->order_by($orderBy, $orderDirection);
        if ($options['useLimit'] === true) {
            $query->limit($limit, $offset);
        }
        $data = $query->get()->result();

        $data = array_map(function ($item) {
            $decoded = json_decode($item->user_agent);
            if (json_last_error() === JSON_ERROR_NONE) {
                $item->user_agent = $decoded;
            }
            return $item;
        }, $data);

        return (object) [
            'data' => $data,
            'count' => $count
        ];
    }
}
