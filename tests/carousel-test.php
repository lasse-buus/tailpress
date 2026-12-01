<?php
$cards = [['title' => 'A'], ['title' => 'B'], ['title' => 'C']];
$h = (string) component('carousel', ['items' => $cards, 'label' => 'Team']);
tp_assert_contains('aria-roledescription="carousel"', $h, 'root roledescription');
tp_assert_contains('data-carousel', $h, 'root hook');
tp_assert_contains('aria-label="Team"', $h, 'region labelled');
tp_assert_contains('data-carousel-track', $h, 'track hook');
tp_assert(preg_match_all('/role="group"[^>]*aria-roledescription="slide"/', $h) === 3, 'three slides');
foreach ([1, 2, 3] as $n) {
    tp_assert_contains('aria-label="' . $n . ' of 3"', $h, "slide $n label");
}
tp_assert_contains('data-carousel-prev', $h, 'prev present');
tp_assert_contains('data-carousel-next', $h, 'next present');
tp_assert_contains('aria-label="Previous slide"', $h, 'prev label');
tp_assert_contains('aria-label="Next slide"', $h, 'next label');
tp_assert_contains('tabindex="0"', $h, 'track focusable');
tp_assert_contains('component-card', $h, 'array items rendered as cards');
tp_assert_not_contains('lg:basis-[calc((100%-2rem)/3)]', $h, 'default one per view');
tp_assert_contains('basis-full', $h, 'basis-full');
tp_assert_not_contains('scroll-smooth', $h, 'smoothness set by JS only');
$h3 = (string) component('carousel', ['items' => $cards, 'per_view' => 3]);
tp_assert_contains('lg:basis-[calc((100%-2rem)/3)]', $h3, 'per_view 3');
tp_assert_contains('md:basis-[calc((100%-1rem)/2)]', $h3, 'per_view 3 has md');
tp_assert_not_contains('lg:basis-[calc((100%-2rem)/3)]', (string) component('carousel', ['items' => $cards, 'per_view' => 2]), 'per_view 2 no lg');
foreach ([7, 'abc', 0] as $pv) {
    $x = (string) component('carousel', ['items' => $cards, 'per_view' => $pv]);
    tp_assert(strpos($x, 'basis-[') === false && strpos($x, 'md:basis') === false, 'unknown per_view falls back: ' . json_encode($pv));
}
$v = (string) component('carousel', ['items' => [component_html('<p>xyzzy</p>')]]);
tp_assert_contains('<p>xyzzy</p>', $v, 'ComponentView rendered as-is');
tp_assert_not_contains('data-carousel-prev', $v, 'single item no controls');
tp_assert(trim((string) component('carousel', ['items' => []])) === '', 'no items renders nothing');
tp_assert_contains('[&amp;&gt;*]:h-full', $h, 'slide children fill height');
tp_assert_contains('component-carousel__slide', $h, 'slide hook kept');
tp_assert_contains('\[\&\>\*\]\:h-full', file_get_contents(get_template_directory() . '/dist/styles/main.min.css'), 'h-full child variant in built css');
