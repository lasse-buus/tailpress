<?php
$cards = [['title' => 'A'], ['title' => 'B'], ['title' => 'C']];
$h = (string) component('carousel', ['items' => $cards, 'label' => 'Team']);
$tp_splide = static function (string $html): array {
    preg_match('/data-splide="([^"]*)"/', $html, $m);

    return json_decode(html_entity_decode($m[1] ?? ''), true) ?: [];
};

tp_assert_contains('aria-roledescription="carousel"', $h, 'root roledescription');
tp_assert_contains('data-carousel', $h, 'root hook');
tp_assert_contains('aria-label="Team"', $h, 'region labelled');
tp_assert(preg_match('/class="[^"]*\bsplide\b/', $h) === 1, 'root is a splide');
tp_assert_contains('class="splide__track"', $h, 'splide track');
tp_assert_contains('class="splide__list"', $h, 'splide list');
tp_assert(preg_match_all('/<li class="[^"]*splide__slide[^"]*" role="group" aria-roledescription="slide"/', $h) === 3, 'three slides');
foreach ([1, 2, 3] as $n) {
    tp_assert_contains('aria-label="' . $n . ' of 3"', $h, "slide $n label");
}
tp_assert_contains('splide__arrow--prev', $h, 'prev present');
tp_assert_contains('splide__arrow--next', $h, 'next present');
tp_assert_contains('aria-label="Previous slide"', $h, 'prev label');
tp_assert_contains('aria-label="Next slide"', $h, 'next label');
tp_assert_contains('component-card', $h, 'array items rendered as cards');
tp_assert_contains('[&>*]:h-full', $h, 'slide children fill height');
tp_assert_contains('component-carousel__slide', $h, 'slide hook kept');

$o = $tp_splide($h);
tp_assert(($o['perPage'] ?? null) === 1, 'default one per view');
tp_assert(!isset($o['breakpoints']), 'one per view has no breakpoints');
tp_assert(($o['label'] ?? '') === 'Team', 'splide label matches region');
tp_assert(($o['arrows'] ?? null) === true && ($o['pagination'] ?? null) === false, 'arrows on, dots off');
tp_assert(($o['i18n']['prev'] ?? '') === 'Previous slide', 'splide i18n passed');
tp_assert_contains('component-carousel--per-view-1', $h, 'per-view modifier');

$o3 = $tp_splide((string) component('carousel', ['items' => $cards, 'per_view' => 3]));
tp_assert(($o3['perPage'] ?? null) === 3, 'per_view 3');
tp_assert(($o3['breakpoints'] ?? null) === ['1023' => ['perPage' => 2], '767' => ['perPage' => 1]], 'per_view 3 steps down at lg and md');
$o2 = $tp_splide((string) component('carousel', ['items' => $cards, 'per_view' => 2]));
tp_assert(($o2['breakpoints'] ?? null) === ['767' => ['perPage' => 1]], 'per_view 2 steps down at md');
foreach ([7, 'abc', 0] as $pv) {
    $x = (string) component('carousel', ['items' => $cards, 'per_view' => $pv]);
    tp_assert(($tp_splide($x)['perPage'] ?? null) === 1, 'unknown per_view falls back: ' . json_encode($pv));
}

$v = (string) component('carousel', ['items' => [component_html('<p>xyzzy</p>')]]);
tp_assert_contains('<p>xyzzy</p>', $v, 'ComponentView rendered as-is');
tp_assert_not_contains('splide__arrow', $v, 'single item no controls');
tp_assert(($tp_splide($v)['arrows'] ?? null) === false, 'single item: splide adds no arrows');
tp_assert(trim((string) component('carousel', ['items' => []])) === '', 'no items renders nothing');

$css = file_get_contents(get_template_directory() . '/dist/styles/main.min.css');
tp_assert_contains('\[\&\>\*\]\:h-full', $css, 'h-full child variant in built css');
tp_assert_contains('.splide__track{overflow:hidden', $css, 'splide core css built');
tp_assert_contains('html:not(.js) .component-carousel{visibility:visible}', $css, 'no-JS / editor fallback built');
tp_assert_contains('Splide', file_get_contents(get_template_directory() . '/dist/javascript/main.min.js'), 'splide bundled into main.js');
