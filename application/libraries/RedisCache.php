<?php

defined('BASEPATH') or exit('No direct script access allowed');
require_once APPPATH . '/third_party/rynxdev/redis_cache/cache.php';
class RedisCache extends RynxDev\RedisCache\Cache
{
}
