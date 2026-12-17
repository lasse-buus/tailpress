<?php
/**
 * Carousel component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Carousel',
    'description' => 'A row of cards that visitors can swipe, drag or step through with the previous and next buttons. Built on Splide.',
    'block' => 'acf/carousel',
    'args' => [
        ['name' => 'items', 'type' => 'array', 'default' => '[]', 'description' => 'The slides. Each takes the same options as the Card component.'],
        ['name' => 'per_view', 'type' => 'int', 'default' => '1', 'description' => 'How many slides show at once on large screens: 1, 2 or 3.'],
        ['name' => 'label', 'type' => 'string', 'default' => 'Carousel', 'description' => 'A name for the carousel, read out by screen readers.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'One per view',
            'args' => [
                'per_view' => 1,
                'label' => 'Our process',
                'items' => [
                    ['title' => 'Strategy', 'description' => 'We start by learning what your business needs.', 'image_id' => '{{example_image:1}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Design', 'description' => 'Clear layouts that fit your brand.', 'image_id' => '{{example_image:2}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Build', 'description' => 'Fast sites that are easy to edit.', 'image_id' => '{{example_image:3}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Launch', 'description' => 'We take care of the move to go live.', 'image_id' => '{{example_image:4}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Support', 'description' => 'Help is always close by.', 'image_id' => '{{example_image:5}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Growth', 'description' => 'Small steady steps that bring more visitors.', 'image_id' => '{{example_image:6}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                ],
            ],
        ],
        [
            'title' => 'Two per view',
            'args' => [
                'per_view' => 2,
                'label' => 'Travel ideas',
                'items' => [
                    ['title' => 'Mountain retreat', 'description' => 'A quiet weekend away from the city.', 'image_id' => '{{example_image:4}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Harbour walk', 'description' => 'Fresh air and a view over the water.', 'image_id' => '{{example_image:5}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Forest trail', 'description' => 'An easy hike for all ages.', 'image_id' => '{{example_image:6}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'City break', 'description' => 'Three days of food, art and music.', 'image_id' => '{{example_image:7}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Coastal drive', 'description' => 'The best stops along the shoreline.', 'image_id' => '{{example_image:8}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                ],
            ],
        ],
        [
            'title' => 'Three per view',
            'args' => [
                'per_view' => 3,
                'label' => 'Our services',
                'items' => [
                    ['title' => 'Websites', 'description' => 'Clear, fast and easy to edit.', 'image_id' => '{{example_image:7}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Web shops', 'description' => 'Sell online with a simple checkout.', 'image_id' => '{{example_image:8}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Branding', 'description' => 'A look that people remember.', 'image_id' => '{{example_image:9}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Photography', 'description' => 'Images that show your best side.', 'image_id' => '{{example_image:10}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Copywriting', 'description' => 'Words that are short and to the point.', 'image_id' => '{{example_image:1}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                    ['title' => 'Hosting', 'description' => 'Safe, quick and looked after for you.', 'image_id' => '{{example_image:2}}', 'href' => '#', 'button' => ['label' => 'Read more']],
                ],
            ],
        ],
    ],
];
