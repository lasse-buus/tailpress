<?php
/**
 * Button component docs.
 *
 * @package TailPress
 */

return [
    'title' => 'Button',
    'description' => 'A clickable button or link for calls to action.',
    'block' => null,
    'args' => [
        ['name' => 'label', 'type' => 'string', 'default' => '', 'description' => 'The text on the button. Nothing is shown without it.'],
        ['name' => 'href', 'type' => 'string', 'default' => 'none', 'description' => 'Where the button links to. Without it, a plain button is shown.'],
        ['name' => 'acf_link', 'type' => 'array', 'default' => 'none', 'description' => 'A link field value, used to fill in the address, label and target.'],
        ['name' => 'variant', 'type' => 'string', 'default' => 'default', 'description' => 'The look: default, secondary, outline, ghost, destructive or link.'],
        ['name' => 'size', 'type' => 'string', 'default' => 'md', 'description' => 'The size: sm, md, lg or icon.'],
        ['name' => 'type', 'type' => 'string', 'default' => 'button', 'description' => 'The type of a plain button, such as button or submit.'],
        ['name' => 'target', 'type' => 'string', 'default' => 'none', 'description' => 'Set to _blank to open the link in a new tab.'],
        ['name' => 'rel', 'type' => 'string', 'default' => 'none', 'description' => 'Link relationship. Added automatically for new-tab links.'],
        ['name' => 'class', 'type' => 'string', 'default' => 'none', 'description' => 'Extra CSS classes.'],
    ],
    'examples' => [
        ['title' => 'Default', 'args' => ['label' => 'Get in touch', 'href' => '#']],
        ['title' => 'Secondary', 'args' => ['label' => 'Our services', 'href' => '#', 'variant' => 'secondary']],
        ['title' => 'Outline', 'args' => ['label' => 'Learn more', 'href' => '#', 'variant' => 'outline']],
        ['title' => 'Ghost', 'args' => ['label' => 'Skip for now', 'href' => '#', 'variant' => 'ghost']],
        ['title' => 'Destructive', 'args' => ['label' => 'Delete account', 'href' => '#', 'variant' => 'destructive']],
        ['title' => 'Link', 'args' => ['label' => 'Read the details', 'href' => '#', 'variant' => 'link']],
        ['title' => 'Small', 'args' => ['label' => 'Sign up', 'href' => '#', 'size' => 'sm']],
        ['title' => 'Large, opens in a new tab', 'args' => ['label' => 'Visit our blog', 'href' => 'https://example.com', 'size' => 'lg', 'target' => '_blank']],
    ],
];
