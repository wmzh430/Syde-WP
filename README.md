# WP User Table

A WordPress plugin that displays a table of users fetched from an external API.

## Features

- Default endpoint: `<wordpress-url>/my-lovely-users-table/`
- Fetches user data from [https://jsonplaceholder.typicode.com/users](https://jsonplaceholder.typicode.com/users)
- Fetches user details from [https://jsonplaceholder.typicode.com/users/<id>](https://jsonplaceholder.typicode.com/users/1)
- Caches API responses for 1 hour
- Dynamic frontend with vanilla JavaScript

## Installation

1. Clone/download to `wp-content/plugins/wp-user-table/`
2. Run `composer install`
3. Activate in WordPress admin
4. Rebuild permalinks:
  - Navigate to **Settings > Permalinks** in the WordPress admin panel.
  - Click **Save Changes** without modifying any settings to flush rewrite rules.

## Usage

### Accessing the User Table

- Visit: `<wordpress-url>/my-lovely-users-table/`
- You will see a table listing users fetched from the external API.

### Viewing User Details

- Click on any user row in the table to view detailed information about that user.
- Details are loaded dynamically via AJAX and displayed below the table.

### Troubleshooting

If you see a 404 error at `/my-lovely-users-table/`:

1. Ensure the plugin is activated.
2. Go to **Settings > Permalinks** and click **Save Changes** to flush rewrite rules.
3. Clear any caching plugins or server cache.
4. Make sure your web server supports rewrite (mod_rewrite).
5. If local, restart your web server.

## License

MIT License
