<?php
/**
 * Carousel block renderer.
 *
 * Variables available: array $attributes (ACF block settings incl. anchor, className), string $content, bool $is_preview.
 *
 * @package TailPress
 */

$component_args = array_filter([
    'id' => (string) ($attributes['anchor'] ?? ''),
    'class' => (string) ($attributes['className'] ?? ''),
], static fn(string $v): bool => $v !== '');

$items = [];
foreach ((array) get_field('slides') as $row) {
    $item = array_filter([
        'image_id' => (int) ($row['image'] ?? 0),
        'title' => (string) ($row['title'] ?? ''),
        'description' => (string) ($row['description'] ?? ''),
        'acf_link' => !empty($row['link']['url']) ? $row['link'] : null,
    ]);
    if ($item !== []) {
        $items[] = $item;
    }
}

if ($items === []) {
    if ($is_preview) {
        $title = __('Carousel', 'tailpress');
        $description = __('Add slides to show the carousel.', 'tailpress');
        include TAILPRESS_PATH . '/templates/block-preview.php';
    }
    return;
}

echo component('carousel', $component_args + [
    'items' => $items,
    'per_view' => (int) (get_field('per_view') ?: 1),
]);
