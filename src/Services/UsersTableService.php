<?php
namespace WpUserTable\Services;

class UsersTableService
{
    private const OPTION_NAME      = 'wp_user_table_endpoint_slug';
    private const DEFAULT_ENDPOINT = 'my-lovely-users-table';
    private const QUERY_VAR        = 'wp_user_table_endpoint';

    private $endpoint;

    public function __construct()
    {
        $this->endpoint = get_option(self::OPTION_NAME, self::DEFAULT_ENDPOINT);

        add_action('init', [$this, 'addRewriteRule']);
        add_filter('query_vars', [$this, 'addQueryVar']);
        add_action('template_redirect', [$this, 'handleTemplate']);
    }

    public function addRewriteRule()
    {
        add_rewrite_rule('^' . $this->endpoint . '/?$', 'index.php?' . self::QUERY_VAR . '=1', 'top');
    }

    public function addQueryVar($vars)
    {
        $vars[] = self::QUERY_VAR;
        return $vars;
    }

    public function handleTemplate()
    {
        error_log('handleTemplate called: ' . get_query_var(self::QUERY_VAR));
        if (get_query_var(self::QUERY_VAR) !== '1') {
            return;
        }

        wp_enqueue_script(
            'wp-user-table-js',
            plugins_url('assets/js/wp-user-table.js', dirname(__DIR__, 2) . '/wp-user-table.php'),
            ['jquery'],
            null,
            true
        );
        wp_localize_script(
            'wp-user-table-js',
            'WPUserTable',
            ['ajax_url' => admin_url('admin-ajax.php')]
        );

        $template = plugin_dir_path(dirname(__DIR__)) . 'src/Views/wp-users-table-view.php';
        if (file_exists($template)) {
            include $template;
            exit;
        } else {
            echo '<div class="wp-user-table-error">Template not found.</div>' . $template;
            exit;
        }
    }
}
