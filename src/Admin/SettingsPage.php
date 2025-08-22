<?php
    namespace WpUserTable\Admin;

    class SettingsPage
    {
        public function __construct()
        {
            add_action('admin_menu', [$this, 'addMenu']);
            add_action('admin_init', [$this, 'registerSettings']);
        }

        public function addMenu()
        {
            add_options_page(
                'WP User Table Settings',
                'WP User Table',
                'manage_options',
                'wp-user-table-settings',
                [$this, 'renderPage']
            );
        }

        public function registerSettings()
        {
            register_setting('wp_user_table_settings', 'wp_user_table_endpoint_slug', [
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_title',
                'default'           => 'my-lovely-users-table',
            ]);
        }

        public function renderPage()
        {
        ?>
        <div class="wrap">
            <h1>WP User Table Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('wp_user_table_settings'); ?>
                <?php do_settings_sections('wp_user_table_settings'); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Endpoint Slug</th>
                        <td>
                            <input type="text" name="wp_user_table_endpoint_slug" value="<?php echo esc_attr(get_option('wp_user_table_endpoint_slug', 'my-lovely-users-table')); ?>" />
                            <p class="description">Set the URL slug for the user table endpoint.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
            }
        }