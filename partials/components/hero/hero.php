<?php
/**
 * Hero component template.
 *
 * @var ComponentArgs $args
 */

$title = (string) $args->get('title', '');
$kicker = (string) $args->get('kicker', '');
$description = (string) $args->get('description', '');
$title_level = (int) $args->get('title_level', 1);
$title_level = max(1, min(6, $title_level));
$heading_tag = 'h' . $title_level;
$image_id = (int) $args->get('image_id', 0);
$image_size = (string) $args->get('image_size', 'full');
$actions = $args->get('actions', []);
?>
<?php
$align = (string) $args->get('align', 'left');
$inner_class = $image_id > 0
    ? 'component-hero__inner grid items-center gap-10 lg:grid-cols-2'
    : 'component-hero__inner';
$copy_class = 'component-hero__copy flex flex-col gap-4' . ($align === 'center' ? ' items-center' : '');
if (component_image_id($args->get('background_image_id')) > 0) {
    $copy_class .= ' rounded-xl bg-background/85 backdrop-blur p-8 max-w-2xl' . ($align === 'center' ? ' mx-auto' : '');
}
?>
<section<?php $args->the_attributes(); ?>>
    <div class="<?php echo esc_attr($inner_class); ?>">
        <div class="<?php echo esc_attr($copy_class); ?>">
        <?php if ($kicker !== '') : ?>
            <p class="component-hero__kicker m-0 inline-flex w-fit rounded-full border px-3 py-1 text-xs font-medium text-muted-foreground"><?php echo esc_html($kicker); ?></p>
        <?php endif; ?>

        <?php if ($title !== '') : ?>
            <<?php echo esc_html($heading_tag); ?> class="component-hero__title m-0 text-4xl font-bold tracking-tight lg:text-5xl"><?php echo esc_html($title); ?></<?php echo esc_html($heading_tag); ?>>
        <?php endif; ?>

        <?php if ($description !== '') : ?>
            <div class="component-hero__description prose text-lg text-muted-foreground"><?php echo wp_kses_post($description); ?></div>
        <?php endif; ?>

        <?php if (is_array($actions) && $actions !== []) : ?>
            <div class="component-hero__actions flex flex-wrap gap-2 mt-2">
                <?php foreach ($actions as $action) : ?>
                    <?php
                    if ($action instanceof ComponentView) {
                        echo $action;
                        continue;
                    }

                    if (is_array($action)) {
                        echo component('button', $action);
                    }
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </div>

        <?php if ($image_id > 0) : ?>
            <figure class="component-hero__media m-0">
                <?php echo wp_get_attachment_image($image_id, $image_size, false, ['loading' => 'lazy', 'class' => 'rounded-xl border']); ?>
            </figure>
        <?php endif; ?>
    </div>
</section>
