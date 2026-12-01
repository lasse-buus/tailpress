<?php
/**
 * Accordion block renderer.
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
foreach ((array) get_field('items') as $row) {
    if (trim((string) ($row['title'] ?? '')) !== '') {
        $items[] = ['title' => $row['title'], 'content' => $row['content'] ?? ''];
    }
}

if ($items === []) {
    if ($is_preview) {
        $title = __('Accordion', 'tailpress');
        $description = __('Add items to show the accordion.', 'tailpress');
        include TAILPRESS_PATH . '/templates/block-preview.php';
    }
    return;
}

echo component('accordion', $component_args + [
    'items' => $items,
    'type' => get_field('type') ?: 'single',
]);
