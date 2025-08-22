<?php
use PHPUnit\Framework\TestCase;
use WpUserTable\Cache\CacheManager;
use WpUserTable\Data\UserApi;

require_once __DIR__ . '/../src/Cache/CacheManager.php';
require_once __DIR__ . '/../src/Data/UserApi.php';

class UserApiTest extends TestCase
{
    public function setUp(): void
    {
        global $wp_mocks;
        $wp_mocks['transients'] = [];
        $wp_mocks['remote_get'] = null;
    }

    public function testGetUsersReturnsCachedData()
    {
        global $wp_mocks;
        $cache = new CacheManager();
        $api   = new UserApi($cache);

        $expected = [['id' => 1, 'name' => 'John Doe', 'username' => 'johndoe']];
        set_transient('wp_user_table_users', $expected, 3600);

        $result = $api->getUsers();
        $this->assertEquals($expected, $result);
    }

    public function testGetUsersFetchesAndCachesData()
    {
        global $wp_mocks;
        $cache = new CacheManager();
        $api   = new UserApi($cache);

        $wp_mocks['remote_get'] = function ($url) {
            return [
                'body' => json_encode([
                    ['id' => 2, 'name' => 'Jane Smith', 'username' => 'janesmith'],
                ]),
            ];
        };

        $result = $api->getUsers();
        $this->assertEquals([['id' => 2, 'name' => 'Jane Smith', 'username' => 'janesmith']], $result);

        // Ensure it is cached
        $cached = get_transient('wp_user_table_users');
        $this->assertEquals($result, $cached);
    }
}
