<?php
/**
 * Hero component config.
 *
 * @var ComponentArgs $args
 */

$args->add_option_default('align', 'left');
$args->add_option_default('title_level', 1);
$args->add_option_default('image_size', 'full');
$args->add_option_default('actions', []);

$args->mark_as_option('kicker');
$args->mark_as_option('title');
$args->mark_as_option('description');
$args->mark_as_option('title_level');
$args->mark_as_option('background_image_id');
$args->mark_as_option('image_id');
$args->mark_as_option('image');
$args->mark_as_option('image_size');
$args->mark_as_option('actions');
$args->mark_as_option('align');

$hero_image_id = component_image_id($args->get('image_id'));
if ($hero_image_id === 0) {
    $hero_image_id = component_image_id($args->get('image'));
}
if ($hero_image_id > 0) {
    $args->set('image_id', $hero_image_id);
}

$background_image_id = component_image_id($args->get('background_image_id'));
$has_background = false;
if ($background_image_id > 0) {
    $bg_url = wp_get_attachment_image_url($background_image_id, 'full');
    if (is_string($bg_url) && $bg_url !== '') {
        // Keep the URL inside a quoted url("…"): encode characters that could break out of it.
        $bg_url = esc_url_raw(strtr(trim($bg_url), ['"' => '%22', '\\' => '%5C', '(' => '%28', ')' => '%29', "'" => '%27', ' ' => '%20', "\t" => '%09', "\n" => '%0A', "\r" => '%0D']));
        if ($bg_url !== '') {
            $has_background = true;
            $existing_style = $args->get('style', []);
            $bg_style = 'url("' . $bg_url . '")';
            $args->add_default_class('bg-cover bg-center');
            if (is_array($existing_style)) {
                $args->set('style', ['background-image' => $bg_style] + $existing_style);
            } else {
                $args->set('style', trim(trim((string) $existing_style) . '; background-image: ' . $bg_style, '; '));
            }
        }
    }
}
$args->set('has_background', $has_background);
$args->mark_as_option('has_background');

$args->add_default_class([
    'component-hero',
    'component-hero--align-' . sanitize_html_class((string) $args->get('align')),
    'py-12 lg:py-20 text-foreground',
    (string) $args->get('align') === 'center' ? 'text-center' : 'text-left',
]);
