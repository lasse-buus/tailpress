<?php
/**
 * Accordion component config.
 *
 * @var ComponentArgs $args
 */

$args->add_option_default('items', []);
$args->add_option_default('type', 'single');
$args->add_option_default('open', null);
$args->add_option_default('title_level', 3);

$args->mark_as_option('items');
$args->mark_as_option('type');
$args->mark_as_option('open');
$args->mark_as_option('title_level');

$type = (string) $args->get('type') === 'multiple' ? 'multiple' : 'single';
$args->set('type', $type);
if ($type === 'single') {
    $args->set('group_name', wp_unique_id('tp-accordion-'));
    $args->mark_as_option('group_name');
}

$args->add_default_class(['component-accordion', 'w-full']);
