<?php
/**
 * Docs entries for the six components.
 *
 * @package TailPress
 */

$tp_registry = tailpress_components_registry();
$tp_expected_blocks = [
    'accordion' => 'acf/accordion',
    'button' => null,
    'card' => 'acf/card',
    'carousel' => 'acf/carousel',
    'hero' => 'acf/hero',
    'text-media' => 'acf/text-media',
];
$tp_found = array_keys($tp_registry);
sort($tp_found);
tp_assert($tp_found === array_keys($tp_expected_blocks), 'registry has exactly the six documented components');

$tp_plain = static function ($value) use (&$tp_plain): bool {
    if (is_array($value)) {
        foreach ($value as $item) {
            if (!$tp_plain($item)) {
                return false;
            }
        }
        return true;
    }
    return is_scalar($value) || $value === null;
};

foreach ($tp_registry as $slug => $entry) {
    tp_assert(trim((string) $entry['title']) !== '', "{$slug}: title");
    tp_assert(trim((string) $entry['description']) !== '', "{$slug}: description");
    tp_assert(array_key_exists($slug, $tp_expected_blocks) && ($entry['block'] ?? null) === $tp_expected_blocks[$slug], "{$slug}: block value");
    if ($entry['block']) {
        tp_assert(WP_Block_Type_Registry::get_instance()->is_registered($entry['block']), "{$slug}: block registered");
    }

    $source = (string) file_get_contents(get_template_directory() . "/partials/components/{$slug}/{$slug}-config.php")
        . (string) file_get_contents(get_template_directory() . "/partials/components/{$slug}/{$slug}.php");
    foreach ($entry['args'] as $row) {
        foreach (['name', 'type', 'default', 'description'] as $key) {
            tp_assert(array_key_exists($key, $row), "{$slug}: args row has {$key}");
        }
        $name = (string) ($row['name'] ?? '');
        if ($name !== 'class') {
            tp_assert(str_contains($source, "'{$name}'"), "{$slug}: config reads arg {$name}");
        }
    }

    $count = count($entry['examples']);
    tp_assert($count >= 1 && $count <= 8, "{$slug}: 1-8 examples");
    foreach ($entry['examples'] as $example) {
        tp_assert(trim((string) ($example['title'] ?? '')) !== '', "{$slug}: example title");
        tp_assert(is_array($example['args'] ?? null) && $tp_plain($example['args']), "{$slug}: example args are plain data");
        $html = (string) component($slug, tailpress_components_resolve_example($example['args'] ?? []));
        tp_assert(trim($html) !== '', "{$slug}: example '" . ($example['title'] ?? '') . "' renders");
    }
}
