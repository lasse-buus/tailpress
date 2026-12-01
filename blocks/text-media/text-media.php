<?php
/**
 * Text and media block renderer.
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
$content = (string) get_field('content');
$actions = [];
foreach ((array) get_field('links') as $row) {
    if (!empty($row['link']['url'])) {
        $actions[] = ['acf_link' => $row['link'], 'variant' => $row['variant'] ?: 'default'];
    }
}


if ($title === '' && trim($content) === '') {
    if ($is_preview) {
        $title = __('Text and media', 'tailpress');
        $description = __('Add a title or content to show this block.', 'tailpress');
        include TAILPRESS_PATH . '/templates/block-preview.php';
    }
    return;
}

echo component('text-media', $component_args + [
    'kicker' => (string) get_field('kicker'),
    'title' => $title,
    'content' => $content,
    'image' => (int) get_field('image'),
    'media_position' => get_field('media_position') ?: 'right',
    'actions' => $actions,
]);
