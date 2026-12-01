<?php
$saved = ['logo' => get_field('logo', 'option'), 'header_cta' => get_field('header_cta', 'option')];
$render = static function (): string {
    ob_start();
    get_template_part('partials/site-header');
    return (string) ob_get_clean();
};
$temp_att = 0;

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
