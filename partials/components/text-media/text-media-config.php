<?php
/**
 * Text-media component config.
 *
 * @var ComponentArgs $args
 */

$args->add_option_default('title_level', 2);
$args->add_option_default('image_size', 'large');
$args->add_option_default('media_position', 'right');
$args->add_option_default('actions', []);

$args->mark_as_option('kicker');
$args->mark_as_option('title');
$args->mark_as_option('title_level');
$args->mark_as_option('content');
$args->mark_as_option('image');
$args->mark_as_option('image_size');
$args->mark_as_option('media_position');
$args->mark_as_option('actions');

$args->add_default_class([
    'component-text-media',
    'grid gap-8 md:grid-cols-2 md:items-center',
]);
