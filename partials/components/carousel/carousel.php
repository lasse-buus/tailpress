<?php
/**
 * Carousel component template.
 *
 * @var ComponentArgs $args
 */

$items = $args->get('items', []);
$items = is_array($items)
    ? array_values(array_filter($items, static fn($item) => $item instanceof ComponentView || (is_array($item) && $item !== [])))
    : [];
if ($items === []) {
    return;
}

$total = count($items);
$per_view_raw = $args->get('per_view', 1);
$per_view = is_numeric($per_view_raw) ? (int) $per_view_raw : 1;
if ($per_view < 1 || $per_view > 3) {
    $per_view = 1;
}
$label = trim((string) $args->get('label', ''));
if ($label === '') {
    $label = __('Carousel', 'tailpress');
}

$slide_class = 'component-carousel__slide shrink-0 snap-start basis-full [&>*]:h-full'
    . ($per_view >= 2 ? ' md:basis-[calc((100%-1rem)/2)]' : '')
    . ($per_view >= 3 ? ' lg:basis-[calc((100%-2rem)/3)]' : '');
$control_class = 'component-carousel__control inline-flex size-8 items-center justify-center rounded-full border border-input bg-background text-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 ring-offset-background disabled:pointer-events-none disabled:opacity-50';
$svg = 'class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';
?>
<div<?php $args->the_attributes(); ?> data-carousel role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr($label); ?>">
    <div class="component-carousel__track flex snap-x snap-mandatory gap-4 overflow-x-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-carousel-track tabindex="0">
        <?php foreach ($items as $index => $item) : ?>
            <div class="<?php echo esc_attr($slide_class); ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(sprintf(__('%1$d of %2$d', 'tailpress'), $index + 1, $total)); ?>">
                <?php echo $item instanceof ComponentView ? $item : component('card', $item); ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($total > 1) : ?>
        <div class="component-carousel__controls mt-4 flex justify-end gap-2" data-carousel-controls>
            <button type="button" class="<?php echo esc_attr($control_class); ?>" data-carousel-prev aria-label="<?php echo esc_attr__('Previous slide', 'tailpress'); ?>">
                <svg <?php echo $svg; ?>><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="<?php echo esc_attr($control_class); ?>" data-carousel-next aria-label="<?php echo esc_attr__('Next slide', 'tailpress'); ?>">
                <svg <?php echo $svg; ?>><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    <?php endif; ?>
</div>
