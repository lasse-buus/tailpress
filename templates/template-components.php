<?php
/**
 * Template Name: Components
 *
 * Showcase of the component library: overview and one page per component.
 *
 * @package TailPress
 */

get_header();
?>
<div class="mx-auto w-full max-w-6xl px-6 py-12">
    <?php
    // The view sanitises the slug; unknown values show the overview.
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    echo tailpress_components_page_view(isset($_GET['component']) && is_string($_GET['component']) ? wp_unslash($_GET['component']) : null); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    ?>
</div>
<?php
get_footer();
