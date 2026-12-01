<?php
/**
 * Text-media component template.
 *
 * @var ComponentArgs $args
 */

$kicker = (string) $args->get('kicker', '');
$title = (string) $args->get('title', '');
$content = (string) $args->get('content', '');
$level_raw = $args->get('title_level', 2);
$level = is_numeric($level_raw) ? max(1, min(6, (int) $level_raw)) : 2;
$heading_tag = 'h' . $level;
$image_id = component_image_id($args->get('image'));
$image_size = (string) $args->get('image_size', 'large');
$media_left = (string) $args->get('media_position', 'right') === 'left';
$actions = $args->get('actions', []);
$media_class = 'component-text-media__media m-0' . ($media_left ? ' md:order-first' : '');
?>
<div<?php $args->the_attributes(); ?>>
    <div class="component-text-media__text flex flex-col gap-4">
        <?php if ($kicker !== '') : ?>
            <p class="component-text-media__kicker m-0 inline-flex w-fit rounded-full border px-3 py-1 text-xs font-medium text-muted-foreground"><?php echo esc_html($kicker); ?></p>
        <?php endif; ?>

        <?php if ($title !== '') : ?>
            <<?php echo $heading_tag; ?> class="component-text-media__title m-0 text-3xl font-bold tracking-tight"><?php echo esc_html($title); ?></<?php echo $heading_tag; ?>>
        <?php endif; ?>

        <?php if ($content !== '') : ?>
            <div class="component-text-media__content prose text-muted-foreground"><?php echo wp_kses_post($content); ?></div>
        <?php endif; ?>

        <?php if (is_array($actions) && $actions !== []) : ?>
            <div class="component-text-media__actions flex flex-wrap gap-2 mt-2">
                <?php foreach ($actions as $action) : ?>
                    <?php
                    if ($action instanceof ComponentView) {
                        echo $action;
                    } elseif (is_array($action)) {
                        echo component('button', $action);
                    }
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($image_id > 0) : ?>
        <figure class="<?php echo esc_attr($media_class); ?>">
            <?php echo wp_get_attachment_image($image_id, $image_size, false, ['loading' => 'lazy', 'class' => 'rounded-xl border w-full h-auto']); ?>
        </figure>
    <?php endif; ?>
</div>
