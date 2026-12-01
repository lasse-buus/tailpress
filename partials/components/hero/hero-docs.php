<?php
/**
 * Hero component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Hero',
    'description' => 'A large introduction at the top of a page, with a heading, text and buttons.',
    'block' => 'acf/hero',
    'args' => [
        ['name' => 'title', 'type' => 'string', 'default' => '', 'description' => 'The main heading.'],
        ['name' => 'kicker', 'type' => 'string', 'default' => '', 'description' => 'A small label above the heading.'],
        ['name' => 'description', 'type' => 'string', 'default' => '', 'description' => 'The intro text. Basic formatting is allowed.'],
        ['name' => 'align', 'type' => 'string', 'default' => 'left', 'description' => 'Text alignment: left or center.'],
        ['name' => 'title_level', 'type' => 'int', 'default' => '1', 'description' => 'The heading level, from 1 to 6.'],
        ['name' => 'actions', 'type' => 'array', 'default' => '[]', 'description' => 'A list of buttons. Each takes the same options as the Button component.'],
        ['name' => 'image_id', 'type' => 'int', 'default' => '0', 'description' => 'An image shown beside the text.'],
        ['name' => 'image_size', 'type' => 'string', 'default' => 'full', 'description' => 'The image size to use.'],
        ['name' => 'background_image_id', 'type' => 'int', 'default' => '0', 'description' => 'An image used as the background.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'Centered with two buttons',
            'args' => [
                'kicker' => 'New',
                'title' => 'Websites that work for you',
                'description' => 'We build fast, clear and easy-to-edit websites.',
                'align' => 'center',
                'actions' => [
                    ['label' => 'Get started', 'href' => '#'],
                    ['label' => 'See our work', 'href' => '#', 'variant' => 'outline'],
                ],
            ],
        ],
        [
            'title' => 'With image',
            'args' => [
                'title' => 'Built around your business',
                'description' => 'A clear message next to a strong image.',
                'image_id' => '{{example_image}}',
                'actions' => [['label' => 'Contact us', 'href' => '#']],
            ],
        ],
    ],
];
