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

// Splide reads these options from data-splide. Breakpoints match Tailwind md (768px) and lg (1024px).
$splide = [
    'perPage' => $per_view,
    'gap' => '1rem',
    'pagination' => false,
    'arrows' => $total > 1,
    'keyboard' => 'focused',
    'label' => $label,
    'i18n' => [
        'prev' => __('Previous slide', 'tailpress'),
        'next' => __('Next slide', 'tailpress'),
        'carousel' => __('carousel', 'tailpress'),
        'slide' => __('slide', 'tailpress'),
        'slideLabel' => __('%s of %s', 'tailpress'),
    ],
];
if ($per_view === 3) {
    $splide['breakpoints'] = ['1023' => ['perPage' => 2], '767' => ['perPage' => 1]];
} elseif ($per_view === 2) {
    $splide['breakpoints'] = ['767' => ['perPage' => 1]];
}

// Lets the not-yet-mounted fallback in main.css show the same number of slides.
$args->add_default_class("component-carousel--per-view-{$per_view}");

$control_class = 'component-carousel__control inline-flex size-8 items-center justify-center border border-input bg-background text-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 ring-offset-background disabled:pointer-events-none disabled:opacity-50';
$svg = 'class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';
?>
<div<?php $args->the_attributes(); ?> data-carousel data-splide="<?php echo esc_attr(wp_json_encode($splide)); ?>" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr($label); ?>">
    <div class="splide__track">
        <ul class="splide__list">
            <?php foreach ($items as $index => $item) : ?>
                <li class="component-carousel__slide splide__slide [&>*]:h-full" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(sprintf(__('%1$d of %2$d', 'tailpress'), $index + 1, $total)); ?>">
                    <?php echo $item instanceof ComponentView ? $item : component('card', $item); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?php if ($total > 1) : ?>
        <div class="component-carousel__controls splide__arrows mt-4 flex justify-end gap-2">
            <button type="button" class="<?php echo esc_attr($control_class); ?> splide__arrow splide__arrow--prev" aria-label="<?php echo esc_attr__('Previous slide', 'tailpress'); ?>">
                <svg <?php echo $svg; ?>><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="<?php echo esc_attr($control_class); ?> splide__arrow splide__arrow--next" aria-label="<?php echo esc_attr__('Next slide', 'tailpress'); ?>">
                <svg <?php echo $svg; ?>><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    <?php endif; ?>
</div>
