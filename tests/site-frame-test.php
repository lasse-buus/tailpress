<?php
$opts = ['logo', 'header_cta', 'address', 'mail', 'phone'];
$saved = [];
foreach ($opts as $o) { $saved[$o] = get_field($o, 'option'); }
$saved_locations = get_nav_menu_locations();
$temp_att = 0;
$menu_id = 0;
$attach_ids = [];

try {
    // Logo
    update_field('logo', '', 'option');
    tp_assert(tailpress_site_logo() === '', 'no logo: empty string');

    $up = wp_upload_bits('tp-frame-test.png', null, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGP4z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='));
    if (empty($up['error'])) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $temp_att = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => 'tp-frame-test', 'post_status' => 'inherit'], $up['file']);
        wp_update_attachment_metadata($temp_att, wp_generate_attachment_metadata($temp_att, $up['file']));
        update_field('logo', $temp_att, 'option');
        $html = tailpress_site_logo('h-8');
        tp_assert_contains('<img', $html, 'logo renders img');
        tp_assert_contains('alt="', $html, 'logo has alt');
        tp_assert_contains('h-8', $html, 'logo class applied');
        tp_assert_contains('alt="' . esc_attr(get_bloginfo('name')) . '"', $html, 'empty alt falls back to site name');
    } else {
        echo "SKIP: cannot create attachment\n";
    }

    // Header CTA
    update_field('header_cta', '', 'option');
    tp_assert(tailpress_header_cta() === null, 'cta unset: null');
    update_field('header_cta', ['url' => '', 'title' => 'x', 'target' => ''], 'option');
    tp_assert(tailpress_header_cta() === null, 'cta empty url: null');
    update_field('header_cta', ['url' => 'https://example.com', 'title' => 'Go', 'target' => ''], 'option');
    $cta = tailpress_header_cta();
    tp_assert(is_array($cta) && $cta['url'] === 'https://example.com', 'cta returned when url set');

    // Footer columns
    set_theme_mod('nav_menu_locations', array_diff_key($saved_locations, ['footer' => 1]));
    tp_assert(tailpress_footer_columns() === [], 'no footer menu: empty');
    $menu_id = wp_create_nav_menu('TP Footer Test');
    $add = function ($title, $parent = 0) use ($menu_id) {
        return wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $title, 'menu-item-url' => 'https://example.com/' . sanitize_title($title),
            'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent,
        ]);
    };
    $a = $add('A'); $add('A1', $a); $add('A2', $a); $add('B');
    $loc = $saved_locations; $loc['footer'] = $menu_id;
    set_theme_mod('nav_menu_locations', $loc);
    $cols = tailpress_footer_columns();
    tp_assert(count($cols) === 2, 'two footer columns');
    tp_assert(($cols[0]['title'] ?? '') === 'A' && ($cols[1]['title'] ?? '') === 'B', 'columns in order');
    tp_assert(count($cols[0]['links'] ?? []) === 2, 'A has 2 links');
    tp_assert(($cols[0]['links'][0]['title'] ?? '') === 'A1' && ($cols[0]['links'][1]['title'] ?? '') === 'A2', 'A links in order');
    tp_assert(($cols[1]['links'] ?? null) === [], 'B has no links');

    // Contact
    foreach (['address', 'mail', 'phone'] as $o) { update_field($o, '', 'option'); }
    tp_assert(tailpress_contact_details() === [], 'no contact: empty');
    update_field('mail', 'hi@example.com', 'option');
    $c = tailpress_contact_details();
    tp_assert(count($c) === 1 && $c[0]['type'] === 'mail', 'only mail');
    tp_assert(strpos((string) $c[0]['href'], 'mailto:') === 0, 'mail href mailto:');
    update_field('mail', '', 'option');
    update_field('phone', '+45 12 34 56 78', 'option');
    $c = tailpress_contact_details();
    tp_assert(($c[0]['href'] ?? '') === 'tel:+4512345678', 'phone href stripped');
    update_field('phone', '', 'option');
    update_field('address', 'Street 1', 'option');
    $c = tailpress_contact_details();
    tp_assert(($c[0]['type'] ?? '') === 'address' && $c[0]['href'] === null, 'address has null href');
} finally {
    foreach ($saved as $o => $v) { update_field($o, $v, 'option'); }
    set_theme_mod('nav_menu_locations', $saved_locations);
    if ($menu_id) { wp_delete_nav_menu($menu_id); }
    if ($temp_att) { wp_delete_attachment($temp_att, true); }
}
