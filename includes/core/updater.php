<?php
/**
 * Theme updates from GitHub releases.
 *
 * Each release (see .github/workflows/release.yml) attaches tailpress.zip.
 * WordPress offers it as a normal theme update under Dashboard → Updates.
 *
 * @package TailPress
 */

const TAILPRESS_RELEASES_API = 'https://api.github.com/repos/lasse-buus/tailpress/releases/latest';
const TAILPRESS_RELEASE_ASSET = 'tailpress.zip';

/**
 * Latest published release, cached. Null when GitHub is unreachable or the release has no theme zip.
 *
 * @return array{version: string, package: string, url: string}|null
 */
function tailpress_latest_release(bool $force = false): ?array
{
    $cached = $force ? false : get_site_transient('tailpress_latest_release');
    if (is_array($cached)) {
        return $cached ?: null;
    }

    $release = null;
    $response = wp_remote_get(TAILPRESS_RELEASES_API, [
        'timeout' => 10,
        'headers' => ['Accept' => 'application/vnd.github+json'],
    ]);
    if (wp_remote_retrieve_response_code($response) === 200) {
        $body = json_decode(wp_remote_retrieve_body($response), true);
        foreach ((array) ($body['assets'] ?? []) as $asset) {
            if (($asset['name'] ?? '') === TAILPRESS_RELEASE_ASSET && !empty($asset['browser_download_url'])) {
                $release = [
                    'version' => ltrim((string) ($body['tag_name'] ?? ''), 'vV'),
                    'package' => (string) $asset['browser_download_url'],
                    'url' => (string) ($body['html_url'] ?? ''),
                ];
                break;
            }
        }
    }

    // WordPress already decides how often to check (twice a day, hourly on the Themes page).
    // This short cache only stops repeat calls within one check, well under GitHub's
    // unauthenticated limit of 60 requests an hour.
    set_site_transient('tailpress_latest_release', $release ?? [], 15 * MINUTE_IN_SECONDS);

    return $release;
}

add_filter('pre_set_site_transient_update_themes', function ($transient) {
    if (!is_object($transient)) {
        return $transient;
    }

    $slug = get_template();
    $theme = wp_get_theme($slug);
    $current = (string) $theme->get('Version');
    $release = tailpress_latest_release(!empty($_GET['force-check']));
    if (!$release || $release['version'] === '') {
        return $transient;
    }

    $item = [
        'theme' => $slug,
        'new_version' => $release['version'],
        'url' => $release['url'],
        'package' => $release['package'],
        'requires' => (string) $theme->get('RequiresWP'),
        'requires_php' => (string) $theme->get('RequiresPHP'),
    ];

    if (version_compare($release['version'], $current, '>')) {
        $transient->response[$slug] = $item;
        unset($transient->no_update[$slug]);
    } else {
        // Listing it as up to date lets WordPress show the auto-update toggle.
        $transient->no_update[$slug] = $item;
        unset($transient->response[$slug]);
    }

    return $transient;
});

/**
 * The zip unpacks to tailpress/. Keep the folder the site already uses (e.g. TailPress/),
 * so the update replaces it instead of installing a second copy next to it.
 */
add_filter('upgrader_source_selection', function ($source, $remote_source, $upgrader, $hook_extra = []) {
    $slug = get_template();
    if (is_wp_error($source) || ($hook_extra['theme'] ?? null) !== $slug) {
        return $source;
    }

    $target = trailingslashit($remote_source) . $slug;
    if (untrailingslashit($source) === $target) {
        return $source;
    }

    // Go through a temporary name: on case-insensitive disks tailpress/ and TailPress/ are the same path.
    global $wp_filesystem;
    $staging = trailingslashit($remote_source) . 'tailpress-update-staging';
    if (
        !$wp_filesystem
        || !$wp_filesystem->move(untrailingslashit($source), $staging)
        || !$wp_filesystem->move($staging, $target)
    ) {
        return new WP_Error('tailpress_rename_failed', __('Could not prepare the TailPress update folder.', 'tailpress'));
    }

    return trailingslashit($target);
}, 10, 4);
