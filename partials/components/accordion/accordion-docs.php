<?php
/**
 * Accordion component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Accordion',
    'description' => 'A list of questions or topics that open and close to show their answers.',
    'block' => 'acf/accordion',
    'args' => [
        ['name' => 'items', 'type' => 'array', 'default' => '[]', 'description' => 'The entries, each with a title and content.'],
        ['name' => 'type', 'type' => 'string', 'default' => 'single', 'description' => 'single keeps one entry open at a time. multiple lets several stay open.'],
        ['name' => 'open', 'type' => 'int|null', 'default' => 'null', 'description' => 'The entry to show open at first, counting from 0.'],
        ['name' => 'title_level', 'type' => 'int', 'default' => '3', 'description' => 'The heading level of each entry title, from 1 to 6.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        [
            'title' => 'Single, first open',
            'args' => [
                'type' => 'single',
                'open' => 0,
                'items' => [
                    ['title' => 'How long does a project take?', 'content' => '<p>Most websites are ready in four to six weeks.</p>'],
                    ['title' => 'Can I edit the site myself?', 'content' => '<p>Yes. You can change text and images without help.</p>'],
                    ['title' => 'Do you offer support?', 'content' => '<p>Yes. We are here after launch too.</p>'],
                ],
            ],
        ],
        [
            'title' => 'Multiple open at once',
            'args' => [
                'type' => 'multiple',
                'items' => [
                    ['title' => 'What does it cost?', 'content' => '<p>Every project is priced to fit its size.</p>'],
                    ['title' => 'Where is the site hosted?', 'content' => '<p>We can host it for you or work with your own host.</p>'],
                ],
            ],
        ],
    ],
];
