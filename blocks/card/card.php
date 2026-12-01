<?php
/**
 * Card block renderer.
 *
 * Variables available: array $attributes (ACF block settings incl. anchor, className), string $content, bool $is_preview.
 *
 * @package TailPress
 */

$component_args = array_filter([
    'id' => (string) ($attributes['anchor'] ?? ''),
    'class' => (string) ($attributes['className'] ?? ''),
], static fn(string $v): bool => $v !== '');

$title = (string) get_field('title');
$link = get_field('link');

if ($title === '') {
    if ($is_preview) {
        $title = __('Card', 'tailpress');
        $description = __('Add a title to show the card.', 'tailpress');
        include TAILPRESS_PATH . '/templates/block-preview.php';
    }
    return;
}

echo component('card', $component_args + [
    'image_id' => (int) get_field('image'),
    'title' => $title,
    'description' => (string) get_field('description'),
    'button' => !empty($link['url']) ? ['acf_link' => $link, 'variant' => 'outline'] : null,
]);
