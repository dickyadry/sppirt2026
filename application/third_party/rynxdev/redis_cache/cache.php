<?php

namespace RynxDev\RedisCache;

defined('BASEPATH') or exit('No direct script access allowed');

require FCPATH . 'vendor/predis/predis/autoload.php';
require_once APPPATH . '/third_party/rynxdev/redis_cache/config.php';

use Predis\Autoloader;
use Predis\Client;
use RynxDev\RedisCache\Config;

Autoloader::register();
class Cache
{
    static function initiate_client()
    {
        return new Client(Config::$DB_CONFIG['default']);
    }

    public static function test_connection($key, $value, $exp = 10)
    {
        $client = Cache::initiate_client();
        $client->set($key, $value);
        $client->expire($key, $exp);
        return $client->get($key);
    }

    public static function set($key, $value, $exp = 10)
    {
        $client = Cache::initiate_client();
        $client->set($key, $value);
        if ($exp > 0) {
            $client->expire($key, $exp);
        }
        return $client->get($key);
    }

    public static function del($key)
    {
        $client = Cache::initiate_client();
        $client->del($key);
    }


    public static function get($key, $default_value = null)
    {
        $client = Cache::initiate_client();
        $result = $client->get($key);
        if ($result == null) {
            $result = $default_value;
        }
        return $result;
    }

    public static function get_object($key, $default_value = null)
    {
        $client = Cache::initiate_client();
        $result = $client->get($key);
        if ($result == null) {
            $result = $default_value;
        } else {
            $result = json_decode($result);
        }
        return $result;
    }
}
