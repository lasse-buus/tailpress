<?php
$opts = ['address', 'mail', 'phone', 'social_fb', 'social_linkedin', 'social_ig'];
$saved = [];
foreach ($opts as $o) { $saved[$o] = get_field($o, 'option'); }
$saved_locations = get_nav_menu_locations();
$saved_desc = get_option('blogdescription');
$menu_id = 0;
$render = static function (): string {
    ob_start();
    get_template_part('partials/site-footer');
    return (string) ob_get_clean();
};

try {
    foreach ($opts as $o) { update_field($o, '', 'option'); }
    update_option('blogdescription', '');

    // No menu assigned.
    set_theme_mod('nav_menu_locations', array_diff_key($saved_locations, ['footer' => 1]));
    $f = $render();
    tp_assert(substr_count($f, '<nav') === 0, 'no menu: no column nav');
    tp_assert_not_contains('grid-cols', $f, 'no menu: brand only, no column template');
    tp_assert_contains(esc_html(get_bloginfo('name')), $f, 'no menu: brand shows site name');
    tp_assert_not_contains('<address', $f, 'no contact: no address');
    tp_assert_not_contains('footer-socials', $f, 'no socials: no list');
    tp_assert_not_contains('<p class="text-sm text-muted-foreground"></p>', $f, 'no empty tagline p');
    tp_assert(!preg_match('/<p[^>]*>\s*<\/p>/', $f), 'no empty p');
    tp_assert_contains(date_i18n('Y'), $f, 'copyright has current year');
    tp_assert_contains('All rights reserved.', $f, 'copyright text');

    // Menu with columns.
    $menu_id = wp_create_nav_menu('TP Footer Render Test');
    $add = function ($title, $parent = 0) use ($menu_id) {
        return wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title' => $title, 'menu-item-url' => 'https://example.com/' . sanitize_title($title),
            'menu-item-status' => 'publish', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent,
        ]);
    };
    $a = $add('A'); $add('A1', $a); $add('A2', $a); $add('B');
    $loc = $saved_locations; $loc['footer'] = $menu_id;
    set_theme_mod('nav_menu_locations', $loc);
    $f = $render();
    tp_assert(substr_count($f, '<h2') === 2, 'two column headings');
    tp_assert(substr_count($f, '<nav') === 2, 'two column navs');
    tp_assert_contains('>A1</a>', $f, 'A1 link');
    tp_assert_contains('>A2</a>', $f, 'A2 link');
    tp_assert(substr_count($f, '<ul') === 1, 'only column A has a ul');
    tp_assert_contains('md:grid-cols-2 lg:grid-cols-[2fr_repeat(2,minmax(0,1fr))]', $f, 'two columns: grid template rendered');

    // Grid classes per column count.
    tp_assert(tailpress_footer_grid_classes(0) === ['grid' => '', 'brand' => ''], 'grid: 0 columns has no column template');
    tp_assert(tailpress_footer_grid_classes(2)['grid'] === 'md:grid-cols-2 lg:grid-cols-[2fr_repeat(2,minmax(0,1fr))]', 'grid: 2 columns');
    tp_assert(tailpress_footer_grid_classes(4)['grid'] === 'md:grid-cols-2 lg:grid-cols-[2fr_repeat(4,minmax(0,1fr))]', 'grid: 4 columns');
    tp_assert(tailpress_footer_grid_classes(7)['grid'] === tailpress_footer_grid_classes(4)['grid'], 'grid: 5+ columns wrap in rows of four');
    tp_assert(tailpress_footer_grid_classes(7)['brand'] === 'lg:row-span-2', 'grid: 5+ brand spans rows');
    tp_assert_not_contains('auto-fit', (string) file_get_contents(get_template_directory() . '/partials/site-footer.php'), 'footer: no invalid auto-fit template');

    // Contact.
    update_field('mail', 'hi@example.com', 'option');
    $f = $render();
    tp_assert_contains('<address', $f, 'address element');
    tp_assert(substr_count($f, 'href="mailto:') === 1, 'one mailto link');
    tp_assert_not_contains('tel:', $f, 'no tel link');

    // Socials.
    update_field('social_ig', 'https://instagram.com/x', 'option');
    $f = $render();
    tp_assert_contains('footer-socials', $f, 'socials list');
    tp_assert(substr_count($f, 'target="_blank"') === 1, 'one external social link');
    tp_assert_contains('rel="noopener noreferrer"', $f, 'rel on external');
    tp_assert_contains('<span class="sr-only">Instagram</span>', $f, 'sr-only label');

    // Tagline.
    update_option('blogdescription', 'Our tagline here');
    tp_assert_contains('Our tagline here', $render(), 'tagline renders');

    foreach (['partials/site-footer.php', 'footer.php'] as $file) {
        tp_assert(!preg_match('/#[0-9a-fA-F]{3,8}\b|\b(rgb|hsl|oklch)a?\(/', (string) file_get_contents(get_template_directory() . '/' . $file)), "{$file} has no hardcoded colours");
    }

    // Built CSS has the column templates (valid tracks, no auto-fit).
    $built = (string) file_get_contents(get_template_directory() . '/dist/styles/main.min.css');
    foreach ([1, 2, 3, 4] as $n) {
        tp_assert(preg_match('/grid-template-columns:\s*2fr repeat\(' . $n . ',\s*minmax\(0,\s*1fr\)\)/', $built) === 1, "built css has {$n}-column footer template");
    }
    tp_assert_contains('.lg\\:row-span-2', $built, 'built css has lg:row-span-2');

    // Admin bar offset.
    $css = (string) file_get_contents(get_template_directory() . '/assets/styles/main.css');
    tp_assert_contains('--wp-admin--admin-bar--height', $css, 'main.css offsets for admin bar');
} finally {
    foreach ($saved as $o => $v) { update_field($o, $v, 'option'); }
    set_theme_mod('nav_menu_locations', $saved_locations);
    update_option('blogdescription', $saved_desc);
    if ($menu_id) { wp_delete_nav_menu($menu_id); }
}
