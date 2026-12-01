<?php
/**
 * Index/archive content partial.
 *
 * @package TailPress
 */
?>
<article <?php post_class('rounded-xl bg-card text-card-foreground p-8 shadow-sm ring-1 ring-border'); ?>>
    <header class="mb-4">
        <h2 class="text-3xl font-bold tracking-tight text-card-foreground">
            <a href="<?php the_permalink(); ?>" class="hover:text-primary"><?php the_title(); ?></a>
        </h2>
    </header>
    <div class="prose max-w-none">
        <?php the_excerpt(); ?>
    </div>
</article>
