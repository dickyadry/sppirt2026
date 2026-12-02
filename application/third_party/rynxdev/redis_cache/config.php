<?php
namespace RynxDev\RedisCache;
defined('BASEPATH') or exit('No direct script access allowed');

class Config
{
    static $DB_CONFIG = [
        'default' => [
            'host' => 'localhost',
            'port' => 6379,
            'username' => null,
            // 'password' => 'R3d1sUs3R!!!@srv32',
            'scheme' => "tcp"
        ]
    ];
}
