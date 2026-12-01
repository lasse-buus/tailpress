<?php
/**
 * Card component template.
 *
 * @var ComponentArgs $args
 */

$title = (string) $args->get('title', '');
$description = (string) $args->get('description', '');
$image_id = (int) $args->get('image_id', 0);
$image_size = (string) $args->get('image_size', 'medium_large');
$button = $args->get('button');
$actions = $args->get('actions', []);
ob_start();
$args->component_children('after_title');
$after_title = trim((string) ob_get_clean());
$has_footer = is_array($button) || (is_array($actions) && $actions !== []);
?>
<article<?php $args->the_attributes(); ?>>
    <?php if ($image_id > 0) : ?>
        <figure class="component-card__media m-0">
            <?php echo wp_get_attachment_image($image_id, $image_size, false, ['loading' => 'lazy', 'class' => 'aspect-video w-full object-cover']); ?>
        </figure>
    <?php endif; ?>

    <div class="component-card__header flex flex-col gap-1.5 p-6">
        <?php $args->component_children('before_title'); ?>

        <?php if ($title !== '') : ?>
            <h3 class="component-card__title font-semibold leading-none">
                <?php if ($args->has('href')) : ?>
                    <a href="<?php echo esc_url((string) $args->get('href')); ?>" class="text-inherit no-underline hover:underline"><?php echo esc_html($title); ?></a>
                <?php else : ?>
                    <?php echo esc_html($title); ?>
                <?php endif; ?>
            </h3>
        <?php endif; ?>

        <?php if ($description !== '') : ?>
            <p class="component-card__description text-sm text-muted-foreground"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>

    <?php if ($after_title !== '') : ?>
        <div class="component-card__content px-6 pb-6">
            <?php echo $after_title; ?>
        </div>
    <?php endif; ?>

    <?php if ($has_footer) : ?>
        <div class="component-card__footer flex items-center gap-2 p-6 pt-0">
            <?php if (is_array($button)) : ?>
                <?php echo component('button', $button); ?>
            <?php endif; ?>
            <?php $args->component_children('actions'); ?>
        </div>
    <?php endif; ?>
</article>
