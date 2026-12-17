<?php
$tp_slug = get_template();
$tp_version = (string) wp_get_theme($tp_slug)->get('Version');
$tp_release_body = null;
$tp_http_calls = 0;

$tp_mock_http = function ($pre, $args, $url) use (&$tp_release_body, &$tp_http_calls) {
    if ($url !== TAILPRESS_RELEASES_API) {
        return $pre;
    }
    $tp_http_calls++;
    if ($tp_release_body === null) {
        return ['response' => ['code' => 500, 'message' => 'err'], 'body' => '', 'headers' => [], 'cookies' => []];
    }

    return ['response' => ['code' => 200, 'message' => 'OK'], 'body' => wp_json_encode($tp_release_body), 'headers' => [], 'cookies' => []];
};
add_filter('pre_http_request', $tp_mock_http, 10, 3);

$tp_check = function () {
    delete_site_transient('tailpress_latest_release');
    $transient = (object) ['response' => [], 'no_update' => [], 'checked' => []];

    return apply_filters('pre_set_site_transient_update_themes', $transient);
};

// Newer release → update offered with the release zip.
$tp_release_body = [
    'tag_name' => 'v99.0.0',
    'html_url' => 'https://github.com/lasse-buus/tailpress/releases/tag/v99.0.0',
    'assets' => [
        ['name' => 'source.tar.gz', 'browser_download_url' => 'https://example.test/source.tar.gz'],
        ['name' => 'tailpress.zip', 'browser_download_url' => 'https://example.test/tailpress.zip'],
    ],
];
$t = $tp_check();
tp_assert(($t->response[$tp_slug]['new_version'] ?? '') === '99.0.0', 'newer release offered as update');
tp_assert(($t->response[$tp_slug]['package'] ?? '') === 'https://example.test/tailpress.zip', 'update package is the release zip');
tp_assert(!isset($t->no_update[$tp_slug]), 'not listed as up to date when update exists');

// Second check within the cache window does not call GitHub again.
$tp_calls_before = $tp_http_calls;
apply_filters('pre_set_site_transient_update_themes', (object) ['response' => [], 'no_update' => []]);
tp_assert($tp_http_calls === $tp_calls_before, 'release lookup is cached');

// Same version → up to date.
$tp_release_body['tag_name'] = 'v' . $tp_version;
$t = $tp_check();
tp_assert(!isset($t->response[$tp_slug]), 'same version is not an update');
tp_assert(isset($t->no_update[$tp_slug]), 'same version listed as up to date');

// Release without the zip, or GitHub down → no change.
$tp_release_body = ['tag_name' => 'v99.0.0', 'assets' => []];
$t = $tp_check();
tp_assert(!isset($t->response[$tp_slug]) && !isset($t->no_update[$tp_slug]), 'release without zip ignored');
$tp_release_body = null;
$t = $tp_check();
tp_assert(!isset($t->response[$tp_slug]), 'GitHub error offers no update');

remove_filter('pre_http_request', $tp_mock_http, 10);
delete_site_transient('tailpress_latest_release');

// Unpacked tailpress/ is renamed to the installed folder name.
require_once ABSPATH . 'wp-admin/includes/file.php';
WP_Filesystem();
$tp_remote = trailingslashit(get_temp_dir()) . 'tp-update-' . wp_generate_password(6, false);
wp_mkdir_p($tp_remote . '/tailpress');
file_put_contents($tp_remote . '/tailpress/style.css', '/* test */');
$tp_source = apply_filters('upgrader_source_selection', $tp_remote . '/tailpress/', $tp_remote, null, ['theme' => $tp_slug]);
tp_assert($tp_source === trailingslashit($tp_remote . '/' . $tp_slug), 'update folder renamed to installed slug');
tp_assert(is_file($tp_remote . '/' . $tp_slug . '/style.css'), 'renamed folder keeps files');
$tp_other = apply_filters('upgrader_source_selection', $tp_remote . '/x/', $tp_remote, null, ['theme' => 'twentytwentyfour']);
tp_assert($tp_other === $tp_remote . '/x/', 'other themes untouched');
$GLOBALS['wp_filesystem']->delete($tp_remote, true);

// File editors are off.
$tp_admins = get_users(['role' => 'administrator', 'number' => 1, 'fields' => 'ID']);
if ($tp_admins) {
    foreach (['edit_themes', 'edit_plugins', 'edit_files'] as $cap) {
        tp_assert(!user_can((int) $tp_admins[0], $cap), "admin cannot {$cap}");
    }
    tp_assert(user_can((int) $tp_admins[0], 'update_themes'), 'admin can still update themes');
}

// "Check again" (force-check) skips the cached answer.
add_filter('pre_http_request', $tp_mock_http, 10, 3);
$tp_release_body = [
    'tag_name' => 'v99.0.0',
    'html_url' => 'https://example.test/r',
    'assets' => [['name' => 'tailpress.zip', 'browser_download_url' => 'https://example.test/tailpress.zip']],
];
set_site_transient('tailpress_latest_release', ['version' => $tp_version, 'package' => 'https://example.test/old.zip', 'url' => ''], HOUR_IN_SECONDS);
$t = apply_filters('pre_set_site_transient_update_themes', (object) ['response' => [], 'no_update' => []]);
tp_assert(!isset($t->response[$tp_slug]), 'cached answer used without force-check');
$_GET['force-check'] = '1';
$t = apply_filters('pre_set_site_transient_update_themes', (object) ['response' => [], 'no_update' => []]);
unset($_GET['force-check']);
tp_assert(($t->response[$tp_slug]['new_version'] ?? '') === '99.0.0', 'force-check fetches the latest release');
remove_filter('pre_http_request', $tp_mock_http, 10);
delete_site_transient('tailpress_latest_release');
