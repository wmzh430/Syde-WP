<?php
/*
Plugin Name: WP User Table
Description: Display WordPress users in a table. Plugin developed for test submission to Eddy.
Version: 1.0
Author: CodeGear
License: GPLv2 or later
Requires PHP: 8.0
*/
// Main plugin class
namespace WpUserTable;

defined('ABSPATH') or die('No script kiddies please!');

// Autoload classes using Composer
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

require_once __DIR__ . '/src/Admin/SettingsPage.php';
require_once __DIR__ . '/src/Services/UsersTableService.php';
require_once __DIR__ . '/src/Cache/CacheManager.php';
require_once __DIR__ . '/src/Data/UserApi.php';

// Activation/Deactivation hooks
register_activation_hook(__FILE__, function () {
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});

class Plugin
{
    public function __construct()
    {
        // Plugin initialization code here
    }
}

// Initialize plugin
add_action('plugins_loaded', function () {
    new \WpUserTable\Plugin();
    new \WpUserTable\Services\UsersTableService();
    if (is_admin()) {
        new \WpUserTable\Admin\SettingsPage();
    }
});

// Enqueue JS and localize admin_url for AJAX
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'wp-user-table-js',
        plugins_url('assets/js/wp-user-table.js', __FILE__),
        ['jquery'],
        null,
        true
    );
    wp_localize_script('wp-user-table-js', 'WPUserTable', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
});


add_action('wp_ajax_wp_user_table_get_users', function () {
    $cache = new \WpUserTable\Cache\CacheManager();
    $api   = new \WpUserTable\Data\UserApi($cache);
    $users = $api->getUsers();
    if (empty($users)) {
        wp_send_json_error(['message' => 'No users found.']);
    }
    wp_send_json_success(['users' => $users]);
});

add_action('wp_ajax_wp_user_table_get_user', function () {
    $cache = new \WpUserTable\Cache\CacheManager();
    $api   = new \WpUserTable\Data\UserApi($cache);
    
    $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    if ($userId <= 0) {
        wp_send_json_error(['message' => 'Invalid user ID.']);
    }
    
    $user = $api->getUser($userId);
    if (empty($user)) {
        wp_send_json_error(['message' => 'User not found.']);
    }
    
    wp_send_json_success(['user' => $user]);
});
