<?php

/** 
 *Una entrada completa,en single.php. 
 **/
?>
<article <?php post_class(); ?>>
    <h1><?php the_title(); ?></h1>
    <p class="entry-meta">
        <?php echo get_the_date(); ?> ·
        <?php the_author(); ?> ·
        <?php the_category(', '); ?>
    </p>
    <?php the_post_thumbnail('large'); ?>
    <?php the_content(); ?>
</article>