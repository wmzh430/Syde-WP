document.addEventListener('DOMContentLoaded', function () {
    const userRowTemplate = Handlebars.compile(document.getElementById('user-row-template').innerHTML);
    const userDetailsTemplate = Handlebars.compile(document.getElementById('user-details-template').innerHTML);

    const userTableBody = document.getElementById('user-table-body');
    fetch(WPUserTable.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            action: 'wp_user_table_get_users'
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.users) {
                const users = data.data.users;
                if (users.length === 0) {
                    userTableBody.innerHTML = '<tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">No users found.</td></tr>';
                    return;
                }
                userTableBody.innerHTML = users.map(user => userRowTemplate(user)).join('');
                attachUserLinkHandlers();
                const firstUserLink = document.querySelector('.user-link');
                if (firstUserLink) {
                    firstUserLink.click();
                }
            } else {
                userTableBody.innerHTML = '<tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">No users found.</td></tr>';
            }
        })
        .catch(() => {
            userTableBody.innerHTML = '<tr><td colspan="3" class="px-4 py-2 text-center text-red-500">Error loading users.</td></tr>';
        });

    function attachUserLinkHandlers() {
        document.querySelectorAll('.user-link').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const userId = this.getAttribute('data-user-id');
                if (!userId) return;

                document.querySelectorAll('.wp-user-table tr').forEach(function (row) {
                    row.classList.remove('font-bold', 'bg-blue-50');
                });
                const selectedRow = this.closest('tr');
                if (selectedRow) {
                    selectedRow.classList.add('font-bold', 'bg-blue-50');
                }

                const detailsContainer = document.getElementById('user-details-container');
                detailsContainer.textContent = 'Loading...';

                fetch(WPUserTable.ajax_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        action: 'wp_user_table_get_user',
                        user_id: userId
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data && data.data.user) {
                            const user = data.data.user;
                            detailsContainer.innerHTML = userDetailsTemplate(user);
                        } else {
                            detailsContainer.textContent = data.data?.message || 'User details not found.';
                        }
                    })
                    .catch(() => {
                        detailsContainer.textContent = 'An error occurred while fetching user details.';
                    });
            });
        });
    }
});