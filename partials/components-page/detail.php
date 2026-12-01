<?php
/**
 * Components page: one component.
 *
 * @var array       $registry
 * @var string|null $current
 * @var array       $entry
 * @var string      $page_url
 *
 * @package TailPress
 */

$link_class = 'block rounded-md px-3 py-1.5 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring aria-[current=page]:bg-accent aria-[current=page]:font-medium aria-[current=page]:text-accent-foreground';
$tab_class = 'component-docs-tab -mb-px border-b-2 border-transparent px-3 py-2 text-sm font-medium text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring aria-selected:border-primary aria-selected:text-foreground';
?>
<div class="components-page lg:grid lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-12">
    <nav class="mb-10 lg:sticky lg:top-8 lg:mb-0 lg:self-start" aria-label="<?php esc_attr_e('Components', 'tailpress'); ?>">
        <p class="mb-2 px-3 text-sm font-semibold"><a href="<?php echo esc_url($page_url); ?>" class="hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"><?php esc_html_e('Components', 'tailpress'); ?></a></p>
        <ul class="flex flex-wrap gap-1 lg:flex-col" role="list">
            <?php foreach ($registry as $item) : ?>
                <li>
                    <a href="<?php echo esc_url(add_query_arg('component', $item['slug'], $page_url)); ?>" class="<?php echo esc_attr($link_class); ?>"<?php echo $item['slug'] === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html($item['title']); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <article class="min-w-0">
        <header class="mb-10">
            <h1 class="text-3xl font-semibold tracking-tight"><?php echo esc_html($entry['title']); ?></h1>
            <p class="mt-3 max-w-2xl text-muted-foreground"><?php echo esc_html($entry['description']); ?></p>
            <?php if (!empty($entry['block'])) : ?>
                <p class="mt-4"><span class="inline-flex rounded-md border border-border bg-secondary px-2 py-0.5 text-xs font-medium text-secondary-foreground"><?php esc_html_e('Block available', 'tailpress'); ?></span></p>
            <?php endif; ?>
        </header>

        <?php foreach ($entry['examples'] as $index => $example) : ?>
            <?php
            $key = $current . '-' . $index;
            $code = tailpress_components_code($current, $example['args']);
            ?>
            <section class="mb-12" aria-labelledby="example-<?php echo esc_attr($key); ?>">
                <h2 id="example-<?php echo esc_attr($key); ?>" class="mb-4 text-lg font-semibold"><?php echo esc_html($example['title']); ?></h2>
                <div data-tabs>
                    <div role="tablist" aria-label="<?php echo esc_attr($example['title']); ?>" class="flex gap-1 border-b border-border">
                        <button type="button" role="tab" id="tab-preview-<?php echo esc_attr($key); ?>" aria-controls="panel-preview-<?php echo esc_attr($key); ?>" aria-selected="true" tabindex="0" class="<?php echo esc_attr($tab_class); ?>"><?php esc_html_e('Preview', 'tailpress'); ?></button>
                        <button type="button" role="tab" id="tab-code-<?php echo esc_attr($key); ?>" aria-controls="panel-code-<?php echo esc_attr($key); ?>" aria-selected="false" tabindex="-1" class="<?php echo esc_attr($tab_class); ?>"><?php esc_html_e('Code', 'tailpress'); ?></button>
                    </div>
                    <div role="tabpanel" id="panel-preview-<?php echo esc_attr($key); ?>" aria-labelledby="tab-preview-<?php echo esc_attr($key); ?>" class="mt-4 flex items-center justify-center rounded-xl border border-border bg-background p-10">
                        <div class="w-full min-w-0"><?php echo component($current, tailpress_components_resolve_example($example['args'])); ?></div>
                    </div>
                    <div role="tabpanel" id="panel-code-<?php echo esc_attr($key); ?>" aria-labelledby="tab-code-<?php echo esc_attr($key); ?>" class="relative mt-4">
                        <button type="button" data-copy data-copied-label="<?php echo esc_attr__('Copied', 'tailpress'); ?>" data-copy-target="code-<?php echo esc_attr($key); ?>" class="absolute right-3 top-3 inline-flex h-8 items-center rounded-md border border-input bg-background px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"><?php esc_html_e('Copy', 'tailpress'); ?></button>
                        <pre id="code-<?php echo esc_attr($key); ?>" class="overflow-x-auto rounded-xl border border-border bg-muted p-4 pr-20 text-sm text-foreground" tabindex="0"><code><?php echo esc_html($code); ?></code></pre>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php if ($entry['args']) : ?>
            <section aria-labelledby="args-heading">
                <h2 id="args-heading" class="mb-4 text-lg font-semibold"><?php esc_html_e('Arguments', 'tailpress'); ?></h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-border">
                                <th scope="col" class="py-2 pr-4 font-medium"><?php esc_html_e('Name', 'tailpress'); ?></th>
                                <th scope="col" class="py-2 pr-4 font-medium"><?php esc_html_e('Type', 'tailpress'); ?></th>
                                <th scope="col" class="py-2 pr-4 font-medium"><?php esc_html_e('Default', 'tailpress'); ?></th>
                                <th scope="col" class="py-2 font-medium"><?php esc_html_e('Description', 'tailpress'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entry['args'] as $arg) : ?>
                                <tr class="border-b border-border align-top">
                                    <td class="py-2 pr-4"><code class="rounded bg-muted px-1.5 py-0.5"><?php echo esc_html($arg['name']); ?></code></td>
                                    <td class="py-2 pr-4 text-muted-foreground"><?php echo esc_html($arg['type']); ?></td>
                                    <td class="py-2 pr-4 text-muted-foreground"><?php echo esc_html($arg['default']); ?></td>
                                    <td class="py-2 text-muted-foreground"><?php echo esc_html($arg['description']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </article>
</div>
