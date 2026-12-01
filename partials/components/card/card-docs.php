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
            'title' => 'Image and button',
            'args' => [
                'title' => 'Our latest project',
                'description' => 'A short look at how we helped a local business grow online.',
                'image_id' => '{{example_image}}',
                'href' => '#',
                'button' => ['label' => 'Read more'],
            ],
        ],
    ],
];
