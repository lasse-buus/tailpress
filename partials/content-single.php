<?php
/**
 * Single content partial fallback.
 *
 * @package TailPress
 */
?>
<article <?php post_class('rounded-xl bg-card text-card-foreground p-8 shadow-sm ring-1 ring-border'); ?>>
    <header class="mb-6">
        <h1 class="text-4xl font-bold tracking-tight text-card-foreground"><?php the_title(); ?></h1>
    </header>
    <div class="prose max-w-none">
        <?php the_content(); ?>
    </div>
</article>
