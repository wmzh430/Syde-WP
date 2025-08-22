<?php
namespace WpUserTable\Data;

use WpUserTable\Cache\CacheManager;

class UserApi
{
    private CacheManager $cache;
    private const BASE_URL         = 'https://jsonplaceholder.typicode.com/users';
    private const CACHE_EXPIRATION = 3600; // 1 hour

    public function __construct(CacheManager $cache)
    {
        $this->cache = $cache;
    }

    public function getUsers(): array
    {
        $cacheKey = 'wp_user_table_users';
        $cached   = $this->cache->get($cacheKey);
        if ($cached !== false) {
            return $cached;
        }

        $response = wp_remote_get(self::BASE_URL);
        if (is_wp_error($response)) {
            return [];
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        // Expecting $data to be an array of users
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            return [];
        }

        // Optionally filter/validate user fields here
        $users = array_map(function ($user) {
            return [
                'id'       => $user['id'] ?? null,
                'name'     => $user['name'] ?? '',
                'username' => $user['username'] ?? '',
                'email'    => $user['email'] ?? '',
                'phone'    => $user['phone'] ?? '',
                'website'  => $user['website'] ?? '',
                'company'  => $user['company'] ?? [],
            ];
        }, $data);

        $this->cache->set($cacheKey, $users, self::CACHE_EXPIRATION);
        return $users;
    }

    public function getUser(int $id): array
    {
        $cacheKey = 'wp_user_table_user_' . $id;
        $cached   = $this->cache->get($cacheKey);
        if ($cached !== false) {
            return $cached;
        }

        $url      = self::BASE_URL . '/' . $id;
        $response = wp_remote_get($url);
        if (is_wp_error($response)) {
            return [];
        }

        $body = wp_remote_retrieve_body($response);
        $user = json_decode($body, true);

        // Expecting $user to be a single user object
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($user)) {
            return [];
        }

        $parsedUser = [
            'id'         => $user['id'] ?? null,
            'name'       => $user['name'] ?? '',
            'username'   => $user['username'] ?? '',
            'email'      => $user['email'] ?? '',
            'address'    => [
                'street'  => $user['address']['street'] ?? '',
                'suite'   => $user['address']['suite'] ?? '',
                'city'    => $user['address']['city'] ?? '',
                'zipcode' => $user['address']['zipcode'] ?? '',
                'geo'     => [
                    'lat' => $user['address']['geo']['lat'] ?? '',
                    'lng' => $user['address']['geo']['lng'] ?? '',
                ],
            ],
            'phone'      => $user['phone'] ?? '',
            'website'    => $user['website'] ?? '',
            'company'    => [
                'name'        => $user['company']['name'] ?? '',
                'catchPhrase' => $user['company']['catchPhrase'] ?? '',
                'bs'          => $user['company']['bs'] ?? '',
            ],
        ];

        $this->cache->set($cacheKey, $parsedUser, self::CACHE_EXPIRATION);
        return $parsedUser;
    }
}
