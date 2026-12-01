<?php
$saved = ['logo' => get_field('logo', 'option'), 'header_cta' => get_field('header_cta', 'option')];
$render = static function (): string {
    ob_start();
    get_template_part('partials/site-header');
    return (string) ob_get_clean();
};
$temp_att = 0;

$head_src = (string) file_get_contents(get_template_directory() . '/header.php');
tp_assert(
    strpos($head_src, "classList.add('js')") !== false && strpos($head_src, "classList.add('js')") < strpos($head_src, 'wp_head()'),
    'js class is set inline in <head> before styles apply (no menu flash)'
);

try {
    update_field('logo', '', 'option');
    update_field('header_cta', '', 'option');
    $h = $render();
    tp_assert_contains(esc_html(get_bloginfo('name')), $h, 'no logo: site name shown');
    tp_assert_not_contains('<img src="data', $h, 'no logo: no inline logo');
    tp_assert_not_contains('component-button', $h, 'no cta: no button component');
    tp_assert(substr_count($h, 'data-theme-toggle') === 1, 'exactly one theme toggle');
    foreach (['id="site-menu"', 'data-menu-backdrop', 'aria-controls="site-menu"', 'sticky'] as $needle) {
        tp_assert_contains($needle, $h, "header has {$needle}");
    }

    $up = wp_upload_bits('tp-header-test.png', null, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='));
    if (empty($up['error'])) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $temp_att = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => 'tp-header-test', 'post_status' => 'inherit'], $up['file']);
        wp_update_attachment_metadata($temp_att, wp_generate_attachment_metadata($temp_att, $up['file']));
        update_field('logo', $temp_att, 'option');
        tp_assert_contains('<img', $render(), 'logo: img rendered');
    } else {
        echo "SKIP: cannot create attachment\n";
    }

    update_field('header_cta', ['url' => 'https://example.com', 'title' => 'Get in touch', 'target' => '_blank'], 'option');
    $h = $render();
    tp_assert_contains('component-button', $h, 'cta: button rendered');
    tp_assert_contains('rel="noopener noreferrer"', $h, 'cta: rel set');
    tp_assert(substr_count($h, 'Get in touch') >= 1, 'cta: label present');
} finally {
    update_field('logo', $saved['logo'] ?: '', 'option');
    update_field('header_cta', $saved['header_cta'] ?: '', 'option');
    if ($temp_att) {
        wp_delete_attachment($temp_att, true);
    }
}

$hardcoded = '/\b(slate|gray|zinc|neutral)-\d{2,3}\b|!text-|(?<!&)#[0-9a-fA-F]{3,6}\b/';
foreach (['partials/site-header.php', 'header.php'] as $file) {
    tp_assert(!preg_match($hardcoded, file_get_contents(get_template_directory() . "/{$file}")), "{$file} has no hardcoded colours");
}

// Walker: sub-menus are not server-hidden (JS owns the collapsed state; no-JS keeps them reachable).
$walker_menu = wp_create_nav_menu('TP Walker Test ' . wp_generate_password(6, false));
try {
    $walker_add = static function (string $title, int $parent = 0) use ($walker_menu): int {
        return (int) wp_update_nav_menu_item($walker_menu, 0, [
            'menu-item-title' => $title, 'menu-item-url' => 'https://example.com/' . sanitize_title($title),
            'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent,
        ]);
    };
    $p = $walker_add('Parent');
    $c = $walker_add('Child', $p);
    $walker_add('Grandchild', $c);
    $nav = (string) wp_nav_menu(['menu' => $walker_menu, 'container' => false, 'menu_class' => 'site-menu-list', 'depth' => 3, 'echo' => false, 'fallback_cb' => false, 'walker' => new TailPress_Nav_Walker()]);
    tp_assert(substr_count($nav, 'class="sub-menu"') === 2, 'walker: two nested sub-menus');
    tp_assert(!preg_match('/<ul[^>]*class="sub-menu"[^>]*\bhidden\b/', $nav), 'walker: no hidden attribute on .sub-menu');
    tp_assert(preg_match('/aria-expanded="false" aria-controls="submenu-' . $p . '"[^>]*>.*?<\/button>\s*<ul id="submenu-' . $p . '"/s', $nav) === 1, 'walker: sub-menu directly follows its toggle');
} finally {
    wp_delete_nav_menu($walker_menu);
}

$css = (string) file_get_contents(get_template_directory() . '/assets/styles/main.css');
tp_assert_not_contains('.sub-menu[hidden]', $css, 'main.css: no dead [hidden] sub-menu overrides');
tp_assert_contains('html.js .site-menu-list .sub-menu', $css, 'main.css: sub-menus collapse only under .js');
