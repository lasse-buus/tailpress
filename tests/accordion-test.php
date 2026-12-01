<?php
$items = [['title' => 'One', 'content' => '<p>A</p>'], ['title' => 'Two', 'content' => '<script>x</script><p>B</p>']];
$a = (string) component('accordion', ['items' => $items]);
$b = (string) component('accordion', ['items' => $items]);
tp_assert(substr_count($a, '<details') === 2, 'one details per item');
preg_match('/name="([^"]+)"/', $a, $ma); preg_match('/name="([^"]+)"/', $b, $mb);
tp_assert(!empty($ma[1]) && $ma[1] !== ($mb[1] ?? ''), 'single mode: unique name per instance');
tp_assert_not_contains('name="', (string) component('accordion', ['items' => $items, 'type' => 'multiple']), 'multiple mode: no name');
tp_assert(preg_match_all('/<details[^>]*\sopen[\s>=]/', (string) component('accordion', ['items' => $items, 'open' => 1])) === 1, 'open index opens one item');
tp_assert(preg_match_all('/<details[^>]*\sopen[\s>=]/', $a) === 0, 'nothing open by default');
tp_assert_not_contains('<script>', $a, 'content sanitised');
tp_assert_contains('<h3', $a, 'default title level 3');
tp_assert_contains('<h2', (string) component('accordion', ['items' => $items, 'title_level' => 2]), 'title level override');
tp_assert_contains('aria-hidden="true"', $a, 'chevron aria-hidden');
tp_assert(substr_count((string) component('accordion', ['items' => [['title' => '', 'content' => 'x'], $items[0]]]), '<details') === 1, 'empty title skipped');
tp_assert(trim((string) component('accordion', ['items' => []])) === '', 'no items renders nothing');
