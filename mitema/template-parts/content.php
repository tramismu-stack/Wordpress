<?php

?>
<article <?php post_class(); ?>>
    <?php the_post_thumbnail('medium'); ?>
    <?php if (is_sticky()): ?>
        <span class="destacada">Destacada</span>
    <?php endif; ?>
    <h2><a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a></h2>
    <p class="entry-meta">
        <?php echo get_the_date(); ?> ·
        <?php the_author(); ?> ·
        <?php the_category(','); ?>
    </p>
    <?php the_excerpt(); ?>
</article>