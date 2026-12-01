<?php
/**
 * Hero block renderer.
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
$actions = [];
foreach ((array) get_field('links') as $row) {
    if (!empty($row['link']['url'])) {
        $actions[] = ['acf_link' => $row['link'], 'variant' => $row['variant'] ?: 'default'];
    }
}


if ($title === '') {
    if ($is_preview) {
        $title = __('Hero', 'tailpress');
        $description = __('Add a title to show the hero.', 'tailpress');
        include TAILPRESS_PATH . '/templates/block-preview.php';
    }
    return;
}

echo component('hero', $component_args + [
    'kicker' => (string) get_field('kicker'),
    'title' => $title,
    'description' => (string) get_field('description'),
    'image_id' => (int) get_field('image'),
    'background_image_id' => (int) get_field('background_image'),
    'align' => get_field('align') ?: 'left',
    'actions' => $actions,
]);
