<?php
/**
 * Components page: overview grid.
 *
 * @var array  $registry
 * @var string $page_url
 *
 * @package TailPress
 */
?>
<div class="components-page">
    <header class="mb-10 max-w-2xl">
        <h1 class="text-3xl font-semibold tracking-tight"><?php esc_html_e('Components', 'tailpress'); ?></h1>
        <p class="mt-3 text-muted-foreground"><?php esc_html_e('Everything this site is built from. Pick a component to see it live and copy the code.', 'tailpress'); ?></p>
    </header>
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="list">
        <?php foreach ($registry as $item) : ?>
            <li>
                <a href="<?php echo esc_url(add_query_arg('component', $item['slug'], $page_url)); ?>" class="flex h-full flex-col gap-2 rounded-xl border border-border bg-card p-6 text-card-foreground shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    <span class="font-semibold"><?php echo esc_html($item['title']); ?></span>
                    <span class="text-sm text-muted-foreground"><?php echo esc_html($item['description']); ?></span>
                    <?php if (!empty($item['block'])) : ?>
                        <span class="mt-auto pt-2"><span class="inline-flex rounded-md border border-border bg-secondary px-2 py-0.5 text-xs font-medium text-secondary-foreground"><?php esc_html_e('Block available', 'tailpress'); ?></span></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
