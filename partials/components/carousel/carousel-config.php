<?php
/**
 * Carousel component config.
 *
 * @var ComponentArgs $args
 */

$args->add_option_default('items', []);
$args->add_option_default('per_view', 1);

$args->mark_as_option('items');
$args->mark_as_option('per_view');
$args->mark_as_option('label');

$args->add_default_class([
    'component-carousel',
    'splide',
    'relative',
]);
