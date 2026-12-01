<?php
/**
 * Card component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Card',
    'description' => 'A boxed teaser with an image, a title, a short text and a button.',
    'block' => 'acf/card',
    'args' => [
        ['name' => 'title', 'type' => 'string', 'default' => '', 'description' => 'The card heading.'],
        ['name' => 'description', 'type' => 'string', 'default' => '', 'description' => 'A short text under the heading.'],
        ['name' => 'image_id', 'type' => 'int', 'default' => '0', 'description' => 'The image from the media library.'],
        ['name' => 'image_size', 'type' => 'string', 'default' => 'medium_large', 'description' => 'The image size to use.'],
        ['name' => 'href', 'type' => 'string', 'default' => 'none', 'description' => 'Where the card title and button link to.'],
        ['name' => 'button', 'type' => 'array', 'default' => 'none', 'description' => 'A button shown at the bottom. Takes the same options as the Button component.'],
        ['name' => 'post', 'type' => 'int|WP_Post', 'default' => 'none', 'description' => 'A post to fill in the title, text, image and link from.'],
        ['name' => 'acf_link', 'type' => 'array', 'default' => 'none', 'description' => 'A link field value, used for the card link.'],
        ['name' => 'before_title', 'type' => 'array', 'default' => '[]', 'description' => 'Extra content shown above the title.'],
        ['name' => 'after_title', 'type' => 'array', 'default' => '[]', 'description' => 'Extra content shown below the text.'],
        ['name' => 'actions', 'type' => 'array', 'default' => '[]', 'description' => 'Extra buttons shown next to the main button.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'Image and outline button',
            'args' => [
                'title' => 'Our latest project',
                'description' => 'A short look at how we helped a local business grow online.',
                'image_id' => '{{example_image:8}}',
                'href' => '#',
                'button' => ['label' => 'Read more', 'variant' => 'outline'],
            ],
        ],
        [
            'title' => 'Without image',
            'args' => [
                'title' => 'Opening hours',
                'description' => 'Monday to Friday, 9 to 17. We reply to every message within a day.',
                'href' => '#',
                'button' => ['label' => 'Contact us'],
            ],
        ],
        [
            'title' => 'With a long description',
            'args' => [
                'title' => 'From idea to launch',
                'description' => 'We start with a short talk about your goals and your visitors. From there we plan the pages, design a look that fits your brand and build the site so you can keep it up to date yourself. After launch we stay close, with training, updates and quick help whenever you need it.',
                'image_id' => '{{example_image:9}}',
                'href' => '#',
                'button' => ['label' => 'See how it works'],
            ],
        ],
    ],
];
