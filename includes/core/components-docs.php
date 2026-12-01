<?php
/**
 * Components docs registry and code generator.
 *
 * @package TailPress
 */

if (!function_exists('tailpress_components_discover')) {
    /**
     * Read `<base>/<slug>/<slug>-docs.php` files into docs arrays keyed by slug, sorted by title.
     *
     * @return array<string, array>
     */
    function tailpress_components_discover(string $base): array
    {
        $entries = [];
        foreach (glob(rtrim($base, '/') . '/*/*-docs.php') ?: [] as $file) {
            $slug = basename(dirname($file));
            if (basename($file) !== "{$slug}-docs.php") {
                continue;
            }
            $docs = include $file;
            if (!is_array($docs)) {
                continue;
            }
            $entries[$slug] = $docs + ['title' => $slug, 'description' => '', 'block' => null, 'args' => [], 'examples' => []];
            $entries[$slug]['slug'] = $slug;
        }
        uasort($entries, fn($a, $b) => strcasecmp((string) $a['title'], (string) $b['title']));
        return $entries;
    }
}

if (!function_exists('tailpress_components_registry')) {
    /** @return array<string, array> */
    function tailpress_components_registry(): array
    {
        static $registry = null;
        if ($registry === null) {
            $registry = tailpress_components_discover(get_template_directory() . '/partials/components');
        }
        return $registry;
    }
}

if (!function_exists('tailpress_components_example_image_id')) {
    function tailpress_components_example_image_id(): int
    {
        $ids = get_posts([
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'post_mime_type' => 'image',
            'posts_per_page' => 1,
            'orderby' => 'date',
            'order' => 'DESC',
            'fields' => 'ids',
        ]);
        return $ids ? (int) $ids[0] : 0;
    }
}

if (!function_exists('tailpress_components_resolve_example')) {
    function tailpress_components_resolve_example(array $args): array
    {
        foreach ($args as $key => $value) {
            if (is_array($value)) {
                $args[$key] = tailpress_components_resolve_example($value);
            } elseif ($value === '{{example_image}}') {
                $args[$key] = tailpress_components_example_image_id();
            }
        }
        return $args;
    }
}

if (!function_exists('tailpress_components_export_value')) {
    function tailpress_components_export_value($value, int $depth): string
    {
        if (is_array($value)) {
            return tailpress_components_export($value, $depth);
        }
        if ($value === '{{example_image}}') {
            return 'get_post_thumbnail_id()';
        }
        if (is_string($value)) {
            return "'" . str_replace(['\\', "'"], ['\\\\', "\\'"], $value) . "'";
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if ($value === null) {
            return 'null';
        }
        return var_export($value, true);
    }
}

if (!function_exists('tailpress_components_export')) {
    function tailpress_components_export(array $args, int $depth = 1): string
    {
        if ($args === []) {
            return '[]';
        }
        $indent = str_repeat('    ', $depth);
        $list = array_is_list($args);
        $lines = [];
        foreach ($args as $key => $value) {
            $prefix = $list ? '' : tailpress_components_export_value((string) $key, $depth) . ' => ';
            if (!$list && is_int($key)) {
                $prefix = $key . ' => ';
            }
            $lines[] = $indent . $prefix . tailpress_components_export_value($value, $depth + 1) . ',';
        }
        return "[\n" . implode("\n", $lines) . "\n" . str_repeat('    ', $depth - 1) . ']';
    }
}

if (!function_exists('tailpress_components_code')) {
    function tailpress_components_code(string $slug, array $args): string
    {
        return "<?php echo component('{$slug}', " . tailpress_components_export($args) . '); ?>';
    }
}

if (!function_exists('tailpress_components_page_view')) {
    /**
     * Render the Components page body (overview, or one component's detail).
     * Unknown or malformed slugs fall back to the overview.
     */
    function tailpress_components_page_view(?string $slug): string
    {
        $registry = tailpress_components_registry();
        $slug = $slug === null ? '' : sanitize_key($slug);
        $current = isset($registry[$slug]) ? $slug : null;
        $entry = $current !== null ? $registry[$current] : null;
        $page_url = get_permalink() ?: home_url('/');

        ob_start();
        include get_template_directory() . '/partials/components-page/' . ($entry ? 'detail' : 'overview') . '.php';
        return (string) ob_get_clean();
    }
}
