<?php

/**
 * Theme header template.
 *
 * @package TailPress
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class('min-h-screen flex flex-col bg-background text-foreground'); ?>>
	<?php wp_body_open(); ?>
	<?php get_template_part('partials/site-header'); ?>
	<main id="primary" class="site-main flex-1">
