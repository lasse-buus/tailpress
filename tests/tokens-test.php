<?php
$theme = json_decode(file_get_contents(get_template_directory() . '/theme.json'), true);
$palette = array_column($theme['settings']['color']['palette'], 'color', 'slug');
tp_assert(($palette['primary'] ?? '') === 'var(--primary)', 'primary slug → --primary');
tp_assert(($palette['accent'] ?? '') === 'var(--primary)', 'accent slug → --primary');
tp_assert(($palette['muted'] ?? '') === 'var(--muted-foreground)', 'muted slug → --muted-foreground');
tp_assert(($palette['surface'] ?? '') === 'var(--primary-foreground)', 'surface slug → --primary-foreground');
foreach (['background', 'foreground', 'border', 'destructive'] as $slug) {
    tp_assert(($palette[$slug] ?? '') === "var(--{$slug})", "{$slug} slug present");
}
$css = file_get_contents(get_template_directory() . '/dist/styles/main.min.css');
foreach (['--primary', '--muted-foreground', '--radius', '.bg-primary', '.text-muted-foreground', '.border-border'] as $needle) {
    tp_assert_contains($needle, $css, "built css has {$needle}");
}
$hardcoded = '/\b(slate|gray|zinc|neutral)-\d{2,3}\b|!text-|(?<!&)#[0-9a-fA-F]{3,6}\b/';
foreach (['header.php', 'footer.php', '404.php', 'index.php', 'templates/block-preview.php'] as $file) {
    tp_assert(!preg_match($hardcoded, file_get_contents(get_template_directory() . "/{$file}")), "{$file} has no hardcoded colours");
}
