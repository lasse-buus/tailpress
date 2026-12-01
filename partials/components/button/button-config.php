<?php
/**
 * Button component config.
 *
 * @var ComponentArgs $args
 */

$args->add_option_default('variant', 'default');
$args->add_option_default('size', 'md');
$args->add_option_default('type', 'button');

$args->mark_as_option('label');
$args->mark_as_option('acf_link');
$args->mark_as_option('variant');
$args->mark_as_option('size');
$args->mark_as_option('href');
$args->mark_as_option('type');

$acf_link = $args->get('acf_link');
if (is_array($acf_link)) {
    if (!$args->has('href') && !empty($acf_link['url'])) {
        $args->set('href', (string) $acf_link['url']);
    }

    if (!$args->has('label') && !empty($acf_link['title'])) {
        $args->set('label', (string) $acf_link['title']);
    }

    if (!$args->has('target') && !empty($acf_link['target'])) {
        $args->set('target', (string) $acf_link['target']);
    }
}

if ($args->get('target') === '_blank') {
    $rel = trim((string) $args->get('rel', ''));
    $tokens = preg_split('/\s+/', $rel) ?: [];
    $tokens = array_filter($tokens, static fn($token): bool => $token !== '');

    foreach (['noopener', 'noreferrer'] as $required_token) {
        if (!in_array($required_token, $tokens, true)) {
            $tokens[] = $required_token;
        }
    }

    $args->set('rel', implode(' ', $tokens));
}

$variants = [
    'default' => 'bg-primary text-primary-foreground hover:bg-primary/90',
    'secondary' => 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
    'outline' => 'border border-input bg-background hover:bg-accent hover:text-accent-foreground',
    'ghost' => 'hover:bg-accent hover:text-accent-foreground',
    'destructive' => 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
    'link' => 'text-primary underline-offset-4 hover:underline',
];
$sizes = [
    'sm' => 'h-8 px-3 text-xs',
    'md' => 'h-9 px-4 py-2',
    'lg' => 'h-10 px-6',
    'icon' => 'size-9',
];

$variant = (string) $args->get('variant');
if ($variant === 'primary') {
    $variant = 'default';
}
if (!isset($variants[$variant])) {
    $variant = 'default';
}

$size = (string) $args->get('size');
if (!isset($sizes[$size])) {
    $size = 'md';
}

$args->add_default_class([
    'component-button',
    'component-button--' . $variant,
    'component-button--' . $size,
    'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium no-underline transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 ring-offset-background disabled:pointer-events-none disabled:opacity-50',
    $variants[$variant],
    $sizes[$size],
]);
