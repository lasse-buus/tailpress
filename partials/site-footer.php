<?php

/**
 * Site footer: brand column plus one column per top-level footer menu item.
 *
 * @package TailPress
 */

$social_icon_allowed_html = [
	'svg' => [
		'viewBox' => true,
		'aria-hidden' => true,
		'xmlns' => true,
	],
	'path' => [
		'd' => true,
		'fill' => true,
	],
];

$site_name = get_bloginfo('name');
$tagline = trim((string) get_bloginfo('description'));
$logo = tailpress_site_logo('h-8 w-auto');
$columns = tailpress_footer_columns();
$contacts = tailpress_contact_details();
$grid = tailpress_footer_grid_classes(count($columns));

$social_links = [
	'facebook' => [
		'url' => get_field('social_fb', 'option'),
		'label' => __('Facebook', 'tailpress'),
		'icon' => tailpress_get_inline_svg('assets/images/icon-facebook.svg'),
	],
	'linkedin' => [
		'url' => get_field('social_linkedin', 'option'),
		'label' => __('LinkedIn', 'tailpress'),
		'icon' => tailpress_get_inline_svg('assets/images/icon-linkedin.svg'),
	],
	'instagram' => [
		'url' => get_field('social_ig', 'option'),
		'label' => __('Instagram', 'tailpress'),
		'icon' => tailpress_get_inline_svg('assets/images/icon-instagram.svg'),
	],
];
$active_socials = array_filter($social_links, static fn(array $item): bool => !empty($item['url']));
?>
<footer class="site-footer mt-auto border-t border-border bg-background">
	<div class="<?php echo esc_attr(trim('mx-auto grid w-full max-w-6xl gap-10 px-6 py-12 ' . $grid['grid'])); ?>">
		<div class="<?php echo esc_attr(trim('flex flex-col gap-4 ' . $grid['brand'])); ?>">
			<a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo inline-flex items-center text-lg font-semibold text-foreground"<?php echo $logo !== '' ? ' aria-label="' . esc_attr($site_name) . '"' : ''; ?>>
				<?php echo $logo !== '' ? $logo : esc_html($site_name); // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image output. 
				?>
			</a>
			<?php if ($tagline !== '') : ?>
				<p class="text-sm text-muted-foreground"><?php echo esc_html($tagline); ?></p>
			<?php endif; ?>

			<?php if (!empty($contacts)) : ?>
				<address class="flex flex-col gap-1 text-sm not-italic text-muted-foreground">
					<?php foreach ($contacts as $contact) : ?>
						<?php if (!empty($contact['href'])) : ?>
							<a href="<?php echo esc_url((string) $contact['href']); ?>" class="hover:text-foreground"><?php echo esc_html((string) $contact['label']); ?></a>
						<?php else : ?>
							<span><?php echo esc_html((string) $contact['label']); ?></span>
						<?php endif; ?>
					<?php endforeach; ?>
				</address>
			<?php endif; ?>

			<?php if (!empty($active_socials)) : ?>
				<ul class="footer-socials flex items-center gap-2" aria-label="<?php esc_attr_e('Social links', 'tailpress'); ?>">
					<?php foreach ($active_socials as $social) : ?>
						<li>
							<a href="<?php echo esc_url((string) $social['url']); ?>" class="inline-flex size-9 items-center justify-center rounded-md border border-border text-muted-foreground hover:bg-accent hover:text-foreground [&_svg]:size-5 [&_svg]:fill-current" target="_blank" rel="noopener noreferrer">
								<span class="sr-only"><?php echo esc_html((string) $social['label']); ?></span>
								<?php echo wp_kses((string) $social['icon'], $social_icon_allowed_html); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php foreach ($columns as $i => $column) : ?>
			<?php
			$heading_id = 'footer-col-' . (int) $i;
			$has_url = !empty($column['url']) && $column['url'] !== '#';
			?>
			<nav aria-labelledby="<?php echo esc_attr($heading_id); ?>">
				<h2 id="<?php echo esc_attr($heading_id); ?>" class="text-sm font-semibold text-foreground">
					<?php if ($has_url) : ?>
						<a href="<?php echo esc_url((string) $column['url']); ?>" class="hover:underline"><?php echo esc_html((string) $column['title']); ?></a>
					<?php else : ?>
						<?php echo esc_html((string) $column['title']); ?>
					<?php endif; ?>
				</h2>
				<?php if (!empty($column['links'])) : ?>
					<ul class="mt-4 flex flex-col gap-2">
						<?php foreach ($column['links'] as $link) : ?>
							<li>
								<a href="<?php echo esc_url((string) $link['url']); ?>" class="text-sm text-muted-foreground hover:text-foreground"<?php echo ($link['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html((string) $link['title']); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</nav>
		<?php endforeach; ?>
	</div>
	<div class="border-t border-border">
		<div class="mx-auto w-full max-w-6xl px-6 py-6">
			<p class="text-sm text-muted-foreground">&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php echo esc_html($site_name); ?>. <?php esc_html_e('All rights reserved.', 'tailpress'); ?></p>
		</div>
	</div>
</footer>
