<?php
/**
 * Text-media component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Text and media',
    'description' => 'A block of text next to an image, with the image on either side.',
    'block' => 'acf/text-media',
    'args' => [
        ['name' => 'title', 'type' => 'string', 'default' => '', 'description' => 'The heading.'],
        ['name' => 'kicker', 'type' => 'string', 'default' => '', 'description' => 'A small label above the heading.'],
        ['name' => 'content', 'type' => 'string', 'default' => '', 'description' => 'The text. Basic formatting is allowed.'],
        ['name' => 'image', 'type' => 'int', 'default' => '0', 'description' => 'The image from the media library.'],
        ['name' => 'image_size', 'type' => 'string', 'default' => 'large', 'description' => 'The image size to use.'],
        ['name' => 'media_position', 'type' => 'string', 'default' => 'right', 'description' => 'Which side the image is on: left or right.'],
        ['name' => 'title_level', 'type' => 'int', 'default' => '2', 'description' => 'The heading level, from 1 to 6.'],
        ['name' => 'actions', 'type' => 'array', 'default' => '[]', 'description' => 'A list of buttons. Each takes the same options as the Button component.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'Image on the right',
            'args' => [
                'kicker' => 'About us',
                'title' => 'A team you can trust',
                'content' => '<p>We are a small team that cares about clear, lasting work.</p>',
                'image' => '{{example_image:5}}',
                'media_position' => 'right',
                'actions' => [['label' => 'Meet the team', 'href' => '#']],
            ],
        ],
        [
            'title' => 'Image on the left',
            'args' => [
                'title' => 'How we work',
                'content' => '<p>We listen first, then plan, build and launch together with you.</p>',
                'image' => '{{example_image:6}}',
                'media_position' => 'left',
            ],
        ],
        [
            'title' => 'With kicker, list and two buttons',
            'args' => [
                'kicker' => 'What you get',
                'title' => 'Everything in one place',
                'content' => '<p>Every project includes:</p><ul><li>A site you can edit yourself</li><li>Fast loading on every device</li><li>Help after launch</li></ul>',
                'image' => '{{example_image:7}}',
                'actions' => [
                    ['label' => 'Get a quote', 'href' => '#'],
                    ['label' => 'Learn more', 'href' => '#', 'variant' => 'outline'],
                ],
            ],
        ],
    ],
];
