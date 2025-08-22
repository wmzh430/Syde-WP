<?php
namespace WpUserTable\Cache;

class CacheManager
{
    public function get(string $key)
    {
        return get_transient($key);
    }

    public function set(string $key, $value, int $expiration)
    {
        set_transient($key, $value, $expiration);
    }
}
