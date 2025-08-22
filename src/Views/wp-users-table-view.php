<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <title>WP User Table</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
        <div class="wp-user-table-container mx-auto mt-10 p-6 bg-white">
            <h1 class="text-base font-bold mb-4 text-center text-gray-800">WP User Table</h1>
            <div class="flex flex-col md:flex-row gap-8">
                <div class="md:w-1/2 w-full">
                    <div class="overflow-x-auto">
                        <table class="wp-user-table min-w-full border-collapse border border-gray-200 rounded-lg text-sm">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">ID</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Name</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Username</th>
                                </tr>
                            </thead>
                            <tbody id="user-table-body">
                                <tr>
                                    <td colspan="8" class="px-4 py-4 text-center text-gray-400 border-b border-gray-200 bg-gray-50">Loading users...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="md:w-1/2 w-full">
                    <div id="user-details-container" class="md:mt-0 mt-8"></div>
                </div>
            </div>
        </div>
        <?php wp_footer(); ?>
    </body>
</html>
