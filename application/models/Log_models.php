<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Log_models extends CI_Model
{
    function get_activity($options = [
        "limit" => 10,
        "offset" => 0,
        "search" => null,
        "orderBy" => null,
        "orderDirection" => "asc",
        "useLimit" => true,
        "customFilter" => null
    ])
    {
        if (!isset($options["limit"])) $options["limit"] = 10;
        if (!isset($options["offset"])) $options["offset"] = 0;
        if (!isset($options["search"])) $options["search"] = null;
        if (!isset($options["orderBy"])) $options["orderBy"] = null;
        if (!isset($options["orderDirection"])) $options["orderDirection"] = "asc";
        if (!isset($options["useLimit"])) $options["useLimit"] = true;
        if (!isset($options["customFilter"])) $options["customFilter"] = null;

        $query = $this->db->select('log.*
        ,user.username as user_username
        ,user.email as user_email
        ,user.no_telp as user_phone
        ,user.is_active as user_status
        ,user.deleted_at as user_is_delete
        ')
            ->join('tb_user user', 'user.id_user=log.user_id', 'inner');
        if ($options["orderBy"] != null && $options['orderDirection'] != null) {
            $query->order_by($options["orderBy"], $options['orderDirection']);
        }

        if ($options["search"]) {
            $searchFields = [
                "log.id",
                "log.url",
                "log.action_type",
                "log.user_agent",
                "log.query",
                "log.table_affected",
                "user.username",
                "user.email",
                "user.no_telp",
            ];

            $query->group_start();
            foreach ($searchFields as $f) {
                $query->or_like("LOWER(" . $f . ")", strtolower($options['search']), "both");
            }
            $query->group_end();
        }

        if ($options["customFilter"] != null) {
            $query = $options["customFilter"]($query);
        }

        $count = $query->count_all_results('tb_log_activity log', false);
        if ($options['useLimit'] == true) {
            $query->limit((int)$options['limit'], (int)$options['offset']);
        }
        $data = $query->get()->result();
        $data = array_map(function ($d) {
            $d->user_agent = json_decode($d->user_agent);
            return $d;
        }, $data);
        return (object)[
            "data" => $data,
            "count" => $count
        ];
    }
}
