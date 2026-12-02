<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Worker extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function test_connection()
    {
        RedisCache::test_connection('handshake', 'connected');
        echo RedisCache::get('handshake');
    }
}
