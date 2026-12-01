<?php
/**
 * Accordion component template.
 *
 * @var ComponentArgs $args
 */

$items = $args->get('items', []);
$group_name = (string) $args->get('group_name', '');
$open = $args->get('open');
$open = is_numeric($open) ? (int) $open : null;
$heading_tag = 'h' . max(1, min(6, (int) $args->get('title_level', 3)));

$items = is_array($items)
    ? array_values(array_filter($items, static fn($item) => is_array($item) && trim((string) ($item['title'] ?? '')) !== ''))
    : [];
if ($items === []) {
    return;
}
?>
<div<?php $args->the_attributes(); ?>>
    <?php foreach ($items as $index => $item) : ?>
        <details class="component-accordion__item border-b"<?php echo $group_name !== '' ? ' name="' . esc_attr($group_name) . '"' : ''; ?><?php echo $open === $index ? ' open' : ''; ?>>
            <summary class="component-accordion__trigger flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-sm font-medium hover:underline focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 rounded-sm">
                <<?php echo $heading_tag; ?> class="m-0 text-sm font-medium"><?php echo esc_html((string) $item['title']); ?></<?php echo $heading_tag; ?>>
                <svg class="component-accordion__chevron size-4 shrink-0 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="component-accordion__content pb-4 text-sm text-muted-foreground"><?php echo wp_kses_post((string) ($item['content'] ?? '')); ?></div>
        </details>
    <?php endforeach; ?>
</div>
