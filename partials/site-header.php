<?php

/**
 * Site header: sticky bar, inline navigation on lg, right-side sheet below lg.
 *
 * @package TailPress
 */

$site_name = get_bloginfo('name');
$logo = tailpress_site_logo('h-8 w-auto');
$cta = tailpress_header_cta();
$sun_icon = tailpress_get_theme_asset('assets/images/icon-sun.svg');
$moon_icon = tailpress_get_theme_asset('assets/images/icon-moon.svg');
?>
<header class="site-header sticky top-0 z-40 border-b border-border">
	<div class="site-header-bg absolute inset-0 -z-10 bg-background/80 backdrop-blur supports-[backdrop-filter]:bg-background/60" aria-hidden="true"></div>
	<div class="site-header-inner mx-auto flex h-16 w-full max-w-6xl items-center gap-6 px-6">
		<a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo inline-flex items-center text-lg font-semibold text-foreground"<?php echo $logo !== '' ? ' aria-label="' . esc_attr($site_name) . '"' : ''; ?>>
			<?php echo $logo !== '' ? $logo : esc_html($site_name); // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image output. 
			?>
		</a>

		<nav id="site-menu" class="site-menu-overlay" aria-label="<?php esc_attr_e('Primary navigation', 'tailpress'); ?>" data-menu-open="false">
			<div class="site-menu-panel">
				<div class="site-menu-header lg:hidden">
					<a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo inline-flex items-center text-lg font-semibold text-foreground"<?php echo $logo !== '' ? ' aria-label="' . esc_attr($site_name) . '"' : ''; ?>>
						<?php echo $logo !== '' ? $logo : esc_html($site_name); // phpcs:ignore WordPress.Security.EscapeOutput 
						?>
					</a>
					<button type="button" class="menu-close" aria-controls="site-menu" aria-expanded="false">
						<span class="sr-only"><?php esc_html_e('Close menu', 'tailpress'); ?></span>
						<span class="menu-close-icon" aria-hidden="true"></span>
					</button>
				</div>
				<?php
				wp_nav_menu([
					'theme_location' => 'primary',
					'container' => false,
					'menu_class' => 'site-menu-list',
					'fallback_cb' => false,
					'depth' => 3,
					'walker' => new TailPress_Nav_Walker(),
				]);
				?>
				<?php if ($cta) : ?>
					<div class="site-menu-cta lg:hidden">
						<?php component_print('button', ['acf_link' => $cta, 'size' => 'md']); ?>
					</div>
				<?php endif; ?>
			</div>
		</nav>

		<div class="ml-auto flex items-center gap-2">
			<button type="button" class="theme-toggle cursor-pointer" data-theme-toggle aria-pressed="false">
				<span class="sr-only"><?php esc_html_e('Toggle dark mode', 'tailpress'); ?></span>
				<span class="theme-toggle-icon" aria-hidden="true">
					<?php if ($sun_icon !== null) : ?>
						<img src="<?php echo esc_url($sun_icon['uri']); ?>" alt="" class="theme-icon-sun" width="20" height="20">
					<?php endif; ?>
					<?php if ($moon_icon !== null) : ?>
						<img src="<?php echo esc_url($moon_icon['uri']); ?>" alt="" class="theme-icon-moon" width="20" height="20">
					<?php endif; ?>
				</span>
			</button>
			<?php if ($cta) : ?>
				<div class="site-header-cta hidden sm:block">
					<?php component_print('button', ['acf_link' => $cta, 'size' => 'sm']); ?>
				</div>
			<?php endif; ?>
			<button type="button" class="menu-toggle lg:hidden" aria-controls="site-menu" aria-expanded="false">
				<span class="sr-only"><?php esc_html_e('Open menu', 'tailpress'); ?></span>
				<span class="menu-toggle-icon" aria-hidden="true"></span>
			</button>
		</div>
	</div>
	<div class="site-menu-backdrop" data-menu-backdrop hidden></div>
</header>
