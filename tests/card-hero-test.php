<?php
$card = (string) component('card', ['title' => 'T', 'description' => 'D']);
tp_assert_contains('rounded-xl border bg-card text-card-foreground shadow-sm', $card, 'card root shadcn classes');
tp_assert_contains('component-card__header', $card, 'card header');
tp_assert_not_contains('component-card__content', $card, 'no content element without after_title');
tp_assert_contains('component-card__content', (string) component('card', ['title' => 'T', 'after_title' => [component_html('<p>x</p>')]]), 'content element with after_title');
tp_assert_not_contains('component-card__footer', $card, 'no footer without actions');
$with = (string) component('card', ['title' => 'T', 'button' => ['label' => 'Go', 'href' => '/x']]);
tp_assert_contains('component-card__footer', $with, 'footer with button');
tp_assert_contains('component-button', $with, 'footer renders button');
$ids = get_posts(['numberposts' => 1, 'fields' => 'ids', 'post_status' => 'publish']);
if ($ids) {
    $pc = (string) component('card', ['post' => $ids[0]]);
    tp_assert_contains(esc_url(get_permalink($ids[0])), $pc, 'post card permalink');
    tp_assert_contains(esc_html(get_the_title($ids[0])), $pc, 'post card title');
}

$hero = (string) component('hero', ['kicker' => 'K', 'title' => 'H', 'align' => 'center']);
tp_assert(preg_match('/component-hero__kicker[^"]*rounded-full/', $hero) === 1, 'kicker pill');
tp_assert_contains('text-center', $hero, 'center align');
tp_assert_not_contains('lg:grid-cols-2', $hero, 'no grid without image');
$img = (int) (get_posts(['post_type' => 'attachment', 'numberposts' => 1, 'fields' => 'ids'])[0] ?? 0);
if ($img) {
    tp_assert_contains('lg:grid-cols-2', (string) component('hero', ['title' => 'H', 'image_id' => $img]), 'image grid');
}
$act = (string) component('hero', ['title' => 'H', 'actions' => [['label' => 'A', 'href' => '#'], ['label' => 'B', 'href' => '#', 'variant' => 'secondary']]]);
tp_assert(substr_count($act, 'component-button--') >= 2 && preg_match_all('/<a [^>]*component-button /', $act) === 2, 'hero two buttons');

$re = '/\b(slate|gray|zinc|neutral)-\d{2,3}\b|!text-|text-white|(?<!&)#[0-9a-fA-F]{3,6}\b/';
$root = get_template_directory();
foreach (array_merge(glob("$root/partials/components/{card,hero,content}/*.php", GLOB_BRACE), glob("$root/blocks/example/*.php")) as $f) {
    tp_assert(!preg_match($re, file_get_contents($f)), basename($f) . ' has no hardcoded colours');
}
if ($img) {
    $hc = (string) component('hero', ['title' => 'H', 'kicker' => 'K', 'image_id' => $img, 'align' => 'center']);
    tp_assert_contains('component-hero__copy flex flex-col gap-4 items-center', $hc, 'hero center aligns copy with image');
}
if ($img) {
    $hb = (string) component('hero', ['title' => 'H', 'background_image_id' => $img]);
    tp_assert_contains('background-image: url(', $hb, 'hero background image sets inline style');
    tp_assert_not_contains('Array', $hb, 'hero background style has no array noise');
}
if ($img) { tp_assert_contains('bg-cover', (string) component('hero', ['title' => 'H', 'background_image_id' => $img]), 'hero background covers'); }
if ($img) {
    $hp = (string) component('hero', ['title' => 'H', 'background_image_id' => $img]);
    tp_assert_contains('bg-background/85 backdrop-blur p-8 max-w-2xl', $hp, 'hero copy panel with background image');
    tp_assert_not_contains('mx-auto', $hp, 'left hero panel not centred');
    tp_assert_contains('max-w-2xl mx-auto', (string) component('hero', ['title' => 'H', 'align' => 'center', 'background_image_id' => $img]), 'centred hero panel is centred');
    tp_assert_not_contains('backdrop-blur', (string) component('hero', ['title' => 'H', 'image_id' => $img]), 'no panel without background image');
    tp_assert_not_contains('backdrop-blur', (string) component('hero', ['title' => 'H']), 'no panel on plain hero');
}
