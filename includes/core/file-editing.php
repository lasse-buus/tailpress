<?php
/**
 * Code ships from the repository only: turn off the theme and plugin file editors in wp-admin.
 * Same effect as DISALLOW_FILE_EDIT, without needing it in every site's wp-config.php.
 *
 * @package TailPress
 */

add_filter('map_meta_cap', function (array $caps, string $cap): array {
    return in_array($cap, ['edit_themes', 'edit_plugins', 'edit_files'], true) ? ['do_not_allow'] : $caps;
}, 10, 2);
