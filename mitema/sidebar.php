<?php if ( is_active_sidebar('lateral'  )):?>
    <aside class="site-sidebar">
        <?php dynamic_sidebar('lateral'); ?>
        <?php get_template_part('template-parts/ultimos-libros'); ?>
    </aside>
<?php endif; ?>