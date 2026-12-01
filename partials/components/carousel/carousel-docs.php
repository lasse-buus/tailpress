<?php
/**
 * Carousel component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Carousel',
    'description' => 'A row of cards that visitors can scroll through, with previous and next buttons.',
    'block' => 'acf/carousel',
    'args' => [
        ['name' => 'items', 'type' => 'array', 'default' => '[]', 'description' => 'The slides. Each takes the same options as the Card component.'],
        ['name' => 'per_view', 'type' => 'int', 'default' => '1', 'description' => 'How many slides show at once on large screens: 1, 2 or 3.'],
        ['name' => 'label', 'type' => 'string', 'default' => 'Carousel', 'description' => 'A name for the carousel, read out by screen readers.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'Five cards, three at a time',
            'args' => [
                'per_view' => 3,
                'label' => 'Our process',
                'items' => [
                    ['title' => 'Strategy', 'description' => 'We start by learning what your business needs.', 'image_id' => '{{example_image}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Design', 'description' => 'Clear layouts that fit your brand.', 'image_id' => '{{example_image}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Build', 'description' => 'Fast sites that are easy to edit.', 'image_id' => '{{example_image}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Launch', 'description' => 'We take care of the move to go live.', 'image_id' => '{{example_image}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Support', 'description' => 'Help is always close by.', 'image_id' => '{{example_image}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                ],
            ],
        ],
    ],
];
