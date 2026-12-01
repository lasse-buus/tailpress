<?php
/**
 * 404 template.
 *
 * @package TailPress
 */

get_header();
?>
<section class="mx-auto w-full max-w-3xl px-6 py-20 text-center">
    <p class="text-sm font-semibold uppercase tracking-wider text-primary">404</p>
    <h1 class="mt-2 text-4xl font-bold text-foreground"><?php esc_html_e('Page not found', 'tailpress'); ?></h1>
    <p class="mt-4 text-muted-foreground"><?php esc_html_e('The page you are looking for does not exist or has been moved.', 'tailpress'); ?></p>
    <a class="mt-8 inline-flex rounded-md bg-primary px-5 py-3 text-sm font-medium text-primary-foreground hover:bg-primary/90" href="<?php echo esc_url(home_url('/')); ?>">
        <?php esc_html_e('Back to home', 'tailpress'); ?>
    </a>
</section>
<?php
get_footer();
