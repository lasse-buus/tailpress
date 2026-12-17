<?php
$img = get_posts(['post_type' => 'attachment', 'post_mime_type' => 'image', 'numberposts' => 1, 'fields' => 'ids']);
$img_id = $img[0] ?? 0;

$render = static function (string $slug, array $data, array $extra = []): string {
    static $n = 0; // ACF caches block meta by id, so each render needs its own.
    ob_start();
    acf_render_block(['name' => "acf/{$slug}", 'id' => "test-{$slug}-" . (++$n), 'data' => $data, 'mode' => 'preview'] + $extra, '', false, 0);
    return (string) ob_get_clean();
};

$link = ['title' => 'Go', 'url' => 'https://example.com/x', 'target' => ''];
$samples = [
    'accordion' => ['data' => ['items' => [['title' => 'Q1', 'content' => '<p>A1</p>']], 'type' => 'multiple'], 'marker' => 'component-accordion'],
    'text-media' => ['data' => ['title' => 'Hello', 'kicker' => 'K', 'content' => '<p>Body</p>', 'media_position' => 'left', 'links' => [['link' => $link, 'variant' => 'outline']]], 'marker' => 'component-text-media'],
    'carousel' => ['data' => ['slides' => [['title' => 'S1', 'description' => 'D1', 'link' => $link], ['title' => 'S2']], 'per_view' => '2'], 'marker' => 'component-carousel'],
    'hero' => ['data' => ['title' => 'Big', 'kicker' => 'K', 'description' => '<p>Desc</p>', 'align' => 'center', 'links' => [['link' => $link, 'variant' => 'secondary']]], 'marker' => 'component-hero'],
    'card' => ['data' => ['title' => 'Card T', 'description' => 'Card D', 'link' => $link], 'marker' => 'component-card'],
];

foreach ($samples as $slug => $s) {
    tp_assert(WP_Block_Type_Registry::get_instance()->is_registered("acf/{$slug}"), "acf/{$slug} registered");
    $group = acf_get_field_group("group_tp_{$slug}");
    tp_assert(is_array($group), "group_tp_{$slug} loaded");
    tp_assert(($group['location'][0][0]['value'] ?? '') === "acf/{$slug}", "group_tp_{$slug} targets acf/{$slug}");
    tp_assert(is_file(get_theme_file_path("blocks/{$slug}/{$slug}.php")), "{$slug} renderer exists");

    $out = $render($slug, $s['data']);
    tp_assert_contains($s['marker'], $out, "{$slug} block renders {$s['marker']}");
    tp_assert_not_contains('tailpress-block-preview', $out, "{$slug} with data: no placeholder");

    $with_extra = $render($slug, $s['data'], ['anchor' => 'my-anchor', 'className' => 'my-extra']);
    tp_assert_contains('id="my-anchor"', $with_extra, "{$slug} anchor reaches component id");
    tp_assert_contains('my-extra', $with_extra, "{$slug} className reaches component class");

    // Empty: front end renders nothing; admin preview renders placeholder.
    tp_assert(trim($render($slug, [])) === '', "{$slug} empty data renders nothing on front end");
    set_current_screen('dashboard');
    $preview = $render($slug, []);
    tp_assert_contains('tailpress-block-preview', $preview, "{$slug} empty data renders placeholder in admin preview");
    tp_assert_not_contains($s['marker'], $preview, "{$slug} placeholder is not the component");
    unset($GLOBALS['current_screen']);
    $GLOBALS['current_screen'] = null;
}

// Field mapping checks.
$out = $render('text-media', $samples['text-media']['data']);
tp_assert_contains('component-button', $out, 'text-media links render buttons');
tp_assert_contains('https://example.com/x', $out, 'text-media link url');
$out = $render('accordion', $samples['accordion']['data']);
tp_assert_contains('Q1', $out, 'accordion item title');
tp_assert_contains('A1', $out, 'accordion item content');
tp_assert_not_contains('name="tp-accordion', $out, 'accordion type multiple passed (no group name)');
$out = $render('carousel', $samples['carousel']['data']);
tp_assert_contains('S1', $out, 'carousel slide title');
tp_assert_contains('component-carousel--per-view-2', $out, 'carousel per_view 2 passed');
tp_assert_contains('component-card', $out, 'carousel slides render cards');
tp_assert_contains('component-hero--align-center', $render('hero', $samples['hero']['data']), 'hero align passed');
$out = $render('card', $samples['card']['data']);
tp_assert_contains('Card T', $out, 'card title');
tp_assert_contains('component-button', $out, 'card link renders button');
if ($img_id) {
    tp_assert_contains('<img', $render('card', ['title' => 'T', 'image' => $img_id]), 'card image id renders img');
    $tm = $render('text-media', ['title' => 'T', 'image' => $img_id, 'media_position' => 'left']);
    tp_assert_contains('<img', $tm, 'text-media image renders img');
    tp_assert_contains('md:order-first', $tm, 'text-media media_position passed');
    tp_assert_contains('<img', $render('hero', ['title' => 'T', 'image' => $img_id]), 'hero image renders img');
}
